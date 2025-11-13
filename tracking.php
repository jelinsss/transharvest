<?php include 'includes/header.php'; include 'includes/db.php'; ?>

<div class="container">
  <h2>Tracking Paket</h2>
  <form method="GET">
      <label>Masukkan Nomor Resi:</label>
      <input type="text" name="resi" placeholder="Contoh: THX12345" required>
      <button type="submit">Tracking</button>
  </form>

  <?php
  if(isset($_GET['resi'])){
      $resi = $_GET['resi'];
      $query = mysqli_query($conn, "SELECT * FROM pengiriman WHERE no_resi='$resi'");
      if(mysqli_num_rows($query) > 0){
          $data = mysqli_fetch_assoc($query);
          echo "
          <div class='result'>
              <h3>Nomor Resi: $data[no_resi]</h3>
              <p><b>Status:</b> $data[status]</p>
              <p><b>Lokasi Terakhir:</b> $data[lokasi_terakhir]</p>
              <p><b>Update Terakhir:</b> $data[waktu_update]</p>
          </div>";
      } else {
          echo "<p style='color:red;'>Nomor resi tidak ditemukan.</p>";
      }
  }
  ?>
</div>

<?php include 'includes/footer.php'; ?>
