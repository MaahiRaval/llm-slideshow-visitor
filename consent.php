
<?php

session_start();

require_once "database.php";

$message = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get visitor's private token
$token = $_COOKIE['visitor_token'] ?? '';

$visitor = null;

// Find visitor
if ($token !== '') {

    $stmt = $pdo->prepare("
        SELECT id, name, email
        FROM visitors
        WHERE visitor_token = ?
    ");

    $stmt->execute([$token]);

    $visitor = $stmt->fetch();
}

// Handle permission withdrawal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {

        $message = "Invalid request. Please try again.";

    } elseif (!$visitor) {

        $message = "Visitor not found. Please use the browser where you uploaded your photos.";

    } else {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO consents
                (visitor_id, permission)
                VALUES (?, 0)
            ");

            $stmt->execute([$visitor['id']]);

            $message = "Your photo display permission has been withdrawn successfully!";

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $message = "Something went wrong. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Photo Privacy Settings</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

    <h1>Photo Privacy Settings</h1>

    <?php if ($message): ?>

        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <?php if ($visitor): ?>

        <p>
            Welcome,
            <?= htmlspecialchars($visitor['name']) ?>!
        </p>

        <p>
            You can withdraw permission to display
            your uploaded photos publicly.
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <button type="submit"
                onclick="return confirm('Are you sure you want to withdraw permission?')">

                Withdraw Photo Display Permission

            </button>

        </form>

    <?php else: ?>

        <p>
            We could not identify your visitor account.
            Please use the same browser where you uploaded
            your photos.
        </p>

    <?php endif; ?>

    <a href="index.php">Back to Home</a>

</div>

</body>

</html>
