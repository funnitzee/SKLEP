<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Mini Sklep</title>
    <link href="../style/admin.css" rel="stylesheet"> 
</head>
<body>
    <h2><center>📊 Panel Administracyjny</center></h2>
    <h3>Dodaj nowy produkt</h3>

    <form method="post" enctype="multipart/form-data">
        <label for="nazwa">Nazwa produktu:</label><br>
        <input type="text" id="nazwa" name="nazwa" required><br>

        <label for="opis">Opis produktu:</label><br>
        <textarea id="opis" name="opis" required></textarea><br>

        <label for="cena">Cena brutto (PLN):</label><br>
        <input type="number" id="cena" name="cena" step="0.01" min="0" required><br><br>

        <label for="stan">Stan magazynowy:</label><br>
        <input type="number" id="stan" name="stan" min="0" value="0" required><br><br>

        <label for="kategoria">Kategoria (opcjonalnie):</label><br>
        <input type="text" id="kategoria" name="kategoria"><br>

        <label for="producent">Producent (opcjonalnie):</label><br>
        <input type="text" id="producent" name="producent"><br><br>

        <label for="zdjecie">Zdjęcie produktu:</label><br>
        <input type="file" id="zdjecie" name="zdjecie" accept="image/*"><br><br>

        <input type="submit" name="przeslij" value="✅ Dodaj produkt">
    </form>

    <?php
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        require_once(__DIR__ . '/../inculudes/db.php');

        if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['przeslij'])) {
            $nazwa = $_POST['nazwa'];
            $opis = $_POST['opis'];
            $cena = (float)$_POST['cena'];
            $stan = (int)$_POST['stan'];
            $kategoria = !empty($_POST['kategoria']) ? $_POST['kategoria'] : null;
            $producent = !empty($_POST['producent']) ? $_POST['producent'] : null;

            // Obsługa zdjęcia
            $zdjecie_filename = null;
            if(isset($_FILES['zdjecie']) && $_FILES['zdjecie']['size'] > 0) {
                $upload_dir = '../rsc/img/produkty/';
                if(!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = pathinfo($_FILES['zdjecie']['name'], PATHINFO_EXTENSION);
                $zdjecie_filename = uniqid() . '.' . $file_ext;
                $upload_path = $upload_dir . $zdjecie_filename;
                
                if(move_uploaded_file($_FILES['zdjecie']['tmp_name'], $upload_path)) {
                    $zdjecie_filename = $zdjecie_filename;
                } else {
                    $zdjecie_filename = null;
                }
            }

            // Obsługa kategorii
            $kategoria_id = null;
            if($kategoria) {
                $stmt = $conn->prepare("SELECT id FROM kategorie WHERE nazwa = ?");
                $stmt->bind_param("s", $kategoria);
                $stmt->execute();
                $result = $stmt->get_result();
                if($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $kategoria_id = $row['id'];
                } else {
                    $stmt = $conn->prepare("INSERT INTO kategorie (nazwa) VALUES (?)");
                    $stmt->bind_param("s", $kategoria);
                    $stmt->execute();
                    $kategoria_id = $conn->insert_id;
                }
            }

            // Obsługa producenta
            $producent_id = null;
            if($producent) {
                $stmt = $conn->prepare("SELECT id FROM producenci WHERE nazwa = ?");
                $stmt->bind_param("s", $producent);
                $stmt->execute();
                $result = $stmt->get_result();
                if($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $producent_id = $row['id'];
                } else {
                    $stmt = $conn->prepare("INSERT INTO producenci (nazwa) VALUES (?)");
                    $stmt->bind_param("s", $producent);
                    $stmt->execute();
                    $producent_id = $conn->insert_id;
                }
            }

            // Dodajemy produkt
            $stmt = $conn->prepare("INSERT INTO produkty (nazwa, opis, cena_brutto, stan_magazynowy, zdjecie, kategoria_id, producent_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdisii", $nazwa, $opis, $cena, $stan, $zdjecie_filename, $kategoria_id, $producent_id);

            if($stmt->execute()) {
                echo "<p style='color: green; font-weight: bold;'>✅ Dodano produkt: <b>$nazwa</b></p>";
            } else {
                echo "<p style='color: red;'>❌ Błąd: ".$conn->error."</p>";
            }
            $stmt->close();
        }

    ?>

    <hr>
    <h3>📦 Lista produktów</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Cena</th>
            <th>Stan</th>
            <th>Kategoria</th>
            <th>Producent</th>
        </tr>
        <?php
            $result = $conn->query("SELECT p.*, k.nazwa as kat, pr.nazwa as prod FROM produkty p LEFT JOIN kategorie k ON p.kategoria_id = k.id LEFT JOIN producenci pr ON p.producent_id = pr.id");
            if($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>".$row['nazwa']."</td>";
                    echo "<td>".$row['cena_brutto']." PLN</td>";
                    echo "<td>".$row['stan_magazynowy']."</td>";
                    echo "<td>".$row['kat']."</td>";
                    echo "<td>".$row['prod']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align: center;'>Brak produktów</td></tr>";
            }
        ?>
    </table>
</body>
</html>