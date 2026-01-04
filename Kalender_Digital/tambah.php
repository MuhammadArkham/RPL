<?php
include 'koneksi.php';
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $tgl   = $_POST['tanggal'];
    $jam   = $_POST['waktu_mulai'];
    $ingat = $_POST['status_pengingat'];

    $conn->query("INSERT INTO acara (Judul, Tanggal, waktu_mulai, status_pengingat) VALUES ('$judul','$tgl','$jam','$ingat')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Acara</title>
    <style>
        body { font-family: sans-serif; background: #ECEEED; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 8px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3A4D3F; color: white; cursor: pointer; border: none; }
        h2 { color: #3A4D3F; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Acara Baru</h2>
        <form method="POST">
            <label>Judul Acara</label>
            <input type="text" name="judul" required>
            
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>
            
            <label>Jam Mulai</label>
            <input type="time" name="waktu_mulai" required>
            
            <label>Aktifkan Pengingat?</label>
            <select name="status_pengingat">
                <option value="Tidak">Tidak</option>
                <option value="Ya">Ya</option>
            </select>
            
            <button type="submit" name="simpan">Simpan Data</button>
            <a href="index.php" style="display:block; text-align:center; color:#555; text-decoration:none; font-size:0.9rem;">Kembali</a>
        </form>
    </div>
</body>
</html>