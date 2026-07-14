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

// 2. URL'den gelen lig ID'sini alalım
$lig_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Lig Detayını Çekelim
$lig_sql = "SELECT * FROM leagues WHERE id = $lig_id";
$lig_result = $conn->query($lig_sql);
$lig = $lig_result->fetch_assoc();

if (!$lig) {
    die("Lig bulunamadı!");
}

// 4. Bu Lige Ait Maçları Çekelim
$mac_sql = "SELECT * FROM matches WHERE league_id = $lig_id ORDER BY match_date ASC";
$mac_result = $conn->query($mac_sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lig['name']; ?> - Detaylar</title>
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
            border: 1px solid #2f2f2f;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
        h1 {
            color: #3498db;
            margin-top: 0;
        }
        .meta-info {
            background-color: #2a2a2a;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .match-card {
            background: #252525;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #3498db;
        }
        .team-name {
            font-weight: bold;
            font-size: 1.1em;
        }
        .score {
            font-size: 1.3em;
            font-weight: bold;
            background: #3498db;
            padding: 5px 15px;
            border-radius: 5px;
            color: white;
        }
        .match-date {
            font-size: 0.9em;
            color: #888;
        }
        .no-matches {
            text-align: center;
            padding: 30px;
            color: #ffcc00;
            background: #252525;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-btn">⬅ Lig Listesine Dön</a>
    
    <h1>🏆 <?php echo $lig['name']; ?></h1>
    
    <div class="meta-info">
        <p><strong>Ülke:</strong> <?php echo $lig['country']; ?></p>
        <p><strong>Sistem ID:</strong> <?php echo $lig['id']; ?></p>
 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "spor_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Veri tabanı bağlantısı başarısız: " . $conn->connect_error);
}

$lig_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$lig_sql = "SELECT * FROM leagues WHERE id = $lig_id";
$lig_result = $conn->query($lig_sql);
$lig = $lig_result->fetch_assoc();

if (!$lig) {
    die("Lig bulunamadı!");
}

$mac_sql = "SELECT * FROM matches WHERE league_id = $lig_id ORDER BY match_date ASC";
$mac_result = $conn->query($mac_sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lig['name']; ?> - Detaylar</title>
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
            border: 1px solid #2f2f2f;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .back-btn:hover {
            text-decoration: underline;
        }
        h1 {
            color: #3498db;
            margin-top: 0;
        }
        .meta-info {
            background-color: #2a2a2a;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .match-card {
            background: #252525;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #3498db;
        }
        .match-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .team-name {
            font-weight: bold;
            font-size: 1.2em;
        }
        .score {
            font-size: 1.3em;
            font-weight: bold;
            background: #3498db;
            padding: 5px 15px;
            border-radius: 5px;
            color: white;
        }
        .match-date {
            font-size: 0.9em;
            color: #888;
        }
        /* Oylama Alanı */
        .vote-section {
            background: #1e1e1e;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #333;
        }
        .vote-title {
            font-size: 0.95em;
            color: #aaa;
            margin-bottom: 10px;
            text-align: center;
        }
        .vote-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .vote-btn {
            flex: 1;
            background: #2c3e50;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            font-size: 0.9em;
            transition: background 0.2s;
        }
        .vote-btn:hover {
            background: #34495e;
        }
        .vote-btn.home-btn { border-bottom: 3px solid #2ecc71; }
        .vote-btn.draw-btn { border-bottom: 3px solid #f1c40f; }
        .vote-btn.away-btn { border-bottom: 3px solid #e74c3c; }
        
        /* Oran Çubukları */
        .vote-results {
            display: flex;
            height: 25px;
            border-radius: 5px;
            overflow: hidden;
            background: #444;
        }
        .result-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.85em;
            transition: width 0.5s ease;
        }
        .bar-home { background: #2ecc71; }
        .bar-draw { background: #f1c40f; color: #121212; }
        .bar-away { background: #e74c3c; }
        
        .no-matches {
            text-align: center;
            padding: 30px;
            color: #ffcc00;
            background: #252525;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-btn">⬅ Lig Listesine Dön</a>
    
    <h1>🏆 <?php echo $lig['name']; ?></h1>
    
    <div class="meta-info">
        <p><strong>Ülke:</strong> <?php echo $lig['country']; ?></p>
        <p><strong>Sistem ID:</strong> <?php echo $lig['id']; ?></p>
    </div>

    <h2>📅 Lig Fikstürü & Maçlar</h2>

    <?php
    if ($mac_result->num_rows > 0) {
        while($mac = $mac_result->fetch_assoc()) {
            echo "<div class='match-card'>";
            
            // Maç Başlığı (Takımlar ve Skor)
            echo "<div class='match-header'>";
            echo "<div>";
            echo "<span class='team-name'>" . $mac['home_team'] . "</span> vs <span class='team-name'>" . $mac['away_team'] . "</span>";
            echo "<div class='match-date'>" . date("d.m.Y H:i", strtotime($mac['match_date'])) . " - " . $mac['match_status'] . "</div>";
            echo "</div>";
            
            $score_text = ($mac['home_score'] !== null) ? $mac['home_score'] . " - " . $mac['away_score'] : "vs";
            echo "<div class='score'>" . $score_text . "</div>";
            echo "</div>";
            
            // Toplam Oyları Hesaplayalım
            $total_votes = $mac['vote_home'] + $mac['vote_draw'] + $mac['vote_away'];
            
            // Yüzdeleri Hesaplayalım (Eğer hiç oy yoksa her şey %33 olsun)
            if ($total_votes > 0) {
                $pct_home = round(($mac['vote_home'] / $total_votes) * 100);
                $pct_draw = round(($mac['vote_draw'] / $total_votes) * 100);
                $pct_away = round((100 - ($pct_home + $pct_draw))); // Toplamın tam 100 yapması için küsurat düzeltmesi
            } else {
                $pct_home = 33;
                $pct_draw = 34;
                $pct_away = 33;
            }
            
            // Oylama Bölümü
            echo "<div class='vote-section'>";
            echo "<div class='vote-title'>🤔 Bu maçı kim kazanır? (Toplam Oy: $total_votes)</div>";
            
            echo "<div class='vote-buttons'>";
            echo "<a href='vote.php?match_id=" . $mac['id'] . "&vote=home&league_id=" . $lig_id . "' class='vote-btn home-btn'>1 (Ev Sahibi)</a>";
            echo "<a href='vote.php?match_id=" . $mac['id'] . "&vote=draw&league_id=" . $lig_id . "' class='vote-btn draw-btn'>X (Beraberlik)</a>";
            echo "<a href='vote.php?match_id=" . $mac['id'] . "&vote=away&league_id=" . $lig_id . "' class='vote-btn away-btn'>2 (Deplasman)</a>";
            echo "</div>";
            
            // Oy Sonuç Barı
            echo "<div class='vote-results'>";
            if ($total_votes > 0) {
                if ($mac['vote_home'] > 0) echo "<div class='result-bar bar-home' style='width: {$pct_home}%'>%{$pct_home}</div>";
                if ($mac['vote_draw'] > 0) echo "<div class='result-bar bar-draw' style='width: {$pct_draw}%'>%{$pct_draw}</div>";
                if ($mac['vote_away'] > 0) echo "<div class='result-bar bar-away' style='width: {$pct_away}%'>%{$pct_away}</div>";
            } else {
                echo "<div style='width: 100%; text-align: center; line-height: 25px; color: #888; font-size: 0.85em;'>Henüz oy kullanılmadı. İlk oyu sen ver!</div>";
            }
            echo "</div>";
            
            echo "</div>"; // vote-section end
            echo "</div>"; // match-card end
        }
    } else {
        echo "<div class='no-matches'>Bu lige ait henüz maç kaydı bulunmuyor.</div>";
    }
    $conn->close();
    ?>
</div>

</body>
</html>