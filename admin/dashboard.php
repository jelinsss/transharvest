<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>

<?php include '../includes/db.php'; ?>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="navbar" style="background:linear-gradient(90deg, #63c167ab, #63c167ab); color:white; padding:15px;">
  <h2>Dashboard Admin - Trans Harvest Express</h2>
  <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
</div>

<div class="container" style="text-align:center;">
  <h3>Selamat Datang, <span style="color:#43a047;"><?=$_SESSION['admin']?></span> 👋</h3>
  <p>Silakan pilih menu di bawah ini untuk mengelola sistem:</p>

  <div style="margin-top:40px;">
      <a href="tracking.php"><button>Kelola Tracking Paket</button></a>
      <a href="tarif.php"><button>Kelola Tarif Shipping</button></a>
  </div>
</div>
