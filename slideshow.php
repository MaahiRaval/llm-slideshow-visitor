
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Visitor Photo Slideshow</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body class="slideshow-page">

    <div class="slideshow-header">

        <h1>Our Beautiful Memories</h1>

        <div class="slideshow-controls">

            <button onclick="previousPhoto()">
                Previous
            </button>

            <button onclick="nextPhoto()">
                Next
            </button>

            <button onclick="toggleFullscreen()">
                Full Screen
            </button>

        </div>

    </div>

    <div class="slideshow-container">

        <div id="emptyMessage">
            Waiting for visitor photos...
        </div>

        <img
            id="slideImage"
            src=""
            alt="Visitor photo"
            style="display:none;"
        >

        <div id="photoDetails"></div>

    </div>

    <div class="slide-footer">

        <span id="photoCounter">0 / 0</span>

        <a href="index.php">Upload Your Photos</a>

    </div>

    <script src="assets/script.js"></script>

</body>

</html>
