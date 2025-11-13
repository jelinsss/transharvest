<?php
session_start();
include '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tarif WHERE id_tarif='$id'"));

if(isset($_POST['update'])){
    $jenis = $_POST['jenis_barang'];
    $laut = $_POST['tarif_laut'];
    $udara = $_POST['tarif_udara'];
    mysqli_query($conn, "UPDATE tarif SET jenis_barang='$jenis', tarif_laut='$laut', tarif_udara='$udara' WHERE id_tarif='$id'");
    header("Location: tarif.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="admin-header">
  <a href="tarif.php" style="color:white;">⬅ Kembali</a>
  <h2>Edit Tarif Shipping</h2>
</div>

<div class="admin-container">
  <form method="POST">
      <label>Jenis Barang:</label>
      <input type="text" name="jenis_barang" value="<?=$data['jenis_barang']?>" required>

      <label>Tarif Laut (per CBM):</label>
      <input type="number" name="tarif_laut" value="<?=$data['tarif_laut']?>" required>

      <label>Tarif Udara (per KG):</label>
      <input type="number" name="tarif_udara" value="<?=$data['tarif_udara']?>" required>

      <button type="submit" name="update">Simpan Perubahan</button>
  </form>
</div>
