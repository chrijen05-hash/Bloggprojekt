<?php include("config.php"); ?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogg</title>
</head>
<body>

    <h1>Välkommen till den enda bloggwebbplatsen i världen!</h1>

    <?php if(isset($_SESSION['user'])): ?>
        <p>Hej, <?php echo $_SESSION['user']; ?>!</p>
        <a href="create_post.php">Skapa nytt inlägg</a>
        <a href="logout.php">Logga ut</a>
    <?php else: ?>
        <a href="login.php">Logga in</a>
    <?php endif; ?>

    <hr>

    <?php
    $result = $conn->query("SELECT * FROM posts ORDER BY datum DESC");

    while ($row = $result->fetch_assoc()) {
    echo "<h2>" . htmlspecialchars($row['rubrik']) . "</h2>";
    echo "<p>" . htmlspecialchars($row['innehåll']) . "</p>";
    echo "<small>" . $row['skribent'] . " - " . $row['datum'] . "</small><hr>";
}
?>
</body>
</html>

