<?php
// 1. Veri Tabanı Bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "spor_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Veri tabanı bağlantısı başarısız: " . $conn->connect_error);
}

// 2. Ligleri Çekme
$sql = "SELECT id, api_league_id, name, country FROM leagues";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canlı Spor Ligleri</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212;
            color: #f4f4f4;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 800px;
            background: #1e1e1e;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            border: 1px solid #2f2f2f;
        }
        h1 {
            color: #3498db;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 25px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:hover {
            background-color: #2a2a2a;
        }
        /* Link Stili */
        .league-link {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .league-link:hover {
            text-decoration: underline;
            color: #2980b9;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #ffcc00;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🏆 Aktif Spor Turnuvaları</h1>
    
    <table>
        <thead>
            <tr>
                <th>Sıra No</th>
                <th>API Turnuva ID</th>
                <th>Turnuva/Lig Adı (Detay için tıkla)</th>
                <th>Ülke</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["api_league_id"] . "</td>";
                    // Tıklanabilir link haline getirdik
                    echo "<td><a class='league-link' href='details.php?id=" . $row["id"] . "'>" . $row["name"] . "</a></td>";
                    echo "<td>" . $row["country"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' class='no-data'>Henüz veri tabanında lig bulunamadı.</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>