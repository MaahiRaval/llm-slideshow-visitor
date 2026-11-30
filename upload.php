
<?php

session_start();

require_once "database.php";

function finishUpload($message) {
    $_SESSION['message'] = $message;
    header("Location: index.php");
    exit;
}

// Validate CSRF token
if (
    empty($_POST['csrf_token']) ||
    !hash_equals(
        $_SESSION['csrf_token'] ?? '',
        $_POST['csrf_token']
    )
) {
    finishUpload("Invalid request. Please try again.");
}

// Get visitor details
$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));

if ($name === '' || strlen($name) > 100) {
    finishUpload("Please enter a valid name.");
}

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 254
) {
    finishUpload("Please enter a valid email address.");
}

// Check consent
if (($_POST['consent'] ?? '') !== '1') {
    finishUpload("Photo display permission is required.");
}

// Check uploaded photos
if (!isset($_FILES['photos'])) {
    finishUpload("Please select some photos.");
}

$files = $_FILES['photos'];

if (
    !is_array($files['name']) ||
    count($files['name']) < 1 ||
    count($files['name']) > 8
) {
    finishUpload("Please upload between 1 and 8 photos.");
}

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

$uploadFolder = __DIR__ . "/uploads/";

if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0755, true);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);

$savedFiles = [];

try {

    // Find visitor using email
    $stmt = $pdo->prepare("
        SELECT id, visitor_token
        FROM visitors
        WHERE email = ?
    ");

    $stmt->execute([$email]);

    $visitor = $stmt->fetch();

    if ($visitor) {

        // Returning visitor
        $visitorId = $visitor['id'];
        $visitorToken = $visitor['visitor_token'];

        if (empty($visitorToken)) {
            $visitorToken = bin2hex(random_bytes(32));
        }

        $stmt = $pdo->prepare("
            UPDATE visitors
            SET name = ?, visitor_token = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $name,
            $visitorToken,
            $visitorId
        ]);

    } else {

        // New visitor
        $visitorToken = bin2hex(random_bytes(32));

        $stmt = $pdo->prepare("
            INSERT INTO visitors (name, email, visitor_token)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $email,
            $visitorToken
        ]);

        $visitorId = $pdo->lastInsertId();
    }

    // Save visitor identification cookie
    setcookie("visitor_token", $visitorToken, [
        'expires' => time() + (365 * 24 * 60 * 60),
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) &&
                    $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Save latest consent permission
    $stmt = $pdo->prepare("
        INSERT INTO consents (visitor_id, permission)
        VALUES (?, 1)
    ");

    $stmt->execute([$visitorId]);

    // Process photos
    for ($i = 0; $i < count($files['name']); $i++) {

        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        if (
            $files['size'][$i] <= 0 ||
            $files['size'][$i] > 5 * 1024 * 1024
        ) {
            continue;
        }

        $tmpName = $files['tmp_name'][$i];

        $mimeType = $finfo->file($tmpName);

        if (!isset($allowedTypes[$mimeType])) {
            continue;
        }

        $extension = $allowedTypes[$mimeType];

        $filename = bin2hex(random_bytes(16))
                    . "." . $extension;

        $destination = $uploadFolder . $filename;

        if (move_uploaded_file($tmpName, $destination)) {

            $stmt = $pdo->prepare("
                INSERT INTO photos (visitor_id, filename)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $visitorId,
                $filename
            ]);

            $savedFiles[] = $filename;
        }
    }

    if (count($savedFiles) === 0) {
        finishUpload(
            "No valid photos were uploaded. Please check your files."
        );
    }

    finishUpload(
        count($savedFiles) .
        " photo(s) uploaded successfully! Welcome, " .
        $name . "!"
    );

} catch (Throwable $e) {

    foreach ($savedFiles as $file) {

        $path = $uploadFolder . $file;

        if (file_exists($path)) {
            unlink($path);
        }
    }

    error_log($e->getMessage());

    finishUpload("Something went wrong. Please try again.");

}

?>
