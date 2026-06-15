<?php include("config.php"); ?>

<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM användare WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $password === $user['password']) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Fel användarnamn eller lösenord.";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logga in</title>
    <link rel="stylesheet" href="style.css">
</html>
<body>
    <h1>Logga in</h1>

    <form method="POST">
        <input type="text" name="username" placeholder="Användarnamn" required><br><br>
        <input type="password" name="password" placeholder="Lösenord" required><br><br>
        <button type="submit">Logga in</button>
    </form>
    <p style="color: red;"><?php echo $error; ?></p>
</body>