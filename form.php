<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulir Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root { --primary:#059669; --primary-dark:#047857; --gold:#f59e0b; --bg:#f1f5f9; --card:#fff; --text:#1e293b; }
  [data-theme="dark"] { --bg:#0f172a; --card:#1e293b; --text:#f8fafc; }
  body { font-family:'Segoe UI',system-ui,sans-serif; background:var(--bg); color:var(--text); transition:.3s; }
  
  .navbar { background: var(--card) !important; border-bottom: 1px solid rgba(0,0,0,.05); }
  .navbar-brand { color: var(--primary) !important; font-weight: 800; }
  
  .card-form { 
    border:none; border-radius:24px; box-shadow:0 10px 40px rgba(0,0,0,.05); 
    background:var(--card); max-width: 900px; margin: 0 auto; overflow: hidden;
  }
  .card-header-custom { 
    background: linear-gradient(135deg, #064e3b, #059669); 
    padding: 2rem; color: white; border-bottom: none;
  }
  
  .form-label { font-weight:600; font-size:.9rem; color:var(--text); margin-bottom: 0.4rem;}
  .form-control, .form-select { 
    border-radius:10px; border:1.5px solid #cbd5e1; padding:.7rem 1rem; 
    transition:.3s; background:var(--card); color:var(--text); 
  }
  .form-control:focus, .form-select:focus { 
    border-color:var(--primary); box-shadow:0 0 0 4px rgba(5,150,105,.15); 
    background:var(--card); color:var(--text); 
  }
  .form-control.is-invalid, .form-select.is-invalid { border-color:#ef4444; }
  .form-control.is-valid, .form-select.is-valid { border-color:#10b981; }
  .form-check-input:checked { background-color:var(--primary); border-color:var(--primary); }
  
  .btn-primary { 
    background:var(--primary); border:none; border-radius:10px; 
    padding:.8rem 2rem; font-weight:700; transition:.3s; 
  }
  .btn-primary:hover { 
    background:var(--primary-dark); transform:translateY(-2px); 
    box-shadow:0 10px 25px rgba(5,150,105,.3); 
  }
  
  .section-title { 
    font-size:.85rem; font-weight:800; text-transform:uppercase; letter-spacing:1.5px; 
    color:var(--primary); margin:1.5rem 0 1rem; padding-bottom:.5rem; 
    border-bottom:2px solid rgba(5,150,105,.15); 
    display: flex; align-items: center;
  }
  .section-title i { font-size: 1.2rem; margin-right: .5rem; }
</style>
</head>
<body>

<nav class="navbar navbar-light sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-arrow-left"></i> Kembali</a>
    <span class="navbar-text fw-bold text-muted">Formulir PPDB</span>
  </div>
</nav>

<div class="container my-5">
  <div class="card card-form">
    <!-- Header Card -->
    <div class="card-header-custom text-center">
      <h3 class="fw-bold mb-1">Formulir Pendaftaran</h3>
      <p class="mb-0 opacity-75 small">Tahun Ajaran 2026/2027</p>
    </div>

    <div class="card-body p-4 p-md-5">
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $_SESSION['error']; unset($_SESSION['error']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form id="formDaftar" action="proses.php" method="POST" novalidate>
        
        <div class="section-title"><i class="bi bi-person-badge"></i> Data Pribadi</div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" placeholder="Sesuai ijazah" required>
            <div id="feedbackNama" class="invalid-feedback small"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label">NISN <span class="text-danger">*</span></label>
            <input type="text" name="nisn" id="nisn" class="form-control" maxlength="10" placeholder="10 digit" required>
            <div id="feedbackNisn" class="invalid-feedback small"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
            <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
          </div>
          <div class="col-12">
            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" id="jkL" required>
              <label class="form-check-label" for="jkL">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" id="jkP" required>
              <label class="form-check-label" for="jkP">Perempuan</label>
            </div>
          </div>
        </div>

        <div class="section-title"><i class="bi bi-geo-alt"></i> Kontak & Sekolah</div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap" required></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
            <input type="text" name="asal_sekolah" class="form-control" placeholder="SMP/MTs" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nomor HP <span class="text-danger">*</span></label>
            <input type="tel" name="no_hp" id="no_hp" class="form-control" placeholder="08xxxx" required>
            <div id="feedbackHp" class="invalid-feedback small"></div>
          </div>
        </div>

        <div class="section-title"><i class="bi bi-mortarboard"></i> Pilihan Jurusan</div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Jurusan <span class="text-danger">*</span></label>
            <select name="jurusan" id="jurusan" class="form-select" required>
              <option value="">-- Pilih Jurusan --</option>
              <option value="RPL">💻 Rekayasa Perangkat Lunak (RPL)</option>
              <option value="TKJ">🌐 Teknik Komputer & Jaringan (TKJ)</option>
            </select>
            <div id="feedbackJurusan" class="invalid-feedback small"></div>
          </div>
        </div>

        <div class="mt-5 text-center">
          <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill" id="btnSubmit">
            <span class="spinner-border spinner-border-sm d-none me-2" id="loadingSpinner" role="status"></span>
            <span id="btnText"><i class="bi bi-send-fill me-2"></i>Kirim & Konfirmasi</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Konfirmasi -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 overflow-hidden" style="background:var(--card);">
      <div class="modal-header border-0 bg-warning text-dark">
        <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-check me-2"></i>Konfirmasi Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="text-muted small mb-3">Periksa kembali data kamu sebelum dikirim:</p>
        <ul class="list-group list-group-flush" id="ringkasanData"></ul>
      </div>
      <div class="modal-footer border-0 px-4 pb-4">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Perbaiki</button>
        <button type="button" class="btn btn-primary rounded-pill px-4" id="btnSetuju"><i class="bi bi-check-circle me-1"></i>Ya, Kirim!</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>