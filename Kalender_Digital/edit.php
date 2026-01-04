<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM acara WHERE id_acara = '$id'")->fetch_assoc();

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $tgl   = $_POST['tanggal'];
    $jam   = $_POST['waktu_mulai'];
    $ingat = $_POST['status_pengingat'];

    $conn->query("UPDATE acara SET Judul='$judul', Tanggal='$tgl', waktu_mulai='$jam', status_pengingat='$ingat' WHERE id_acara='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Acara</title>
    <style>
        body { font-family: sans-serif; background: #ECEEED; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 8px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #739072; color: white; cursor: pointer; border: none; }
        h2 { color: #3A4D3F; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Acara</h2>
        <form method="POST">
            <label>Judul Acara</label>
            <input type="text" name="judul" value="<?php echo $data['Judul']; ?>" required>
            
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?php echo $data['Tanggal']; ?>" required>
            
            <label>Jam Mulai</label>
            <input type="time" name="waktu_mulai" value="<?php echo $data['waktu_mulai']; ?>" required>
            
            <label>Aktifkan Pengingat?</label>
            <select name="status_pengingat">
                <option value="Tidak" <?php if($data['status_pengingat']=='Tidak') echo 'selected'; ?>>Tidak</option>
                <option value="Ya" <?php if($data['status_pengingat']=='Ya') echo 'selected'; ?>>Ya</option>
            </select>
            
            <button type="submit" name="update">Update Data</button>
            <a href="index.php" style="display:block; text-align:center; color:#555; text-decoration:none; font-size:0.9rem;">Batal</a>
        </form>
    </div>
</body>
</html>