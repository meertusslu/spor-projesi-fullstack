<?php
// 1. Veri Tabanı Bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "spor_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// 2. URL parametrelerini alalım
$match_id = isset($_GET['match_id']) ? intval($_GET['match_id']) : 0;
$vote = isset($_GET['vote']) ? $_GET['vote'] : '';
$league_id = isset($_GET['league_id']) ? intval($_GET['league_id']) : 1;

// 3. Sadece geçerli oy tiplerini kabul edelim ve veri tabanını güncelleyelim
if ($match_id > 0 && in_array($vote, ['home', 'draw', 'away'])) {
    if ($vote == 'home') {
        $sql = "UPDATE matches SET vote_home = vote_home + 1 WHERE id = $match_id";
    } elseif ($vote == 'draw') {
        $sql = "UPDATE matches SET vote_draw = vote_draw + 1 WHERE id = $match_id";
    } elseif ($vote == 'away') {
        $sql = "UPDATE matches SET vote_away = vote_away + 1 WHERE id = $match_id";
    }
    
    $conn->query($sql);
}

$conn->close();

// 4. Oy verme işlemi bitince kullanıcıyı tekrar geldiği detay sayfasına geri gönderelim
header("Location: details.php?id=" . $league_id);
exit;
?>