<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$errors = [];

$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name is invalid. It must be between 2 and 60 characters.';
    }

    if (!validate_email($email)) {
        $errors['email'] = 'Email is invalid.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message is invalid. It must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Us</title>
</head>

<body>

    <h1>Contact Us</h1>

    <?php if (isset($_GET['success'])): ?>
        <p>Thank you! Your message has been submitted successfully.</p>
    <?php endif; ?>

    <form method="post" action="index.php">

        <label>
            Name:
            <input type="text"
                   name="name"
                   value="<?= htmlspecialchars($name) ?>">
        </label>

        <?php if (isset($errors['name'])): ?>
            <span><?= htmlspecialchars($errors['name']) ?></span>
        <?php endif; ?>

        <br><br>

        <label>
            Email:
            <input type="email"
                   name="email"
                   value="<?= htmlspecialchars($email) ?>">
        </label>

        <?php if (isset($errors['email'])): ?>
            <span><?= htmlspecialchars($errors['email']) ?></span>
        <?php endif; ?>

        <br><br>

        <label>
            Message:
            <textarea name="message"><?= htmlspecialchars($message) ?></textarea>
        </label>

        <?php if (isset($errors['message'])): ?>
            <span><?= htmlspecialchars($errors['message']) ?></span>
        <?php endif; ?>

        <br><br>

        <button type="submit">Send</button>

    </form>

</body>

</html>