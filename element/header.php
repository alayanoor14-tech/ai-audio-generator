<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if(isset($pagename)){ echo $pagename; } ?></title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS (Optional) -->
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 30px;
        }

        .form-section {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
        }

        .navbar {
            margin-bottom: 20px;
        }

        .form-control {
            margin-bottom: 15px;
        }

        /* Make textarea adjustable */
        textarea {
            resize: both;
            min-height: 150px;
        }

        /* Hide response initially */
        #formMessage {
            display: none;
        }

        /* Styling for copy button */
        .copy-btn {
            cursor: pointer;
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
        }

        .copy-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="../">Ai Tales Maker</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../video">Video</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../image">Image</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../text2audio">Audio</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>