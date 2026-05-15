<?php
require "functions.php";
requireLogin();

$user = currentUser();
$routes = readData("routes.json");
$joins = readData("joins.json");
$ratings = readData("ratings.json");
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isParticipant()) {
    $routeId = $_POST["route_id"];
    $stars = intval($_POST["stars"]);
    $comment = trim($_POST["comment"]);

    $routeData = null;

    foreach ($routes as $route) {
        if ($route["id"] == $routeId) {
            $routeData = $route;
        }
    }

    $alreadyRated = false;

    foreach ($ratings as $rating) {
        if ($rating["route_id"] == $routeId && $rating["user_id"] == $user["id"]) {
            $alreadyRated = true;
        }
    }

    if (!$routeData) {
        $message = "Traseu inexistent.";
    } elseif ($routeData["end_date"] >= date("Y-m-d")) {
        $message = "Poți acorda rating doar după finalizarea traseului.";
    } elseif ($alreadyRated) {
        $message = "Ai acordat deja rating acestui traseu.";
    } else {
        $ratings[] = [
            "route_id" => $routeId,
            "guide_id" => $routeData["guide_id"],
            "user_id" => $user["id"],
            "stars" => $stars,
            "comment" => $comment
        ];

        writeData("ratings.json", $ratings);
        $message = "Rating trimis.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Traseele mele</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="routes.php">Trasee</a>
</nav>

<div class="container">
    <h2>Traseele mele</h2>

    <?php if ($message): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <?php foreach ($routes as $route): ?>

        <?php
        $show = false;

        if (isGuide() && $route["guide_id"] == $user["id"]) {
            $show = true;
        }

        if (isParticipant()) {
            foreach ($joins as $join) {
                if ($join["route_id"] == $route["id"] && $join["user_id"] == $user["id"]) {
                    $show = true;
                }
            }
        }

        if (!$show) {
            continue;
        }
        ?>

        <div class="card">
            <h3><?= $route["title"] ?></h3>
            <p><?= $route["description"] ?></p>
            <p><b>Perioadă:</b> <?= $route["start_date"] ?> - <?= $route["end_date"] ?></p>
            <p><b>Dificultate:</b> <?= $route["difficulty"] ?></p>

            <?php if (isParticipant()): ?>
                <form method="post">
                    <input type="hidden" name="route_id" value="<?= $route["id"] ?>">

                    <label>Rating</label>
                    <select name="stars">
                        <option value="1">1 stea</option>
                        <option value="2">2 stele</option>
                        <option value="3">3 stele</option>
                        <option value="4">4 stele</option>
                        <option value="5">5 stele</option>
                    </select>

                    <label>Comentariu</label>
                    <textarea name="comment"></textarea>

                    <button type="submit">Trimite rating</button>
                </form>
            <?php endif; ?>
        </div>

    <?php endforeach; ?>
</div>

</body>
</html>