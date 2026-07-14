import mysql.connector
from datetime import datetime

# Trendyol Süper Lig ID Tanımlamaları
SUPER_LIG_API_ID = 52
BUGUN = "2026-07-14"

try:
    # 1. MySQL Bağlantısı
    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="spor_db"
    )
    cursor = db.cursor()
    print("✅ Veri tabanı bağlantısı başarılı!")

    # 2. Önce leagues tablosunda Trendyol Süper Lig'i temizleyip yeniden ekleyelim
    cursor.execute("DELETE FROM leagues WHERE id = 1")
    sql_league = """
    INSERT INTO leagues (id, api_league_id, name, country) 
    VALUES (1, %s, %s, %s)
    """
    cursor.execute(sql_league, (SUPER_LIG_API_ID, "Trendyol Süper Lig", "Türkiye"))
    db.commit()
    print("🏆 Trendyol Süper Lig tablosu başarıyla oluşturuldu!")

    # 3. Eski maçları temizleyelim ki her çalıştırdığımızda üst üste binmesin
    cursor.execute("DELETE FROM matches")
    db.commit()

    # 4. Trendyol Süper Lig Gerçek Takımları ve Fikstür Simülasyonu
    print("🔄 Süper Lig derbileri ve haftalık fikstür veri tabanına yazılıyor...")
    
    # Gerçek takım eşleşmeleri, skorlar ve durumlar
    ornek_maclar = [
        ("Galatasaray", "Fenerbahçe", 2, 1, "Finished", f"{BUGUN} 19:00:00"),
        ("Beşiktaş", "Trabzonspor", 1, 1, "Finished", f"{BUGUN} 21:45:00"),
        ("Başakşehir", "Eyüpspor", 0, 2, "Finished", f"{BUGUN} 20:00:00"),
        ("Konyaspor", "Sivasspor", None, None, "Not Started", f"{BUGUN} 18:00:00"),
        ("Antalyaspor", "Göztepe", None, None, "Not Started", f"{BUGUN} 20:30:00"),
        ("Samsunspor", "Kasımpaşa", None, None, "Not Started", f"{BUGUN} 21:00:00")
    ]
    
    for home, away, h_score, a_score, status, m_date in ornek_maclar:
        sql_match = """
        INSERT INTO matches (league_id, home_team, away_team, home_score, away_score, match_status, match_date)
        VALUES (%s, %s, %s, %s, %s, %s, %s)
        """
        cursor.execute(sql_match, (1, home, away, h_score, a_score, status, m_date))
    
    db.commit()
    print("🎉 Trendyol Süper Lig maçları başarıyla veri tabanına kaydedildi!")

except Exception as e:
    print(f"❌ Hata: {e}")
finally:
    if 'db' in locals() and db.is_connected():
        cursor.close()
        db.close()
        print("🔌 Bağlantı güvenli bir şekilde kapatıldı.")