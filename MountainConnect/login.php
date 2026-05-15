<?php
require "functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users = readData("users.json");

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    foreach ($users as $user) {
        if ($user["email"] == $email && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            header("Location: index.php");
            exit;
        }
    }

    $error = "Email sau parolă greșită.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="register.php">Înregistrare</a>
</nav>

<div class="container">
    <h2>Autentificare</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email">

        <label>Parolă</label>
        <input type="password" name="password">

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>