<?php include('includes/header.php'); ?>

<style>
.container {
  width: 80%;
  max-width: 700px;
  margin: 50px auto;
  background: white;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

h2 {
  text-align: center;
  color: #1b5e20;
  margin-bottom: 30px;
}

label {
  display: block;
  margin-top: 15px;
  font-weight: 600;
  color: #1b5e20;
}

select, input {
  width: 100%;
  padding: 10px;
  margin-top: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
}

button {
  background-color: #66bb6a;
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  margin-top: 25px;
}

button:hover {
  background-color: #43a047;
}

.result {
  margin-top: 25px;
  padding: 15px;
  background-color: #e8f5e9;
  border-radius: 8px;
  text-align: center;
  font-weight: bold;
  color: #1b5e20;
  display: none;
}
</style>

<div class="container">
  <h2>Hitung Shipping Cost</h2>

  <label for="mode">Pilih Moda Pengiriman:</label>
  <select id="mode" onchange="showForm()">
    <option value="">-- Pilih Moda --</option>
    <option value="laut">Via Laut</option>
    <option value="udara">Via Udara</option>
  </select>

  <!-- === FORM VIA LAUT === -->
  <div id="formLaut" style="display:none;">
    <label>Panjang (cm)</label>
    <input type="number" id="p" placeholder="Masukkan panjang">

    <label>Lebar (cm)</label>
    <input type="number" id="l" placeholder="Masukkan lebar">

    <label>Tinggi (cm)</label>
    <input type="number" id="t" placeholder="Masukkan tinggi">

    <label>Jenis Barang</label>
    <select id="jenisLaut">
      <option value="">-- Pilih Jenis Barang --</option>
      <option value="elektronik">Elektronik</option>
      <option value="fashion">Fashion</option>
      <option value="lainnya">Lainnya</option>
    </select>

    <button onclick="hitungLaut()">Hitung Ongkir</button>
  </div>

  <!-- === FORM VIA UDARA === -->
  <div id="formUdara" style="display:none;">
    <label>Berat (kg)</label>
    <input type="number" id="berat" placeholder="Masukkan berat paket">

    <label>Jenis Barang</label>
    <select id="jenisUdara">
      <option value="">-- Pilih Jenis Barang --</option>
      <option value="elektronik">Elektronik</option>
      <option value="fashion">Fashion</option>
      <option value="lainnya">Lainnya</option>
    </select>

    <button onclick="hitungUdara()">Hitung Ongkir</button>
  </div>

  <div class="result" id="result"></div>
</div>

<script>
// === TAMPILKAN FORM SESUAI PILIHAN ===
function showForm() {
  let mode = document.getElementById("mode").value;
  document.getElementById("formLaut").style.display = (mode === "laut") ? "block" : "none";
  document.getElementById("formUdara").style.display = (mode === "udara") ? "block" : "none";
  document.getElementById("result").style.display = "none";
}

// === HITUNG ONGKIR VIA LAUT ===
function hitungLaut() {
  let p = parseFloat(document.getElementById("p").value) || 0;
  let l = parseFloat(document.getElementById("l").value) || 0;
  let t = parseFloat(document.getElementById("t").value) || 0;
  let jenis = document.getElementById("jenisLaut").value;

  if (p <= 0 || l <= 0 || t <= 0 || jenis === "") {
    alert("Mohon isi semua data dengan benar!");
    return;
  }

  let cbm = (p * l * t) / 1000000; // hitung dalam meter kubik
  let tarif = 0;

  // tarif berdasarkan jenis barang
  switch(jenis) {
    case "elektronik": tarif = 4500000; break;
    case "fashion": tarif = 6000000; break;
    default: tarif = 5000000; break;
  }

  let total = cbm * tarif;
  document.getElementById("result").innerHTML = 
    `Volume: ${cbm.toFixed(3)} m³<br>Estimasi Ongkir via Laut: <strong>Rp ${total.toLocaleString()}</strong>`;
  document.getElementById("result").style.display = "block";
}

// === HITUNG ONGKIR VIA UDARA ===
function hitungUdara() {
  let berat = parseFloat(document.getElementById("berat").value) || 0;
  let jenis = document.getElementById("jenisUdara").value;

  if (berat <= 0 || jenis === "") {
    alert("Mohon isi semua data dengan benar!");
    return;
  }

  let tarif = 0;
  switch(jenis) {
    case "elektronik": tarif = 185000; break;
    case "fashion": tarif = 220000; break;
    default: tarif = 200000; break;
  }

  let total = berat * tarif;
  document.getElementById("result").innerHTML =
    `Berat: ${berat.toFixed(1)} kg<br>Estimasi Ongkir via Udara: <strong>Rp ${total.toLocaleString()}</strong>`;
  document.getElementById("result").style.display = "block";
}
</script>

<?php include('includes/footer.php'); ?>
