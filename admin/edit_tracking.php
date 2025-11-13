<?php
session_start();
include '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengiriman WHERE id_pengiriman='$id'"));

if(isset($_POST['update'])){
    $lokasi = $_POST['lokasi'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE pengiriman SET lokasi_terakhir='$lokasi', status='$status', waktu_update=NOW() WHERE id_pengiriman='$id'");
    header("Location: tracking.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="admin-header">
  <a href="tracking.php" style="color:white;">⬅ Kembali</a>
  <h2>Edit Data Pengiriman</h2>
</div>

<div class="admin-container">
  <form method="POST">
      <label>Nomor Resi:</label>
      <input type="text" value="<?=$data['no_resi']?>" readonly>
      
      <label>Lokasi Terakhir:</label>
      <input type="text" name="lokasi" value="<?=$data['lokasi_terakhir']?>" required>

      <label>Status Pengiriman:</label>
      <select name="status" required>
          <option <?=$data['status']=='Diterima di Gudang'?'selected':''?>>Diterima di Gudang</option>
          <option <?=$data['status']=='Dalam Perjalanan'?'selected':''?>>Dalam Perjalanan</option>
          <option <?=$data['status']=='Tiba di Tujuan'?'selected':''?>>Tiba di Tujuan</option>
          <option <?=$data['status']=='Selesai'?'selected':''?>>Selesai</option>
      </select>

      <button type="submit" name="update">Simpan Perubahan</button>
  </form>
</div>
