<?php
require "functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users = readData("users.json");

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    $city = trim($_POST["city"]);
    $experience = $_POST["experience"];
    $description = trim($_POST["description"]);

    if ($name == "" || $email == "" || $password == "" || $city == "" || $description == "") {
        $error = "Toate câmpurile obligatorii trebuie completate.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalid.";
    } elseif (strlen($password) < 6) {
        $error = "Parola trebuie să aibă minim 6 caractere.";
    } else {
        foreach ($users as $user) {
            if ($user["email"] == $email) {
                $error = "Emailul este deja folosit.";
                break;
            }
        }
    }

    if ($error == "") {
        $users[] = [
            "id" => uniqid(),
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT),
            "role" => $role,
            "city" => $city,
            "experience" => $experience,
            "description" => $description
        ];

        writeData("users.json", $users);
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Înregistrare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="login.php">Login</a>
</nav>

<div class="container">
    <h2>Înregistrare</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Nume complet</label>
        <input type="text" name="name">

        <label>Email</label>
        <input type="email" name="email">

        <label>Parolă</label>
        <input type="password" name="password">

        <label>Rol</label>
        <select name="role">
            <option>Participant</option>
            <option>Ghid</option>
        </select>

        <label>Oraș</label>
        <input type="text" name="city">

        <label>Nivel experiență</label>
        <select name="experience">
            <option>Începător</option>
            <option>Mediu</option>
            <option>Avansat</option>
        </select>

        <label>Descriere personală</label>
        <textarea name="description"></textarea>

        <button type="submit">Creează cont</button>
    </form>
</div>

</body>
</html>