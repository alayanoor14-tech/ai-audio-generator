<?php
ini_set('log_errors', 1);
ini_set('error_log', 'error_log_file.log');
error_reporting(E_ALL);
header('Content-Type: application/json');

// Allow CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// Configuration - reads from environment variables (Railway) or local config.php
if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}

$subscriptionKey = getenv('AZURE_TTS_KEY') ?: (defined('AZURE_TTS_KEY') ? AZURE_TTS_KEY : '');
$region = getenv('AZURE_TTS_REGION') ?: (defined('AZURE_TTS_REGION') ? AZURE_TTS_REGION : 'eastus');

// Validate and retrieve POST data
$story = isset($_POST['story']) ? urldecode(trim($_POST['story'])) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$voice = isset($_POST['voice']) ? trim($_POST['voice']) : '';
$inputType = isset($_POST['inputType']) ? trim($_POST['inputType']) : 'plain';
$outputFormat = isset($_POST['outputFormat']) ? trim($_POST['outputFormat']) : 'riff-24khz-16bit-mono-pcm';

// Speaking style and role parameters
$speakingStyle = isset($_POST['speakingStyle']) ? trim($_POST['speakingStyle']) : '';
$styleDegree = isset($_POST['styleDegree']) ? trim($_POST['styleDegree']) : '';
$voiceRole = isset($_POST['voiceRole']) ? trim($_POST['voiceRole']) : '';

// Speech control parameters (for plain text) - now supporting slider values
$speechRate = isset($_POST['speechRate']) ? trim($_POST['speechRate']) : '';
$speechPitch = isset($_POST['speechPitch']) ? trim($_POST['speechPitch']) : '';
$speechVolume = isset($_POST['speechVolume']) ? trim($_POST['speechVolume']) : '';
$pauseDuration = isset($_POST['pauseDuration']) ? trim($_POST['pauseDuration']) : '';

// Advanced features
$enableLexicon = isset($_POST['enableLexicon']) ? filter_var($_POST['enableLexicon'], FILTER_VALIDATE_BOOLEAN) : false;
$enableViseme = isset($_POST['enableViseme']) ? filter_var($_POST['enableViseme'], FILTER_VALIDATE_BOOLEAN) : false;

if (empty($story) || empty($gender) || empty($voice)) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit;
}

// Function to obtain access token
function getAccessToken($subscriptionKey, $region)
{
    $url = "https://$region.api.cognitive.microsoft.com/sts/v1.0/issueToken";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Ocp-Apim-Subscription-Key: $subscriptionKey",
        "Content-Length: 0"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    if ($response === false) {
        $error = curl_error($ch);
        return ['success' => false, 'error' => "Error fetching access token: $error"];
    }
    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_status !== 200) {
        return ['success' => false, 'error' => "Error: Received HTTP status $http_status while fetching access token."];
    }

    return ['success' => true, 'token' => $response];
}

// Function to process plain text with speech controls and speaking styles
function processPlainText($text, $speechRate, $speechPitch, $speechVolume, $pauseDuration, $speakingStyle, $styleDegree, $voiceRole)
{
    $processedText = htmlspecialchars($text, ENT_XML1, 'UTF-8');

    // Add auto-pauses after sentences if specified
    if (!empty($pauseDuration)) {
        $processedText = preg_replace('/([.!?])\s+/', '$1<break time="' . $pauseDuration . '"/> ', $processedText);
    }

    // Wrap in prosody tags if speech controls are specified
    $prosodyAttrs = [];
    if (!empty($speechRate))
        $prosodyAttrs[] = "rate=\"$speechRate\"";
    if (!empty($speechPitch))
        $prosodyAttrs[] = "pitch=\"$speechPitch\"";
    if (!empty($speechVolume))
        $prosodyAttrs[] = "volume=\"$speechVolume\"";

    if (!empty($prosodyAttrs)) {
        $processedText = '<prosody ' . implode(' ', $prosodyAttrs) . '>' . $processedText . '</prosody>';
    }

    // Wrap in express-as for speaking style if specified
    if (!empty($speakingStyle)) {
        $expressAttrs = ["style=\"$speakingStyle\""];
        if (!empty($styleDegree)) {
            $expressAttrs[] = "styledegree=\"$styleDegree\"";
        }
        $processedText = '<mstts:express-as ' . implode(' ', $expressAttrs) . '>' . $processedText . '</mstts:express-as>';
    }

    // Wrap in express-as for role if specified (separate from style)
    if (!empty($voiceRole)) {
        $processedText = '<mstts:express-as role="' . $voiceRole . '">' . $processedText . '</mstts:express-as>';
    }

    return $processedText;
}

// Function to validate SSML
function validateSSML($ssml)
{
    // Basic SSML validation
    libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $isValid = $doc->loadXML($ssml);

    if (!$isValid) {
        $errors = libxml_get_errors();
        $errorMessages = [];
        foreach ($errors as $error) {
            $errorMessages[] = trim($error->message);
        }
        return ['valid' => false, 'errors' => $errorMessages];
    }

    // Check if it has the required speak element
    $speakElements = $doc->getElementsByTagName('speak');
    if ($speakElements->length === 0) {
        return ['valid' => false, 'errors' => ['SSML must contain a <speak> root element']];
    }

    return ['valid' => true, 'errors' => []];
}

// Function to enhance SSML with Microsoft-specific namespaces
function enhanceSSML($ssml)
{
    // Ensure the SSML has the Microsoft TTS namespace for express-as tags
    if (strpos($ssml, 'xmlns:mstts') === false && (strpos($ssml, 'mstts:express-as') !== false)) {
        $ssml = str_replace(
            '<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis"',
            '<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xmlns:mstts="http://www.microsoft.com/tts"',
            $ssml
        );
    }

    return $ssml;
}

// Function to convert text to speech
function textToSpeech($accessToken, $region, $text, $voice, $inputType, $speechRate, $speechPitch, $speechVolume, $pauseDuration, $speakingStyle, $styleDegree, $voiceRole, $format = 'riff-24khz-16bit-mono-pcm', $enableViseme = false)
{
    $url = "https://$region.tts.speech.microsoft.com/cognitiveservices/v1";

    // Prepare SSML based on input type
    if ($inputType === 'ssml') {
        // Validate SSML first
        $validation = validateSSML($text);
        if (!$validation['valid']) {
            return ['success' => false, 'error' => 'Invalid SSML: ' . implode(', ', $validation['errors'])];
        }

        // Use the provided SSML directly, but ensure it has the correct voice and namespaces
        $ssml = enhanceSSML($text);

        // If the SSML doesn't specify a voice, wrap it with the selected voice
        if (strpos($ssml, '<voice') === false) {
            // Extract content from speak tags
            $doc = new DOMDocument();
            $doc->loadXML($ssml);
            $speakElement = $doc->getElementsByTagName('speak')->item(0);
            $content = '';
            foreach ($speakElement->childNodes as $child) {
                $content .= $doc->saveXML($child);
            }

            // Rebuild with voice
            $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xmlns:mstts='http://www.microsoft.com/tts' xml:lang='en-US'>
                        <voice name='$voice'>$content</voice>
                     </speak>";
        }
    } else {
        // Process plain text with speech controls and speaking styles
        $processedText = processPlainText($text, $speechRate, $speechPitch, $speechVolume, $pauseDuration, $speakingStyle, $styleDegree, $voiceRole);

        $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xmlns:mstts='http://www.microsoft.com/tts' xml:lang='en-US'>
                    <voice name='$voice'>$processedText</voice>
                 </speak>";
    }

    // Prepare headers
    $headers = [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/ssml+xml",
        "X-Microsoft-OutputFormat: $format",
        "User-Agent: PHP Text-to-Speech Enhanced v4"
    ];

    // Add viseme header if enabled
    if ($enableViseme) {
        $headers[] = "X-Microsoft-OutputFormat: " . $format . "+viseme";
    }

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $ssml);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 120); // Increased timeout for longer texts

    $response = curl_exec($ch);
    if ($response === false) {
        $error = curl_error($ch);
        return ['success' => false, 'error' => "Error during TTS request: $error"];
    }

    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_status !== 200) {
        // Try to parse error response
        $errorInfo = json_decode($response, true);
        $errorMessage = isset($errorInfo['error']['message']) ? $errorInfo['error']['message'] : "HTTP status $http_status";

        // Provide more specific error messages for common issues
        if ($http_status === 400) {
            if (strpos($response, 'express-as') !== false) {
                $errorMessage = "The selected voice does not support the chosen speaking style. Please try a different style or voice.";
            } elseif (strpos($response, 'SSML') !== false) {
                $errorMessage = "Invalid SSML markup. Please check your SSML syntax.";
            }
        }

        return ['success' => false, 'error' => "TTS service error: $errorMessage"];
    }

    return ['success' => true, 'audio_data' => $response];
}

// Function to determine file extension based on format
function getFileExtension($format)
{
    if (strpos($format, 'mp3') !== false) {
        return 'mp3';
    } elseif (strpos($format, 'wav') !== false || strpos($format, 'pcm') !== false) {
        return 'wav';
    } else {
        return 'wav'; // Default
    }
}

// Function to log usage for analytics
function logUsage($voice, $speakingStyle, $inputType, $textLength, $success)
{
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'voice' => $voice,
        'speaking_style' => $speakingStyle ?: 'none',
        'input_type' => $inputType,
        'text_length' => $textLength,
        'success' => $success,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];

    $logFile = 'usage_log_' . date('Y-m') . '.json';
    file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
}

// Main processing
try {
    // Log the request
    logUsage($voice, $speakingStyle, $inputType, strlen($story), false);

    // Obtain access token
    $tokenResponse = getAccessToken($subscriptionKey, $region);
    if (!$tokenResponse['success']) {
        echo json_encode(['success' => false, 'error' => $tokenResponse['error']]);
        exit;
    }
    $accessToken = $tokenResponse['token'];

    // Convert text to speech
    $ttsResponse = textToSpeech(
        $accessToken,
        $region,
        $story,
        $voice,
        $inputType,
        $speechRate,
        $speechPitch,
        $speechVolume,
        $pauseDuration,
        $speakingStyle,
        $styleDegree,
        $voiceRole,
        $outputFormat,
        $enableViseme
    );

    if (!$ttsResponse['success']) {
        echo json_encode(['success' => false, 'error' => $ttsResponse['error']]);
        exit;
    }
    $audioData = $ttsResponse['audio_data'];

    // Generate a unique filename to prevent overwriting
    $fileExtension = getFileExtension($outputFormat);
    $stylePrefix = $speakingStyle ? $speakingStyle . '_' : '';
    $filename = 'speech_' . $stylePrefix . uniqid() . '_' . date('Ymd_His') . '.' . $fileExtension;
    $uploadDir = __DIR__ . '/../uploads/audio/';
    $audioFilePath = $uploadDir . $filename;

    // Ensure the upload directory exists
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            echo json_encode(['success' => false, 'error' => 'Failed to create upload directory.']);
            exit;
        }
    }

    // Save audio to a file
    if (!file_put_contents($audioFilePath, $audioData)) {
        echo json_encode(['success' => false, 'error' => 'Failed to save audio file.']);
        exit;
    }

    // Build the URL to the audio file
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
        || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $audioUrl = $protocol . $host . "/uploads/audio/" . $filename;

    // Log successful generation
    error_log("Audio generated successfully: $filename, Size: " . strlen($audioData) . " bytes, Format: $outputFormat, Style: $speakingStyle");
    logUsage($voice, $speakingStyle, $inputType, strlen($story), true);

    // Prepare response with additional metadata
    $response = [
        'success' => true,
        'audio_url' => $audioUrl,
        'format' => $fileExtension,
        'filename' => $filename,
        'size' => strlen($audioData),
        'input_type' => $inputType,
        'voice' => $voice,
        'speaking_style' => $speakingStyle ?: 'default',
        'style_degree' => $styleDegree ?: '1.0',
        'voice_role' => $voiceRole ?: 'default',
        'generation_time' => date('Y-m-d H:i:s'),
        'text_length' => strlen($story),
        'speech_controls' => [
            'rate' => $speechRate ?: 'default',
            'pitch' => $speechPitch ?: 'default',
            'volume' => $speechVolume ?: 'default'
        ]
    ];

    // Add viseme data if enabled (placeholder for future implementation)
    if ($enableViseme) {
        $response['viseme_enabled'] = true;
        $response['note'] = 'Viseme data generation is experimental and may not be available for all voices.';
    }

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error in TTS processing: " . $e->getMessage());
    logUsage($voice, $speakingStyle, $inputType, strlen($story), false);
    echo json_encode(['success' => false, 'error' => 'An unexpected error occurred: ' . $e->getMessage()]);
}

exit;
?>