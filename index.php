<?php include('includes/header.php'); ?>

<style>
/* === HERO SECTION === */
.hero {
  width: 100%;
  max-width: 900px;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  text-align: center;
  background: none;
  padding: 40px 20px;
}

.hero img {
  width: 200px;
  margin-bottom: 20px;
  animation: float 3s ease-in-out infinite;
}

.hero h1 {
  font-size: 42px;
  color: #1b5e20;
  margin-bottom: 25px;
  font-weight: 700;
}

.hero-buttons {
  display: flex;
  gap: 15px;
  justify-content: center;
}

.hero-buttons button {
  background-color: #66bb6a;
  border: none;
  padding: 14px 28px;
  border-radius: 10px;
  color: white;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

.hero-buttons button:hover {
  background-color: #43a047;
  transform: translateY(-3px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

@keyframes float {
  0% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
  100% { transform: translateY(0); }
}

/* Responsif untuk HP */
@media (max-width: 768px) {
  .hero h1 { font-size: 32px; }
  .hero img { width: 150px; }
  .hero-buttons { flex-direction: column; }
}
</style>

<div class="hero">
  <img src="assets/img/logo.png" alt="Logo Trans Harvest">
  <h1>✈️SELAMAT DATANG🚢</h1>

  <div class="hero-buttons">
    <a href="tracking.php"><button>Tracking Your Paket</button></a>
    <a href="shipping-cost.php"><button>Hitung Shipping Cost</button></a>
  </div>
</div>

<?php include('includes/footer.php'); ?>
