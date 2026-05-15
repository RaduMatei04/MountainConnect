<?php
session_start();

function readData($file) {
    $path = __DIR__ . "/data/" . $file;
    if (!file_exists($path)) {
        file_put_contents($path, "[]");
    }

    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function writeData($file, $data) {
    $path = __DIR__ . "/data/" . $file;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function currentUser() {
    if (!isset($_SESSION["user_id"])) {
        return null;
    }

    $users = readData("users.json");

    foreach ($users as $user) {
        if ($user["id"] == $_SESSION["user_id"]) {
            return $user;
        }
    }

    return null;
}

function requireLogin() {
    if (!currentUser()) {
        header("Location: login.php");
        exit;
    }
}

function isGuide() {
    $user = currentUser();
    return $user && $user["role"] === "Ghid";
}

function isParticipant() {
    $user = currentUser();
    return $user && $user["role"] === "Participant";
}

function guideRating($guideId) {
    $ratings = readData("ratings.json");
    $sum = 0;
    $count = 0;

    foreach ($ratings as $rating) {
        if ($rating["guide_id"] == $guideId) {
            $sum += $rating["stars"];
            $count++;
        }
    }

    if ($count == 0) {
        return "Fără rating";
    }

    return round($sum / $count, 2) . " / 5";
}
?>