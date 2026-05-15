<?php
require "functions.php";

$routes = readData("routes.json");
$users = readData("users.json");
$joins = readData("joins.json");

$message = "";

if (isset($_GET["join"])) {
    requireLogin();

    if (!isParticipant()) {
        $message = "Doar participanții se pot înscrie la trasee.";
    } else {
        $routeId = $_GET["join"];
        $userId = currentUser()["id"];

        $alreadyJoined = false;
        $count = 0;
        $max = 0;

        foreach ($routes as $route) {
            if ($route["id"] == $routeId) {
                $max = $route["max_participants"];
            }
        }

        foreach ($joins as $join) {
            if ($join["route_id"] == $routeId) {
                $count++;
            }

            if ($join["route_id"] == $routeId && $join["user_id"] == $userId) {
                $alreadyJoined = true;
            }
        }

        if ($alreadyJoined) {
            $message = "Ești deja înscris la acest traseu.";
        } elseif ($count >= $max) {
            $message = "Nu mai sunt locuri disponibile.";
        } else {
            $joins[] = [
                "route_id" => $routeId,
                "user_id" => $userId
            ];

            writeData("joins.json", $joins);
            $message = "Te-ai înscris cu succes.";
        }
    }
}

$search = $_GET["search"] ?? "";
$difficulty = $_GET["difficulty"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trasee disponibile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="guides.php">Ghizi</a>
</nav>

<div class="container">
    <h2>Trasee disponibile</h2>

    <?php if ($message): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <form method="get">
        <label>Caută după titlu, locație sau ghid</label>
        <input type="text" name="search" value="<?= $search ?>">

        <label>Dificultate</label>
        <select name="difficulty">
            <option value="">Toate</option>
            <option value="T1" <?= $difficulty == "T1" ? "selected" : "" ?>>T1</option>
            <option value="T2" <?= $difficulty == "T2" ? "selected" : "" ?>>T2</option>
            <option value="T3" <?= $difficulty == "T3" ? "selected" : "" ?>>T3</option>
            <option value="T4" <?= $difficulty == "T4" ? "selected" : "" ?>>T4</option>
            <option value="T5" <?= $difficulty == "T5" ? "selected" : "" ?>>T5</option>
            <option value="T6" <?= $difficulty == "T6" ? "selected" : "" ?>>T6</option>
        </select>

        <button type="submit">Caută</button>
    </form>

    <hr>

    <?php
    $found = false;

    foreach ($routes as $route):
        $guideName = "Necunoscut";
        foreach ($users as $user) {
            if ($user["id"] == $route["guide_id"]) {
                $guideName = $user["name"];
            }
        }

        $text = strtolower($route["title"] . " " . $route["meeting_place"] . " " . $route["final_location"] . " " . $guideName);

        if ($search && !str_contains($text, strtolower($search))) {
            continue;
        }

        if ($difficulty && !str_starts_with($route["difficulty"], $difficulty)) {
            continue;
        }

        $found = true;
    ?>

    <div class="card">
        <h3><?= $route["title"] ?></h3>
        <p><?= $route["description"] ?></p>
        <p><b>Ghid:</b> <?= $guideName ?> | <b>Rating:</b> <?= guideRating($route["guide_id"]) ?></p>
        <p><b>Perioadă:</b> <?= $route["start_date"] ?> - <?= $route["end_date"] ?></p>
        <p><b>Întâlnire:</b> <?= $route["meeting_place"] ?></p>
        <p><b>Final:</b> <?= $route["final_location"] ?></p>
        <p><b>Dificultate:</b> <?= $route["difficulty"] ?></p>
        <p><b>Durată:</b> <?= $route["duration"] ?></p>
        <p><b>Echipament:</b> <?= $route["equipment"] ?></p>
        <p><b>Locuri maxime:</b> <?= $route["max_participants"] ?></p>

        <?php if (currentUser() && isParticipant()): ?>
            <a class="btn" href="routes.php?join=<?= $route["id"] ?>">Join</a>
        <?php endif; ?>
    </div>

    <?php endforeach; ?>

    <?php if (!$found): ?>
        <p>Nu există rezultate potrivite.</p>
    <?php endif; ?>
</div>

</body>
</html>