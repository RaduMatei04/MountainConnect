<?php
require "functions.php";
requireLogin();

$user = currentUser();
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $users = readData("users.json");

    foreach ($users as &$u) {
        if ($u["id"] == $user["id"]) {
            $u["city"] = trim($_POST["city"]);
            $u["experience"] = $_POST["experience"];
            $u["description"] = trim($_POST["description"]);
        }
    }

    writeData("users.json", $users);
    $success = "Profil actualizat.";
    $user = currentUser();
}

if (isset($_GET["delete"])) {
    $users = readData("users.json");
    $users = array_filter($users, fn($u) => $u["id"] != $user["id"]);
    writeData("users.json", array_values($users));

    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profilul meu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Profilul meu</h2>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <p><b>Nume:</b> <?= $user["name"] ?></p>
    <p><b>Email:</b> <?= $user["email"] ?></p>
    <p><b>Rol:</b> <?= $user["role"] ?></p>

    <form method="post">
        <label>Oraș</label>
        <input type="text" name="city" value="<?= $user["city"] ?>">

        <label>Nivel experiență</label>
        <select name="experience">
            <option <?= $user["experience"] == "Începător" ? "selected" : "" ?>>Începător</option>
            <option <?= $user["experience"] == "Mediu" ? "selected" : "" ?>>Mediu</option>
            <option <?= $user["experience"] == "Avansat" ? "selected" : "" ?>>Avansat</option>
        </select>

        <label>Descriere</label>
        <textarea name="description"><?= $user["description"] ?></textarea>

        <button type="submit">Salvează</button>
    </form>

    <br>

    <a class="btn" href="profile.php?delete=1" onclick="return confirm('Sigur vrei să ștergi contul?')">
        Șterge cont
    </a>
</div>

</body>
</html>