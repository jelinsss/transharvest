<?php
session_start();
include '../includes/db.php';
if(!isset($_SESSION['admin'])) header("Location: login.php");

// Tambah Data
if(isset($_POST['tambah'])){
  $resi = $_POST['no_resi'];
  $lokasi = $_POST['lokasi'];
  $status = $_POST['status'];
  mysqli_query($conn, "INSERT INTO pengiriman (no_resi, lokasi_terakhir, status) VALUES ('$resi','$lokasi','$status')");
  header("Location: tracking.php");
}

// Hapus Data
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM pengiriman WHERE id_pengiriman='$id'");
  header("Location: tracking.php");
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="admin-header">
  <a href="dashboard.php" style="color:white;text-decoration:none;">⬅ Dashboard</a>
  <h2>Kelola Tracking Paket</h2>
  <a href="logout.php" style="color:white;text-decoration:none;">Logout</a>
</div>

<div class="admin-container">
  <h3>Tambah Data Pengiriman</h3>
  <form method="POST">
      <input type="text" name="no_resi" placeholder="Nomor Resi" required>
      <input type="text" name="lokasi" placeholder="Lokasi Terakhir" required>
      <select name="status" required>
          <option value="Diterima di Gudang">Diterima di Gudang</option>
          <option value="Dalam Perjalanan">Dalam Perjalanan</option>
          <option value="Tiba di Tujuan">Tiba di Tujuan</option>
          <option value="Selesai">Selesai</option>
      </select>
      <button type="submit" name="tambah">Tambah Data</button>
  </form>

  <h3 style="margin-top:40px;">Daftar Pengiriman</h3>
  <table class="admin-table">
      <tr>
          <th>No</th>
          <th>Nomor Resi</th>
          <th>Lokasi Terakhir</th>
          <th>Status</th>
          <th>Update Terakhir</th>
          <th>Aksi</th>
      </tr>
      <?php
      $no = 1;
      $data = mysqli_query($conn, "SELECT * FROM pengiriman ORDER BY waktu_update DESC");
      while($row = mysqli_fetch_assoc($data)){
          echo "<tr>
              <td>$no</td>
              <td>$row[no_resi]</td>
              <td>$row[lokasi_terakhir]</td>
              <td>$row[status]</td>
              <td>$row[waktu_update]</td>
              <td>
                <a class='btn-edit' href='edit_tracking.php?id=$row[id_pengiriman]'>✏️ Edit</a>
                <a class='btn-delete' href='?hapus=$row[id_pengiriman]' onclick='return confirm(\"Yakin hapus data ini?\")'>🗑️ Hapus</a>
              </td>
          </tr>";
          $no++;
      }
      ?>
  </table>
</div>
