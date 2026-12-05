<?php
session_start();
if (!isset($_SESSION['hasil'])) { header("Location: index.php"); exit; }
$h = $_SESSION['hasil'];
unset($_SESSION['hasil']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bukti Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { font-family:'Segoe UI',sans-serif; background:#f1f5f9; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem; }
  
  .ticket { max-width:480px; width:100%; background:#fff; border-radius:24px; box-shadow:0 20px 50px rgba(0,0,0,.08); overflow:hidden; position:relative; }
  
  /* Header Hijau Elegan */
  .ticket-header { 
    background: linear-gradient(135deg, #064e3b, #059669); 
    color:#fff; padding:3rem 2rem 3.5rem; text-align:center; position:relative; 
  }
  .ticket-header::after {
    content:''; position:absolute; bottom:0; left:0; width:100%; height:20px; background: #fff;
    clip-path: polygon(0 100%, 5% 0, 10% 100%, 15% 0, 20% 100%, 25% 0, 30% 100%, 35% 0, 40% 100%, 45% 0, 50% 100%, 55% 0, 60% 100%, 65% 0, 70% 100%, 75% 0, 80% 100%, 85% 0, 90% 100%, 95% 0, 100% 100%);
  }
  
  .ticket-body { padding: 1rem 2.5rem 2.5rem; }
  
  /* Garis Putus-putus ala Tiket */
  .dashed-line { border-top: 2px dashed #cbd5e1; margin: 1.5rem 0; position: relative; }
  .dashed-line::before, .dashed-line::after {
    content:''; position:absolute; top:-12px; width:24px; height:24px; border-radius:50%; background:#f1f5f9;
  }
  .dashed-line::before { left:-2.8rem; }
  .dashed-line::after { right:-2.8rem; }

  .info-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem; }
  .info-row .label { color:#64748b; font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; }
  .info-row .value { font-weight:800; color:#1e293b; font-size:1.1rem; text-align:right; }
  
  .badge-jurusan { background:linear-gradient(to right, #d97706, #f59e0b); color:#fff; padding:.4rem 1rem; border-radius:8px; font-size:.9rem; font-weight:800; }
  
  /* === CSS KHUSUS PRINT === */
  @media print {
    body { background:#fff; padding:0; display:block; }
    .ticket { box-shadow:none; border: 1px solid #ccc; max-width:100%; margin:0 auto; border-radius:0; }
    .btn-container { display:none !important; }
    .ticket-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .badge-jurusan { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .dashed-line::before, .dashed-line::after { background:#fff; }
    .info-row { display: flex !important; flex-direction: row !important; justify-content: space-between !important; }
    .info-row .label { width: 40%; text-align: left; }
    .info-row .value { width: 60%; text-align: right; }
  }
</style>
</head>
<body>

<div class="ticket">
  <div class="ticket-header">
    <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle mb-3" style="width:80px;height:80px;">
      <i class="bi bi-check-lg text-warning" style="font-size:3rem;"></i>
    </div>
    <h4 class="fw-bold mb-1">Pendaftaran Sukses</h4>
    <p class="mb-0 opacity-75 small">SMK PGRI 2 Ponorogo 2025/2026</p>
  </div>

  <div class="ticket-body">
    <div class="text-center mb-4">
      <p class="text-muted small mb-1 text-uppercase fw-bold">Nomor Pendaftaran</p>
      <h3 class="fw-bold font-monospace text-success" style="letter-spacing: 2px;">
        PPDB-<?= str_pad($h['id'], 4, '0', STR_PAD_LEFT) ?>
      </h3>
    </div>

    <div class="info-row">
      <span class="label">Nama</span>
      <span class="value"><?= htmlspecialchars($h['nama']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">NISN</span>
      <span class="value font-monospace"><?= htmlspecialchars($h['nisn']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">Jurusan</span>
      <span class="value"><span class="badge-jurusan"><?= htmlspecialchars($h['jurusan']) ?></span></span>
    </div>

    <div class="dashed-line"></div>
    
    <div class="text-center">
      <i class="bi bi-qr-code text-muted opacity-25" style="font-size:6rem;"></i>
    </div>
    <p class="text-center text-muted small mt-3 mb-0">Tunjukkan bukti ini saat verifikasi berkas di sekolah.</p>
  </div>
</div>

<div class="btn-container position-fixed bottom-0 start-50 translate-middle-x mb-4 d-flex gap-2" style="z-index:999;">
  <a href="index.php" class="btn btn-dark rounded-pill px-4 shadow"><i class="bi bi-house"></i></a>
  <button onclick="window.print()" class="btn btn-success rounded-pill px-4 shadow fw-bold" style="background:var(--primary);"><i class="bi bi-printer me-2"></i>Cetak Tiket</button>
</div>

</body>
</html>