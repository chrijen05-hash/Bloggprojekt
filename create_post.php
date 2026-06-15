<?php include("config.php");?>

<?php
if (!isset($_SESSION["user"])) {
    header("Location: Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rubrik = $_POST["rubrik"];
    $innehåll = $_POST["innehåll"];
    
    $stmt = $conn->prepare("INSERT INTO posts (rubrik, innehåll, datum, skribent) VALUES (?, ?, NOW(), ?)");
    $stmt->bind_param("sss", $rubrik, $innehåll, $_SESSION["user"]);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skapa inlägg</title>
</html>

<body>
    <h1>Skapa nytt inlägg</h1>

    <form method="POST">
        <input type="text" name="rubrik" placeholder="Rubrik" required><br><br>
        <textarea name="innehåll" placeholder="Innehåll" required></textarea><br><br>
        <button type="submit">Publicera</button>
        <a href="index.php">Avbryt</a>
    </form>
</body>
</html>