

<?php

session_start();

// Generate security token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get message after upload
$message = $_SESSION['message'] ?? '';

unset($_SESSION['message']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>LLM Photo Slideshow</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Welcome to Our Photo Slideshow!</h1>

    <p>
        Share your favourite memories with us.
        Upload your photos and see them on our slideshow screen.
    </p>

    <!-- Display success or error message -->

    <?php if (!empty($message)): ?>

        <div class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>


    <!-- Visitor photo upload form -->

    <form action="upload.php"
          method="POST"
          enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <!-- Visitor name -->

        <label for="name">Your Name</label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            maxlength="100"
            required
        >


        <!-- Visitor email -->

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email address"
            maxlength="254"
            required
        >


        <!-- Photo selection -->

        <label for="photos">Select Your Photos</label>

        <input
            type="file"
            id="photos"
            name="photos[]"
            accept="image/jpeg,image/png,image/webp"
            multiple
            required
        >

        <p class="small-text">
            Maximum 5 MB per photo.
            JPG, PNG and WEBP formats only.
            You can upload up to 8 photos.
        </p>


        <!-- Photo display permission -->

        <div class="consent">

            <input
                type="checkbox"
                name="consent"
                value="1"
                id="consent"
                required
            >

            <label for="consent">
                I give permission for my uploaded photos
                to be displayed publicly on the slideshow.
            </label>

        </div>


        <!-- Upload button -->

        <button type="submit">
            Upload My Photos
        </button>

    </form>


    <!-- Navigation links -->

    <div class="navigation-links">

        <a href="slideshow.php">
            View Photo Slideshow
        </a>

        <br><br>

        <a href="consent.php">
            Manage My Photo Privacy
        </a>

    </div>

</div>

</body>

</html>
