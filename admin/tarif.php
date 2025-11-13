<?php
session_start();
include '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Tambah Tarif
if(isset($_POST['tambah'])){
  $jenis = $_POST['jenis_barang'];
  $laut = $_POST['tarif_laut'];
  $udara = $_POST['tarif_udara'];
  mysqli_query($conn, "INSERT INTO tarif (jenis_barang, tarif_laut, tarif_udara) VALUES ('$jenis','$laut','$udara')");
  header("Location: tarif.php");
}

// Hapus Tarif
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM tarif WHERE id_tarif='$id'");
  header("Location: tarif.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="admin-header">
  <a href="dashboard.php" style="color:white;text-decoration:none;">⬅ Dashboard</a>
  <h2>Kelola Tarif Shipping</h2>
  <a href="logout.php" style="color:white;text-decoration:none;">Logout</a>
</div>

<div class="admin-container">
  <h3>Tambah Jenis Barang</h3>
  <form method="POST">
      <input type="text" name="jenis_barang" placeholder="Jenis Barang" required>
      <input type="number" name="tarif_laut" placeholder="Tarif Laut (per CBM)" required>
      <input type="number" name="tarif_udara" placeholder="Tarif Udara (per KG)" required>
      <button type="submit" name="tambah">Tambah</button>
  </form>

  <h3 style="margin-top:40px;">Daftar Tarif Shipping</h3>
  <table class="admin-table">
      <tr>
          <th>No</th>
          <th>Jenis Barang</th>
          <th>Tarif Laut (CBM)</th>
          <th>Tarif Udara (KG)</th>
          <th>Aksi</th>
      </tr>
      <?php
      $no = 1;
      $data = mysqli_query($conn, "SELECT * FROM tarif ORDER BY id_tarif DESC");
      while($row = mysqli_fetch_assoc($data)){
          echo "<tr>
              <td>$no</td>
              <td>$row[jenis_barang]</td>
              <td>Rp ".number_format($row['tarif_laut'],0,',','.')."</td>
              <td>Rp ".number_format($row['tarif_udara'],0,',','.')."</td>
              <td>
                <a class='btn-edit' href='edit_tarif.php?id=$row[id_tarif]'>✏️ Edit</a>
                <a class='btn-delete' href='?hapus=$row[id_tarif]' onclick='return confirm(\"Yakin hapus data ini?\")'>🗑️ Hapus</a>
              </td>
          </tr>";
          $no++;
      }
      ?>
  </table>
</div>
