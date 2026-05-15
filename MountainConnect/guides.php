<?php
require "functions.php";

$users = readData("users.json");
$search = $_GET["search"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ghizi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="routes.php">Trasee</a>
</nav>

<div class="container">
    <h2>Ghizi montani</h2>

    <form method="get">
        <label>Caută ghid după nume sau oraș</label>
        <input type="text" name="search" value="<?= $search ?>">
        <button type="submit">Caută</button>
    </form>

    <hr>

    <?php
    $found = false;

    foreach ($users as $user):
        if ($user["role"] !== "Ghid") {
            continue;
        }

        $text = strtolower($user["name"] . " " . $user["city"]);

        if ($search && !str_contains($text, strtolower($search))) {
            continue;
        }

        $found = true;
    ?>

    <div class="card">
        <h3><?= $user["name"] ?></h3>
        <p><b>Oraș:</b> <?= $user["city"] ?></p>
        <p><b>Experiență:</b> <?= $user["experience"] ?></p>
        <p><b>Descriere:</b> <?= $user["description"] ?></p>
        <p><b>Rating:</b> <?= guideRating($user["id"]) ?></p>
    </div>

    <?php endforeach; ?>

    <?php if (!$found): ?>
        <p>Nu există ghizi potriviți.</p>
    <?php endif; ?>
</div>

</body>
</html>