<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PT Trans Harvest Express</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* RESET & FLEX LAYOUT */
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #1b5e20;
      background-color: #f8fff9;
      display: flex;
      flex-direction: column;
    }

    /* === NAVBAR (Matcha Green) === */
    .navbar {
      width: 100%;
      background-color: #7aaf5df5; /* matcha hijau seperti button */
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 60px;
      box-sizing: border-box;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
      flex-shrink: 0;
    }

    .navbar .logo {
      display: flex;
      align-items: center;
    }

    .navbar .logo img {
      width: 50px;
      margin-right: 10px;
    }

    .navbar .logo h2 {
      margin: 0;
      color: #145a32;
      font-weight: 700;
    }

    .navbar a {
      text-decoration: none;
      color: #145a32;
      margin-left: 25px;
      font-weight: 500;
      transition: 0.3s ease;
      padding: 6px 10px;
      border-radius: 6px;
    }

    .navbar a:hover {
      background-color: #4caf50;
      color: #ffffff;
    }

    /* === MAIN CONTENT (ISI HALAMAN) === */
    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 30px 20px;
      box-sizing: border-box;
    }
  </style>
</head>
<body>

<!-- HEADER -->
<div class="navbar">
  <div class="logo">
    <img src="assets/img/logo.png" alt="Logo">
    <h2>Trans Harvest Express</h2>
  </div>
  <div>
    <a href="index.php">Home</a>
    <a href="tracking.php">Tracking Paket</a>
    <a href="shipping-cost.php">Hitung Shipping Cost</a>
  </div>
</div>

<!-- Mulai konten -->
<main>
