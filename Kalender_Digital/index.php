<?php 
// 1. SET ZONA WAKTU KE INDONESIA (WIB)
date_default_timezone_set('Asia/Jakarta');

include 'koneksi.php'; 

// --- LOGIKA DELETE ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM acara WHERE id_acara = '$id'");
    header("Location: index.php");
}

// --- LOGIKA KALENDER ---
$month = date('m');
$year = date('Y');
$firstDayTimestamp = mktime(0,0,0,$month,1,$year);
$numberDays = date('t', $firstDayTimestamp); 
$dayOfWeek = date('w', $firstDayTimestamp);

$bulanIndo = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April',
    '05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus',
    '09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];

// --- PERSIAPAN DATA NOTIFIKASI ---
$today = date('Y-m-d');
$sqlNotif = "SELECT Judul, waktu_mulai FROM acara WHERE Tanggal = '$today' AND status_pengingat = 'Ya'";
$resultNotif = $conn->query($sqlNotif);
$dataNotif = [];

while($row = $resultNotif->fetch_assoc()){
    $waktuBersih = date('H:i', strtotime($row['waktu_mulai']));
    $dataNotif[] = [
        'judul' => $row['Judul'],
        'waktu' => $waktuBersih
    ];
}
$jsonNotif = json_encode($dataNotif);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalender Digital Modern</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* IMPORT FONT POPPINS */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-dark: #2F3E33;
            --primary-sage: #739072;
            --sage-light: #C4D7C2;
            --accent-gold: #D4A373;
            --bg-gradient: linear-gradient(135deg, #F1F4F1 0%, #E3EBE4 100%);
            --white: #ffffff;
            --text-main: #2D3436;
            --shadow-card: 0 10px 40px rgba(47, 62, 51, 0.08);
            --radius-lg: 24px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body { 
            background: var(--bg-gradient); 
            color: var(--text-main); 
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* BACKGROUND DEKORATIF (BLOBS) */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            z-index: -1;
            filter: blur(80px);
            opacity: 0.6;
        }
        body::before { background: #A3B899; top: -100px; left: -100px; }
        body::after { background: #D4A373; bottom: -100px; right: -100px; opacity: 0.3; }

        /* CONTAINER UTAMA (GLASS EFFECT) */
        .container { 
            max-width: 1100px; 
            margin: 0 auto; 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            padding: 40px; 
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            border: 1px solid rgba(255,255,255,0.9);
        }

        /* HERO SECTION */
        .hero-section {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; padding-bottom: 20px;
            border-bottom: 2px solid rgba(115, 144, 114, 0.1);
        }
        .hero-text h1 { font-size: 2.2rem; color: var(--primary-dark); font-weight: 700; }
        .hero-text p { color: #666; font-size: 0.95rem; }

        /* TOMBOL */
        .btn-add {
            background: var(--primary-dark); color: white; padding: 12px 25px;
            border-radius: 12px; text-decoration: none; font-weight: 500;
            transition: 0.3s; display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 15px rgba(47, 62, 51, 0.2);
        }
        .btn-add:hover { transform: translateY(-3px); background: var(--primary-sage); }

        #btn-izin {
            background: var(--accent-gold); color: white; border: none; padding: 10px 20px;
            border-radius: 12px; font-weight: 600; cursor: pointer;
            transition: 0.3s; margin-left: 10px;
        }
        #btn-izin:hover { filter: brightness(1.1); transform: translateY(-2px); }

        /* KALENDER */
        .calendar-wrapper {
            background: var(--primary-dark); padding: 30px;
            border-radius: var(--radius-lg); color: white; margin-bottom: 40px;
            position: relative; overflow: hidden;
        }
        .calendar-wrapper::after {
            content: ''; position: absolute; top: 0; right: 0; width: 150px; height: 150px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }
        .calendar-header {
            display: grid; grid-template-columns: repeat(7, 1fr);
            text-align: center; font-weight: 600; color: var(--sage-light);
            margin-bottom: 15px; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;
        }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        
        .day-box {
            background: rgba(255, 255, 255, 0.05); min-height: 100px; padding: 15px;
            border-radius: 16px; position: relative; transition: 0.3s; cursor: pointer;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .day-box:hover { background: rgba(255, 255, 255, 0.15); transform: scale(1.02); }
        .day-box.today { border: 2px solid var(--accent-gold); background: rgba(212, 163, 115, 0.1); }
        
        .event-dot {
            width: 8px; height: 8px; background: var(--accent-gold);
            border-radius: 50%; position: absolute; bottom: 15px; right: 15px;
            box-shadow: 0 0 10px var(--accent-gold);
        }

        /* AGENDA GRID LAYOUT */
        .agenda-section h2 { 
            font-size: 1.5rem; margin-bottom: 20px; color: var(--primary-dark);
            display: flex; align-items: center; gap: 10px;
        }
        .agenda-section h2::before {
            content: ''; width: 6px; height: 24px; background: var(--accent-gold); border-radius: 4px;
        }

        .agenda-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); /* Grid 2 Kolom Responsif */
            gap: 20px;
        }

        .agenda-item {
            background: white; padding: 20px; border-radius: 18px; border: 1px solid #eee;
            display: flex; justify-content: space-between; align-items: center;
            transition: 0.3s; position: relative; overflow: hidden;
        }
        .agenda-item::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 6px; background: var(--primary-sage);
        }
        .agenda-item:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

        .agenda-info h3 { font-size: 1.1rem; margin-bottom: 5px; color: var(--primary-dark); }
        .agenda-info small { color: #888; font-size: 0.85rem; display: flex; align-items: center; gap: 6px;}

        .btn-action {
            width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
            border-radius: 10px; color: white; text-decoration: none; transition: 0.2s;
        }
        .btn-edit { background: #F4A261; }
        .btn-del { background: #E76F51; }
        .btn-action:hover { transform: scale(1.1); }
    </style>
</head>
<body>

    <div class="container">
        <div class="hero-section">
            <div class="hero-text">
                <h1><?php echo $bulanIndo[date('m')]; ?> <?php echo date('Y'); ?></h1>
                <p>Jadwal Kegiatan & Agenda</p> 
                <p style="font-size: 0.8rem; color: #999; margin-top: 5px;">Waktu Server: <?php echo date('H:i'); ?> WIB</p>
                
                <div style="margin-top: 15px;">
                    <a href="tambah.php" class="btn-add"><i class="fas fa-plus"></i> Tambah Acara</a>
                    <button id="btn-izin" onclick="mintaIzin()"><i class="fas fa-bell"></i> Aktifkan Notifikasi</button>
                </div>
            </div>
            <div style="font-size: 4rem; color: var(--primary-sage); opacity: 0.8; margin-right: 20px;">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>

        <div class="calendar-wrapper">
            <div class="calendar-header"><div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div></div>
            <div class="calendar-grid">
                <?php
                for($k=0; $k < $dayOfWeek; $k++){ echo "<div></div>"; }
                for($day=1; $day <= $numberDays; $day++){
                    $tgl = "$year-$month-" . str_pad($day, 2, "0", STR_PAD_LEFT);
                    $hasEvent = ($conn->query("SELECT * FROM acara WHERE Tanggal='$tgl'")->num_rows > 0) ? '<span class="event-dot"></span>' : '';
                    echo "<div class='day-box ".(($tgl==date('Y-m-d'))?'today':'')."'><span style='font-weight:bold'>$day</span>$hasEvent</div>";
                }
                ?>
            </div>
        </div>

        <div class="agenda-section">
            <h2>Daftar Agenda</h2>
            
            <div class="agenda-list">
                <?php
                $sql = "SELECT * FROM acara ORDER BY Tanggal ASC";
                $result = $conn->query($sql);
                if($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()){
                        echo '<div class="agenda-item">
                                <div class="agenda-info">
                                    <h3>'.$row['Judul'].'</h3>
                                    <small><i class="fas fa-calendar"></i> '.date('d M Y', strtotime($row['Tanggal'])).'</small>
                                    <small><i class="fas fa-clock"></i> '.$row['waktu_mulai'].' WIB</small>
                                    <small style="color:var(--primary-sage); font-weight:600; margin-top:4px;">Pengingat: '.$row['status_pengingat'].'</small>
                                </div>
                                <div style="display:flex; gap:8px;">
                                    <a href="edit.php?id='.$row['id_acara'].'" class="btn-action btn-edit"><i class="fas fa-pen"></i></a>
                                    <a href="index.php?hapus='.$row['id_acara'].'" class="btn-action btn-del" onclick="return confirm(\'Yakin hapus?\')"><i class="fas fa-trash"></i></a>
                                </div>
                              </div>';
                    }
                } else { 
                    echo "<p style='grid-column: 1/-1; text-align:center; color:#999; padding: 20px;'>Belum ada acara yang tersimpan.</p>"; 
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        const daftarAcara = <?php echo $jsonNotif; ?>;
        const sudahDiingatkan = [];

        console.log("Data Acara Hari Ini:", daftarAcara);

        function mintaIzin() {
            if (!("Notification" in window)) {
                alert("Browser tidak support notifikasi.");
            } else {
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        document.getElementById("btn-izin").style.display = "none";
                        new Notification("Tes Notifikasi", { body: "Sistem pengingat aktif!" });
                    }
                });
            }
        }

        if (Notification.permission !== "granted") {
            document.getElementById("btn-izin").style.display = "inline-block";
        }

        setInterval(() => {
            const sekarang = new Date();
            const jam = String(sekarang.getHours()).padStart(2, '0');
            const menit = String(sekarang.getMinutes()).padStart(2, '0');
            const jamSekarang = jam + ":" + menit; 

            daftarAcara.forEach(acara => {
                if (acara.waktu === jamSekarang && !sudahDiingatkan.includes(acara.judul)) {
                    if (Notification.permission === "granted") {
                        new Notification("⏰ PENGINGAT ACARA!", {
                            body: "Saatnya: " + acara.judul,
                            icon: "https://cdn-icons-png.flaticon.com/512/2693/2693507.png"
                        });
                    } else {
                        alert("⏰ PENGINGAT: Saatnya " + acara.judul);
                    }
                    sudahDiingatkan.push(acara.judul);
                }
            });
        }, 1000);
    </script>
</body>
</html>