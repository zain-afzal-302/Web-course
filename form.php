<?php
// form.php - handle a simple form submission

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL);

    if ($name === "" || !$email) {
        $message = "Please enter a valid name and email.";
    } else {
        $message = "Thanks, $name! We'll contact you at $email.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
</head>
<body>
    <h1>Contact Form</h1>

    <?php if ($message): ?>
        <p><strong><?= $message ?></strong></p>
    <?php endif; ?>

    <form method="post" action="">
        <label>Name: <input type="text" name="name"></label><br><br>
        <label>Email: <input type="email" name="email"></label><br><br>
        <button type="submit">Send</button>
    </form>
</body>
</html>
