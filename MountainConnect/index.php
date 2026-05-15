<?php require "functions.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>MountainConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Acasă</a>
    <a href="routes.php">Trasee</a>
    <a href="guides.php">Ghizi</a>
    <a href="terms.php">Termeni</a>

    <?php if (currentUser()): ?>
        <a href="profile.php">Profilul meu</a>
        <a href="my_routes.php">Traseele mele</a>
        <?php if (isGuide()): ?>
            <a href="create_route.php">Publică traseu</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="register.php">Înregistrare</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>

<div class="container">
    <h1>MountainConnect</h1>
    <p>Platformă web pentru organizarea și participarea la trasee montane.</p>

    <p>
        Ghizii pot publica trasee, iar participanții pot căuta trasee potrivite,
        se pot înscrie și pot acorda rating după finalizare.
    </p>
</div>

</body>
</html>