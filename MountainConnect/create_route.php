<?php
require "functions.php";
requireLogin();

if (!isGuide()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $routes = readData("routes.json");

    $startDate = $_POST["start_date"];
    $endDate = $_POST["end_date"];

    if ($_POST["title"] == "" || $_POST["description"] == "" || $startDate == "" || $endDate == "") {
        $error = "Completează toate câmpurile obligatorii.";
    } elseif ($startDate < date("Y-m-d")) {
        $error = "Data de început nu poate fi în trecut.";
    } else {
        $routes[] = [
            "id" => uniqid(),
            "guide_id" => currentUser()["id"],
            "title" => trim($_POST["title"]),
            "description" => trim($_POST["description"]),
            "start_date" => $startDate,
            "end_date" => $endDate,
            "meeting_place" => trim($_POST["meeting_place"]),
            "final_location" => trim($_POST["final_location"]),
            "difficulty" => $_POST["difficulty"],
            "duration" => trim($_POST["duration"]),
            "equipment" => trim($_POST["equipment"]),
            "max_participants" => intval($_POST["max_participants"])
        ];

        writeData("routes.json", $routes);
        header("Location: routes.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Publică traseu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="routes.php">Trasee</a>
</nav>

<div class="container">
    <h2>Publică traseu</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Titlu</label>
        <input type="text" name="title">

        <label>Descriere</label>
        <textarea name="description"></textarea>

        <label>Dată început</label>
        <input type="date" name="start_date">

        <label>Dată finalizare</label>
        <input type="date" name="end_date">

        <label>Loc întâlnire</label>
        <input type="text" name="meeting_place">

        <label>Locație finală</label>
        <input type="text" name="final_location">

        <label>Dificultate SAC</label>
        <select name="difficulty">
            <option>T1 - ușor</option>
            <option>T2 - montan ușor</option>
            <option>T3 - mediu</option>
            <option>T4 - dificil</option>
            <option>T5 - foarte dificil</option>
            <option>T6 - extrem</option>
        </select>

        <label>Durată estimată</label>
        <input type="text" name="duration">

        <label>Echipament obligatoriu</label>
        <textarea name="equipment"></textarea>

        <label>Număr maxim participanți</label>
        <input type="number" name="max_participants" min="1">

        <button type="submit">Publică</button>
    </form>
</div>

</body>
</html>