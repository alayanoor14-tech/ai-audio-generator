<?php
$pagename = "AI Audio Generator - AI Tales";
include "element/header.php";
?>
<div class="container mt-5">
    <h1 class="text-center mb-4">AI Audio Generator v4 - Professional Edition</h1>
    <div id="errorMessage" class="alert alert-danger d-none" role="alert"></div>
    <div id="successMessage" class="alert alert-success d-none" role="alert"></div>

    <!-- Input Type Selection -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Input Type</h5>
        </div>
        <div class="card-body">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inputType" id="plainText" value="plain" checked>
                <label class="form-check-label" for="plainText">
                    Plain Text
                </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inputType" id="ssmlInput" value="ssml">
                <label class="form-check-label" for="ssmlInput">
                    SSML (Advanced)
                </label>
            </div>
            <small class="form-text text-muted">
                SSML allows advanced speech control with tags like &lt;break time="500ms"/&gt; for pauses and
                &lt;prosody rate="slow"&gt; for speech rate.
            </small>
        </div>
    </div>

    <form id="narrationForm">
        <!-- Text Input Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Text Content</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="story" class="form-label">Story/Text</label>
                    <textarea class="form-control" id="story" name="story" rows="8" required
                        placeholder="Enter your text here..."></textarea>
                    <div id="charCount" class="char-counter">0 / 450000 characters</div>
                </div>
                <div class="form-group">
                    <label for="fileUpload">Upload .txt File</label>
                    <input type="file" class="form-control" id="fileUpload" accept=".txt">
                </div>

                <!-- SSML Quick Tools (Hidden by default) -->
                <div id="ssmlTools" class="mt-3 d-none">
                    <h6>SSML Quick Tools</h6>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('break', '500ms')">Short Pause</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('break', '1s')">Medium Pause</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('break', '2s')">Long Pause</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('prosody', 'slow')">Slow Speech</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('prosody', 'fast')">Fast Speech</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('emphasis', 'strong')">Emphasis</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('express-as', 'cheerful')">Cheerful</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="insertSSML('express-as', 'sad')">Sad</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Voice Selection -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Voice Settings</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="" selected disabled>Choose gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="voice" class="form-label">Voice</label>
                        <select class="form-select" id="voice" name="voice" required>
                            <option value="" selected disabled>Choose voice</option>
                            <!-- Options populated by JavaScript -->
                        </select>
                    </div>
                </div>

                <!-- Speaking Style Selection -->
                <div class="row mb-3" id="speakingStyleSection">
                    <div class="col-md-6">
                        <label for="speakingStyle" class="form-label">Speaking Style</label>
                        <select class="form-select" id="speakingStyle" name="speakingStyle">
                            <option value="">Default (No Style)</option>
                            <!-- Options populated by JavaScript based on voice -->
                        </select>
                        <small class="form-text text-muted">Available styles depend on the selected voice.</small>
                    </div>
                    <div class="col-md-6">
                        <label for="styleDegree" class="form-label">Style Intensity</label>
                        <select class="form-select" id="styleDegree" name="styleDegree">
                            <option value="">Default (1.0)</option>
                            <option value="0.5">Subtle (0.5)</option>
                            <option value="0.8">Light (0.8)</option>
                            <option value="1.2">Moderate (1.2)</option>
                            <option value="1.5">Strong (1.5)</option>
                            <option value="2.0">Very Strong (2.0)</option>
                        </select>
                        <small class="form-text text-muted">Controls the intensity of the speaking style.</small>
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="row mb-3" id="roleSection">
                    <div class="col-md-6">
                        <label for="voiceRole" class="form-label">Voice Role</label>
                        <select class="form-select" id="voiceRole" name="voiceRole">
                            <option value="">Default (No Role)</option>
                            <!-- Options populated by JavaScript based on voice -->
                        </select>
                        <small class="form-text text-muted">Available roles depend on the selected voice.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Speech Controls (For Plain Text) -->
        <div class="card mb-4" id="speechControls">
            <div class="card-header">
                <h5 class="mb-0">Speech Controls</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label for="speechRate" class="form-label">Speech Rate: <span
                                id="speechRateValue">1.0x</span></label>
                        <input type="range" class="form-range" id="speechRate" name="speechRate" min="0.1" max="2.0"
                            step="0.1" value="1.0">
                        <div class="d-flex justify-content-between">
                            <small>0.1x</small>
                            <small>2.0x</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="speechPitch" class="form-label">Pitch: <span
                                id="speechPitchValue">0st</span></label>
                        <input type="range" class="form-range" id="speechPitch" name="speechPitch" min="-10" max="10"
                            step="1" value="0">
                        <div class="d-flex justify-content-between">
                            <small>-10st</small>
                            <small>+10st</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="speechVolume" class="form-label">Volume: <span
                                id="speechVolumeValue">0dB</span></label>
                        <input type="range" class="form-range" id="speechVolume" name="speechVolume" min="-10" max="10"
                            step="1" value="0">
                        <div class="d-flex justify-content-between">
                            <small>-10dB</small>
                            <small>+10dB</small>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="pauseDuration" class="form-label">Auto-pause after sentences</label>
                        <select class="form-select" id="pauseDuration" name="pauseDuration">
                            <option value="">No auto-pause</option>
                            <option value="200ms">Short (200ms)</option>
                            <option value="500ms">Medium (500ms)</option>
                            <option value="1s">Long (1s)</option>
                            <option value="2s">Extra Long (2s)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="outputFormat" class="form-label">Audio Format</label>
                        <select class="form-select" id="outputFormat" name="outputFormat">
                            <option value="riff-24khz-16bit-mono-pcm">WAV (24kHz, 16-bit)</option>
                            <option value="audio-24khz-48kbitrate-mono-mp3">MP3 (24kHz, 48kbps)</option>
                            <option value="audio-24khz-96kbitrate-mono-mp3">MP3 (24kHz, 96kbps)</option>
                            <option value="audio-48khz-96kbitrate-mono-mp3">MP3 (48kHz, 96kbps)</option>
                            <option value="audio-48khz-192kbitrate-mono-mp3">MP3 (48kHz, 192kbps)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Features -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Advanced Features</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="enableLexicon" name="enableLexicon">
                            <label class="form-check-label" for="enableLexicon">
                                Enable Custom Pronunciation
                            </label>
                            <small class="form-text text-muted">Allows custom pronunciation for specific words.</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="enableViseme" name="enableViseme">
                            <label class="form-check-label" for="enableViseme">
                                Generate Viseme Data
                            </label>
                            <small class="form-text text-muted">For lip-sync applications (experimental).</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Generate Button -->
        <div class="text-center mb-4">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-play-circle me-2"></i>Generate Audio
            </button>
            <button type="button" class="btn btn-outline-secondary btn-lg ms-2" onclick="previewSSML()">
                <i class="fas fa-eye me-2"></i>Preview SSML
            </button>
        </div>
    </form>

    <!-- SSML Preview Modal -->
    <div class="modal fade" id="ssmlPreviewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">SSML Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <pre id="ssmlPreviewContent" class="bg-light p-3 rounded"></pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="copySSML()">Copy SSML</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div id="result" class="card d-none">
        <div class="card-header">
            <h5 class="mb-0">Generated Audio</h5>
        </div>
        <div class="card-body">
            <div class="text-center mb-3">
                <audio id="audioPlayer" controls class="w-100" style="max-width: 500px;">
                    <source id="audioSource" src="" type="audio/mp3">
                    Your browser does not support the audio element.
                </audio>
            </div>
            <div class="text-center">
                <a id="downloadLink" href="#" class="btn btn-success" download>
                    <i class="fas fa-download me-2"></i>Download Audio
                </a>
                <button type="button" class="btn btn-secondary ms-2" onclick="generateAnother()">
                    <i class="fas fa-plus me-2"></i>Generate Another
                </button>
                <button type="button" class="btn btn-info ms-2" onclick="showAudioInfo()">
                    <i class="fas fa-info-circle me-2"></i>Audio Info
                </button>
            </div>
            <div id="audioInfo" class="mt-3 d-none">
                <div class="alert alert-info">
                    <strong>Audio Information:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Format: <span id="audioFormat"></span></li>
                        <li>Size: <span id="audioSize"></span></li>
                        <li>Voice: <span id="audioVoice"></span></li>
                        <li>Style: <span id="audioStyle"></span></li>
                        <li>Generated: <span id="audioTimestamp"></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay d-none">
        <div class="loading-content">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Generating audio... Please wait.</p>
            <div class="progress mt-2" style="width: 300px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                    style="width: 0%"></div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Enhanced Styling */
    .char-counter {
        text-align: right;
        font-size: 0.9em;
        color: #6c757d;
        margin-top: 5px;
    }

    .char-counter.exceeded {
        color: #dc3545;
        font-weight: bold;
    }

    .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .loading-content {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .btn-group .btn {
        margin: 2px;
    }

    #ssmlTools {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .alert {
        border: none;
        border-radius: 8px;
    }

    .alert-danger {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
    }

    .alert-success {
        background: linear-gradient(135deg, #51cf66 0%, #40c057 100%);
        color: white;
    }

    .progress {
        height: 8px;
        border-radius: 4px;
    }

    /* Slider Styling */
    .form-range {
        margin: 10px 0;
    }

    .form-range::-webkit-slider-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .form-range::-moz-range-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    /* Nigerian Voice Highlight */
    .nigerian-voice {
        background-color: #e8f5e9 !important;
        font-weight: 600;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 0 15px;
        }

        .card-body {
            padding: 1rem;
        }

        .btn-group {
            flex-wrap: wrap;
        }

        .btn-group .btn {
            margin-bottom: 5px;
        }
    }
</style>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    // Enhanced JavaScript functionality with Nigerian voices featured prominently

    // Define available voices categorized by gender with their supported styles
    // 🇳🇬 NIGERIAN VOICES FEATURED AT THE TOP 🇳🇬
    const voices = {
        Male: [
            // ===== 🇳🇬 NIGERIAN VOICES 🇳🇬 =====
            {
                name: 'en-NG-AbeoNeural',
                display: '🇳🇬 Abeo (Nigerian Adult) NG',
                styles: [],
                roles: [],
                isNigerian: true
            },
            // ===== US VOICES =====
            {
                name: 'en-US-AdamMultilingualNeural',
                display: 'Adam (Adult) US',
                styles: ['cheerful', 'excited', 'friendly', 'hopeful', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-Andrew:DragonHDLatestNeural',
                display: 'Andrew (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-BrandonMultilingualNeural',
                display: 'Brandon (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AlloyTurboMultilingualNeural',
                display: 'Alloy (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-DerekMultilingualNeural',
                display: 'Derek (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-LewisMultilingualNeural',
                display: 'Lewis (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-SteffanMultilingualNeural',
                display: 'Steffan (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-BrandonNeural',
                display: 'Brandon 2 (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-Steffan:DragonHDLatestNeural',
                display: 'Steffan 2 (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-SamuelMultilingualNeural',
                display: 'Samuel (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-DavisMultilingualNeural',
                display: 'Davis (Adult) US &#174;',
                styles: ['angry', 'chat', 'cheerful', 'excited', 'friendly', 'hopeful', 'sad', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-BlueNeural',
                display: 'Blue (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AIGenerate1Neural',
                display: 'AIGenerate (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-RogerNeural',
                display: 'Roger (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-JacobNeural',
                display: 'Jacob (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-EricNeural',
                display: 'Eric (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-GuyNeural',
                display: 'Guy (Adult) US &#174;',
                styles: ['newscast'],
                roles: []
            },
            {
                name: 'en-US-TonyNeural',
                display: 'Tony (Adult) US &#174;',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-ChristopherNeural',
                display: 'Christopher (Adult) US',
                styles: [],
                roles: []
            },
            // ===== OTHER REGIONS =====
            {
                name: 'en-GB-OllieMultilingualNeural',
                display: 'Ollie (Adult) GB',
                styles: [],
                roles: []
            },
            {
                name: 'en-GB-RyanNeural',
                display: 'Ryan (Adult) GB',
                styles: ['chat', 'cheerful'],
                roles: []
            },
            {
                name: 'en-GB-ThomasNeural',
                display: 'Thomas (Adult) GB',
                styles: [],
                roles: []
            },
            {
                name: 'en-AU-WilliamNeural',
                display: 'William (Adult) AU',
                styles: [],
                roles: []
            },
            {
                name: 'en-CA-LiamNeural',
                display: 'Liam (Adult) CA',
                styles: [],
                roles: []
            },
            {
                name: 'en-IN-PrabhatNeural',
                display: 'Prabhat (Adult) IN',
                styles: [],
                roles: []
            },
            {
                name: 'en-ZA-LukeNeural',
                display: 'Luke (Adult) ZA',
                styles: [],
                roles: []
            },
            {
                name: 'en-IE-ConnorNeural',
                display: 'Connor (Adult) IE',
                styles: [],
                roles: []
            },
        ],
        Female: [
            // ===== 🇳🇬 NIGERIAN VOICES 🇳🇬 =====
            {
                name: 'en-NG-EzinneNeural',
                display: '🇳🇬 Ezinne (Nigerian Adult) NG',
                styles: [],
                roles: [],
                isNigerian: true
            },
            // ===== US VOICES =====
            {
                name: 'en-US-CoraMultilingualNeural',
                display: 'Coral (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-NovaTurboMultilingualNeural',
                display: 'Nova (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-NancyMultilingualNeural',
                display: 'Nancy (Adult) US',
                styles: ['angry', 'cheerful', 'excited', 'friendly', 'hopeful', 'sad', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-NancyNeural',
                display: 'Nancy 2 (Adult) US',
                styles: ['angry', 'cheerful', 'excited', 'friendly', 'hopeful', 'sad', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-AmberNeural',
                display: 'Amber (Child) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AnaNeural',
                display: 'Ana (Child) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AshleyNeural',
                display: 'Ashley (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-ElizabethNeural',
                display: 'Elizabeth (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-MichelleNeural',
                display: 'Michelle (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-MonicaNeural',
                display: 'Monica (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AIGenerate2Neural',
                display: 'AIGenerate (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-PhoebeMultilingualNeural',
                display: 'Phoebe (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-AmandaMultilingualNeural',
                display: 'Amanda (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-Emma:DragonHDLatestNeural',
                display: 'Emma (Adult) US',
                styles: ['angry', 'cheerful', 'excited', 'friendly', 'hopeful', 'sad', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-LolaMultilingualNeural',
                display: 'Lola (Adult) US',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-SerenaMultilingualNeural',
                display: 'Serena (Adult) US',
                styles: ['cheerful', 'sad'],
                roles: []
            },
            {
                name: 'en-US-AvaNeural',
                display: 'Ava (Adult) US &#174;',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-JennyNeural',
                display: 'Jenny (Adult) US &#174;',
                styles: ['assistant', 'chat', 'customerservice', 'newscast', 'angry', 'cheerful', 'sad', 'excited', 'friendly', 'terrified', 'shouting', 'unfriendly', 'whispering', 'hopeful'],
                roles: []
            },
            {
                name: 'en-US-AriaNeural',
                display: 'Aria (Adult) US',
                styles: ['chat', 'customerservice', 'narration-professional', 'newscast-casual', 'newscast-formal', 'cheerful', 'empathetic', 'angry', 'sad', 'excited', 'friendly', 'terrified', 'shouting', 'unfriendly', 'whispering', 'hopeful'],
                roles: []
            },
            {
                name: 'en-US-SaraNeural',
                display: 'Sara (Adult) US &#174;',
                styles: ['angry', 'cheerful', 'excited', 'friendly', 'hopeful', 'sad', 'shouting', 'terrified', 'unfriendly', 'whispering'],
                roles: []
            },
            {
                name: 'en-US-JaneNeural',
                display: 'Jane (Adult) US &#174;',
                styles: [],
                roles: []
            },
            {
                name: 'en-US-CourtneNeural',
                display: 'Courtney (Adult) US',
                styles: [],
                roles: []
            },
            // ===== OTHER REGIONS =====
            {
                name: 'en-GB-AdaMultilingualNeural',
                display: 'Ada (Adult) GB',
                styles: [],
                roles: []
            },
            {
                name: 'en-GB-SoniaNeural',
                display: 'Sonia (Adult) GB',
                styles: ['cheerful', 'sad'],
                roles: []
            },
            {
                name: 'en-GB-LibbyNeural',
                display: 'Libby (Adult) GB',
                styles: [],
                roles: []
            },
            {
                name: 'en-GB-MaisieNeural',
                display: 'Maisie (Child) GB',
                styles: [],
                roles: []
            },
            {
                name: 'en-AU-NatashaNeural',
                display: 'Natasha (Adult) AU',
                styles: [],
                roles: []
            },
            {
                name: 'en-CA-ClaraNeural',
                display: 'Clara (Adult) CA',
                styles: [],
                roles: []
            },
            {
                name: 'en-IN-NeerjaNeural',
                display: 'Neerja (Adult) IN',
                styles: [],
                roles: []
            },
            {
                name: 'en-ZA-LeahNeural',
                display: 'Leah (Adult) ZA',
                styles: [],
                roles: []
            },
            {
                name: 'en-IE-EmilyNeural',
                display: 'Emily (Adult) IE',
                styles: [],
                roles: []
            },
        ]
    };

    const MAX_CHARACTERS = 450000;
    let currentVoiceData = null;

    // Initialize page
    document.addEventListener('DOMContentLoaded', function () {
        updateCharCount();
        setupEventListeners();
        setupSliders();
    });

    function setupEventListeners() {
        // Input type change
        document.querySelectorAll('input[name="inputType"]').forEach(radio => {
            radio.addEventListener('change', handleInputTypeChange);
        });

        // Gender change
        document.getElementById('gender').addEventListener('change', populateVoices);

        // Voice change
        document.getElementById('voice').addEventListener('change', handleVoiceChange);

        // File upload
        document.getElementById('fileUpload').addEventListener('change', handleFileUpload);

        // Story textarea input
        document.getElementById('story').addEventListener('input', updateCharCount);

        // Form submission
        document.getElementById('narrationForm').addEventListener('submit', handleFormSubmission);
    }

    function setupSliders() {
        // Speech Rate Slider
        const speechRateSlider = document.getElementById('speechRate');
        const speechRateValue = document.getElementById('speechRateValue');
        speechRateSlider.addEventListener('input', function () {
            speechRateValue.textContent = this.value + 'x';
        });

        // Pitch Slider
        const speechPitchSlider = document.getElementById('speechPitch');
        const speechPitchValue = document.getElementById('speechPitchValue');
        speechPitchSlider.addEventListener('input', function () {
            const value = parseInt(this.value);
            speechPitchValue.textContent = (value >= 0 ? '+' : '') + value + 'st';
        });

        // Volume Slider
        const speechVolumeSlider = document.getElementById('speechVolume');
        const speechVolumeValue = document.getElementById('speechVolumeValue');
        speechVolumeSlider.addEventListener('input', function () {
            const value = parseInt(this.value);
            speechVolumeValue.textContent = (value >= 0 ? '+' : '') + value + 'dB';
        });
    }

    function handleInputTypeChange() {
        const inputType = document.querySelector('input[name="inputType"]:checked').value;
        const ssmlTools = document.getElementById('ssmlTools');
        const speechControls = document.getElementById('speechControls');
        const storyTextarea = document.getElementById('story');

        if (inputType === 'ssml') {
            ssmlTools.classList.remove('d-none');
            speechControls.classList.add('d-none');
            storyTextarea.placeholder = 'Enter SSML markup here...\n\nExample:\n<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xml:lang="en-US">\n  Hello! <break time="500ms"/> This is an example of SSML.\n  <prosody rate="slow">This part will be spoken slowly.</prosody>\n</speak>';
        } else {
            ssmlTools.classList.add('d-none');
            speechControls.classList.remove('d-none');
            storyTextarea.placeholder = 'Enter your text here...';
        }
        updateCharCount();
    }

    function populateVoices() {
        const gender = document.getElementById('gender').value;
        const voiceSelect = document.getElementById('voice');
        voiceSelect.innerHTML = '<option value="" selected disabled>Choose voice</option>';

        if (voices[gender]) {
            voices[gender].forEach(voice => {
                const option = document.createElement('option');
                option.value = voice.name;
                option.textContent = voice.display;

                // Highlight Nigerian voices
                if (voice.isNigerian) {
                    option.className = 'nigerian-voice';
                }

                voiceSelect.appendChild(option);
            });
        }

        // Clear style and role selections
        updateSpeakingStyles([]);
        updateVoiceRoles([]);
    }

    function handleVoiceChange() {
        const selectedVoice = document.getElementById('voice').value;
        const gender = document.getElementById('gender').value;

        if (voices[gender]) {
            currentVoiceData = voices[gender].find(voice => voice.name === selectedVoice);
            if (currentVoiceData) {
                updateSpeakingStyles(currentVoiceData.styles);
                updateVoiceRoles(currentVoiceData.roles);
            }
        }
    }

    function updateSpeakingStyles(styles) {
        const styleSelect = document.getElementById('speakingStyle');
        styleSelect.innerHTML = '<option value="">Default (No Style)</option>';

        if (styles && styles.length > 0) {
            styles.forEach(style => {
                const option = document.createElement('option');
                option.value = style;
                option.textContent = capitalizeFirst(style);
                styleSelect.appendChild(option);
            });
            document.getElementById('speakingStyleSection').style.opacity = '1';
        } else {
            document.getElementById('speakingStyleSection').style.opacity = '0.6';
        }
    }

    function updateVoiceRoles(roles) {
        const roleSelect = document.getElementById('voiceRole');
        roleSelect.innerHTML = '<option value="">Default (No Role)</option>';

        if (roles && roles.length > 0) {
            roles.forEach(role => {
                const option = document.createElement('option');
                option.value = role;
                option.textContent = capitalizeFirst(role);
                roleSelect.appendChild(option);
            });
            document.getElementById('roleSection').style.opacity = '1';
        } else {
            document.getElementById('roleSection').style.opacity = '0.6';
        }
    }

    function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function handleFileUpload(event) {
        const file = event.target.files[0];
        if (file && file.type === 'text/plain') {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('story').value = e.target.result;
                updateCharCount();
            };
            reader.readAsText(file);
        } else {
            showError('Please upload a valid .txt file.');
            event.target.value = '';
        }
    }

    function updateCharCount() {
        const storyTextarea = document.getElementById('story');
        const charCountDiv = document.getElementById('charCount');
        let currentLength = storyTextarea.value.length;

        if (currentLength > MAX_CHARACTERS) {
            storyTextarea.value = storyTextarea.value.substring(0, MAX_CHARACTERS);
            currentLength = MAX_CHARACTERS;
        }

        charCountDiv.textContent = `${currentLength} / ${MAX_CHARACTERS} characters`;

        if (currentLength >= MAX_CHARACTERS) {
            charCountDiv.classList.add('exceeded');
        } else {
            charCountDiv.classList.remove('exceeded');
        }
    }

    function insertSSML(type, value) {
        const textarea = document.getElementById('story');
        const cursorPos = textarea.selectionStart;
        const textBefore = textarea.value.substring(0, cursorPos);
        const textAfter = textarea.value.substring(textarea.selectionEnd);

        let ssmlTag = '';

        switch (type) {
            case 'break':
                ssmlTag = `<break time="${value}"/>`;
                break;
            case 'prosody':
                ssmlTag = `<prosody rate="${value}">selected text</prosody>`;
                break;
            case 'emphasis':
                ssmlTag = `<emphasis level="${value}">selected text</emphasis>`;
                break;
            case 'express-as':
                ssmlTag = `<mstts:express-as style="${value}">selected text</mstts:express-as>`;
                break;
        }

        textarea.value = textBefore + ssmlTag + textAfter;
        textarea.focus();
        textarea.setSelectionRange(cursorPos + ssmlTag.length, cursorPos + ssmlTag.length);
        updateCharCount();
    }

    function previewSSML() {
        const inputType = document.querySelector('input[name="inputType"]:checked').value;
        const story = document.getElementById('story').value.trim();
        const voice = document.getElementById('voice').value;
        const speakingStyle = document.getElementById('speakingStyle').value;
        const styleDegree = document.getElementById('styleDegree').value;
        const voiceRole = document.getElementById('voiceRole').value;

        let ssmlContent = '';

        if (inputType === 'ssml') {
            ssmlContent = story;
        } else {
            // Generate SSML from plain text and controls
            const speechRate = document.getElementById('speechRate').value;
            const speechPitch = document.getElementById('speechPitch').value;
            const speechVolume = document.getElementById('speechVolume').value;
            const pauseDuration = document.getElementById('pauseDuration').value;

            let processedText = story.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            // Add auto-pauses
            if (pauseDuration) {
                processedText = processedText.replace(/([.!?])\s+/g, `$1<break time="${pauseDuration}"/> `);
            }

            // Wrap in prosody if needed
            if (speechRate !== '1.0' || speechPitch !== '0' || speechVolume !== '0') {
                let prosodyAttrs = [];
                if (speechRate !== '1.0') prosodyAttrs.push(`rate="${speechRate}"`);
                if (speechPitch !== '0') prosodyAttrs.push(`pitch="${speechPitch >= 0 ? '+' : ''}${speechPitch}st"`);
                if (speechVolume !== '0') prosodyAttrs.push(`volume="${speechVolume >= 0 ? '+' : ''}${speechVolume}dB"`);
                processedText = `<prosody ${prosodyAttrs.join(' ')}>${processedText}</prosody>`;
            }

            // Wrap in express-as if style is selected
            if (speakingStyle) {
                let expressAttrs = [`style="${speakingStyle}"`];
                if (styleDegree) expressAttrs.push(`styledegree="${styleDegree}"`);
                processedText = `<mstts:express-as ${expressAttrs.join(' ')}>${processedText}</mstts:express-as>`;
            }

            // Wrap in role if selected
            if (voiceRole) {
                processedText = `<mstts:express-as role="${voiceRole}">${processedText}</mstts:express-as>`;
            }

            ssmlContent = `<speak version="1.0" xmlns="http://www.w3.org/2001/10/synthesis" xmlns:mstts="http://www.microsoft.com/tts" xml:lang="en-US">
    <voice name="${voice}">
        ${processedText}
    </voice>
</speak>`;
        }

        document.getElementById('ssmlPreviewContent').textContent = ssmlContent;
        new bootstrap.Modal(document.getElementById('ssmlPreviewModal')).show();
    }

    function copySSML() {
        const ssmlContent = document.getElementById('ssmlPreviewContent').textContent;
        navigator.clipboard.writeText(ssmlContent).then(() => {
            showSuccess('SSML copied to clipboard!');
        });
    }

    function handleFormSubmission(e) {
        e.preventDefault();

        const story = document.getElementById('story').value.trim();
        const gender = document.getElementById('gender').value;
        const voice = document.getElementById('voice').value;
        const inputType = document.querySelector('input[name="inputType"]:checked').value;

        if (!story || !gender || !voice) {
            showError('Please fill out all required fields.');
            return;
        }

        if (story.length > MAX_CHARACTERS) {
            showError(`The text exceeds the maximum limit of ${MAX_CHARACTERS} characters.`);
            return;
        }

        showLoading(true);
        hideMessages();

        const formData = new FormData();
        formData.append('story', encodeURIComponent(story));
        formData.append('gender', gender);
        formData.append('voice', voice);
        formData.append('inputType', inputType);

        // Add speaking style and role
        formData.append('speakingStyle', document.getElementById('speakingStyle').value);
        formData.append('styleDegree', document.getElementById('styleDegree').value);
        formData.append('voiceRole', document.getElementById('voiceRole').value);

        // Add speech controls if plain text
        if (inputType === 'plain') {
            const speechRate = document.getElementById('speechRate').value;
            const speechPitch = document.getElementById('speechPitch').value;
            const speechVolume = document.getElementById('speechVolume').value;

            // Convert slider values to SSML format
            formData.append('speechRate', speechRate !== '1.0' ? speechRate : '');
            formData.append('speechPitch', speechPitch !== '0' ? (speechPitch >= 0 ? '+' : '') + speechPitch + 'st' : '');
            formData.append('speechVolume', speechVolume !== '0' ? (speechVolume >= 0 ? '+' : '') + speechVolume + 'dB' : '');
            formData.append('pauseDuration', document.getElementById('pauseDuration').value);
        }

        formData.append('outputFormat', document.getElementById('outputFormat').value);

        // Add advanced features
        formData.append('enableLexicon', document.getElementById('enableLexicon').checked);
        formData.append('enableViseme', document.getElementById('enableViseme').checked);

        fetch('system/text2audio.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                showLoading(false);

                if (data.success) {
                    const audioUrl = data.audio_url;
                    const uniqueId = Date.now();
                    const fileExtension = data.format === 'mp3' ? 'mp3' : 'wav';

                    document.getElementById('downloadLink').href = audioUrl;
                    document.getElementById('downloadLink').download = `audio_${uniqueId}.${fileExtension}`;
                    document.getElementById('audioSource').src = audioUrl;
                    document.getElementById('audioPlayer').load();
                    document.getElementById('result').classList.remove('d-none');

                    // Store audio info for display
                    window.currentAudioInfo = {
                        format: data.format,
                        size: data.size,
                        voice: voice,
                        style: document.getElementById('speakingStyle').value || 'Default',
                        timestamp: new Date().toLocaleString()
                    };

                    showSuccess('Audio generated successfully!');

                    // Scroll to result
                    document.getElementById('result').scrollIntoView({ behavior: 'smooth' });
                } else {
                    showError('Error: ' + data.error);
                }
            })
            .catch(error => {
                showLoading(false);
                console.error('Error:', error);
                showError('An error occurred while generating the audio. Please try again.');
            });
    }

    function showAudioInfo() {
        const audioInfo = document.getElementById('audioInfo');
        if (window.currentAudioInfo) {
            document.getElementById('audioFormat').textContent = window.currentAudioInfo.format.toUpperCase();
            document.getElementById('audioSize').textContent = formatBytes(window.currentAudioInfo.size);
            document.getElementById('audioVoice').textContent = window.currentAudioInfo.voice;
            document.getElementById('audioStyle').textContent = window.currentAudioInfo.style;
            document.getElementById('audioTimestamp').textContent = window.currentAudioInfo.timestamp;
            audioInfo.classList.toggle('d-none');
        }
    }

    function formatBytes(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function showLoading(show) {
        const overlay = document.getElementById('loadingOverlay');
        const submitButton = document.querySelector('button[type="submit"]');

        if (show) {
            overlay.classList.remove('d-none');
            submitButton.disabled = true;

            // Simulate progress
            let progress = 0;
            const progressBar = overlay.querySelector('.progress-bar');
            const interval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress > 90) progress = 90;
                progressBar.style.width = progress + '%';
            }, 500);

            overlay.dataset.progressInterval = interval;
        } else {
            overlay.classList.add('d-none');
            submitButton.disabled = false;

            if (overlay.dataset.progressInterval) {
                clearInterval(overlay.dataset.progressInterval);
                overlay.querySelector('.progress-bar').style.width = '100%';
            }
        }
    }

    function showError(message) {
        const errorDiv = document.getElementById('errorMessage');
        errorDiv.textContent = message;
        errorDiv.classList.remove('d-none');
        errorDiv.scrollIntoView({ behavior: 'smooth' });
    }

    function showSuccess(message) {
        const successDiv = document.getElementById('successMessage');
        successDiv.textContent = message;
        successDiv.classList.remove('d-none');
        successDiv.scrollIntoView({ behavior: 'smooth' });
    }

    function hideMessages() {
        document.getElementById('errorMessage').classList.add('d-none');
        document.getElementById('successMessage').classList.add('d-none');
    }

    function generateAnother() {
        document.getElementById('result').classList.add('d-none');
        document.getElementById('audioInfo').classList.add('d-none');
        document.getElementById('story').focus();
        hideMessages();
    }
</script>
</body>

</html>