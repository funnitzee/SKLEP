<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$error_message = '';

include 'db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['username']);
    $haslo = $_POST['password'];

    if (empty($login) || empty($haslo)) {
        $error_message = "Uzupełnij login i hasło!";
    } else {
        $login_escaped = $conn->real_escape_string($login);
        $sql = "SELECT id_uzytkownika, haslo FROM users WHERE login='$login_escaped'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($haslo, $row['haslo'])) {
                $_SESSION['user_id'] = $row['id_uzytkownika'];
                $_SESSION['username'] = $login;
                
                header("Location: index.php");
                exit;
            } else {
                $error_message = "Niepoprawne hasło!";
            }
        } else {
            $error_message = "Użytkownik nie istnieje!";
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
    <title>Logowanie</title>
    <link rel="stylesheet" href="../CSS/logowanie.css">
</head>
<body>
    <header>
      <h2>LOGOWANIE</h2>
    </header>
    <div id="container">
        <div id="left">
            
        </div>
        <div id="loginBack">
            <div id="login">
                <form method="POST" action="logowanie.php">
                    <label>Login</label><br>
                    <input type="text" name="username" required><br>

                    <label>Hasło</label><br>
                    <input type="password" name="password" required><br>

                    <?php if ($error_message): ?>
                        <p style="color: red; font-weight: bold;"><?php echo $error_message; ?></p>
                    <?php endif; ?>

                    <button type="submit">Zaloguj się</button>
                </form>
                <a href="rejestracja.php" id="mar">Rejestracja</a>
            </div>
        </div>
    </div>
</body>
</html>