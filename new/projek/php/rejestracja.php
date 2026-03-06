<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$error_message = '';
$success_message = '';

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['username']);
    $haslo = $_POST['password'];
    $haslo2 = $_POST['password2'];

    if (empty($login) || empty($haslo) || empty($haslo2)) {
        $error_message = "Wszystkie pola są wymagane!";
    } elseif (strlen($haslo) < 4) {
        $error_message = "Hasło musi mieć co najmniej 4 znaki!";
    } elseif ($haslo !== $haslo2) {
        $error_message = "Hasła nie są takie same!";
    } else {
        $check = $conn->query("SELECT * FROM users WHERE login='" . $conn->real_escape_string($login) . "'");
        if ($check->num_rows > 0) {
            $error_message = "Użytkownik już istnieje!";
        } else {
            $hashed_password = password_hash($haslo, PASSWORD_DEFAULT);
            $login_escaped = $conn->real_escape_string($login);
            $sql = "INSERT INTO users (login, haslo) VALUES ('$login_escaped', '$hashed_password')";
            if ($conn->query($sql) === TRUE) {
                $success_message = "Rejestracja zakończona sukcesem! <a href='logowanie.php'>Kliknij tutaj aby się zalogować</a>";
            } else {
                $error_message = "Błąd bazy danych: " . $conn->error;
            }
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja BLOG</title>
    <link rel="stylesheet" href="../CSS/rejestracja.css">
</head>
<body>
<header>
   <h2>REJESTRACJA</h2>  
</header>
<div id="container">
    <div id="left"></div>
    <div id="loginBack">
        <div id="login">
            <form action="rejestracja.php" method="post">
                <label>Login/e-mail</label><br>
                <input type="text" name="username" required><br>

                <label>Hasło</label><br>
                <input type="password" name="password" required><br>

                <label>Potwierdź Hasło</label><br>
                <input type="password" name="password2" required><br>
                
                <?php if ($error_message): ?>
                    <p id="error" style="color: red;"><?php echo $error_message; ?></p>
                <?php endif; ?>
                <?php if ($success_message): ?>
                    <p style="color: green;"><?php echo $success_message; ?></p>
                <?php endif; ?>
                <button type="submit">Zarejestruj się</button>
            </form>
            <a href="logowanie.php" id="mar">Logowanie</a>
        </div>
    </div>
</div>
</body>
</html>