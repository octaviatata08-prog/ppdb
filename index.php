<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PPDB - SMK PGRI 2 Ponorogo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root {
    --primary: #059669; --primary-dark: #047857; --gold: #f59e0b;
    --bg: #fdfbf7; --text: #1e293b; --card: #ffffff;
  }
  [data-theme="dark"] { --bg: #0f172a; --text: #f8fafc; --card: #1e293b; }
  body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); transition: .3s; overflow-x: hidden; }
  
  .navbar { background: rgba(253, 251, 247, .9) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,.05); }
  [data-theme="dark"] .navbar { background: rgba(15, 23, 42, .9) !important; border-bottom: 1px solid rgba(255,255,255,.05); }
  .navbar-brand { color: var(--primary) !important; font-weight: 800; }
  .theme-toggle { cursor: pointer; font-size: 1.2rem; color: var(--text); transition: .3s; }
  
  .hero { background: linear-gradient(135deg, #064e3b 0%, #059669 100%); color: #fff; padding: 8rem 0 7rem; position: relative; overflow: hidden; }
  .hero::before { content:''; position:absolute; width:600px; height:600px; border-radius:50%; background: radial-gradient(circle, rgba(245,158,11,0.15) 0%, transparent 70%); top:-100px; right:-100px; }
  .hero::after { content:''; position:absolute; width:400px; height:400px; border-radius:50%; background: radial-gradient(circle, rgba(16,185,129,0.2) 0%, transparent 70%); bottom:-100px; left:-100px; }
  .hero h1 { font-weight: 800; font-size: clamp(2.5rem, 5vw, 4rem); line-height: 1.1; letter-spacing: -1px; }
  
  .btn-gold { background: linear-gradient(to right, #f59e0b, #fbbf24); color: #78350f; font-weight: 800; padding: 1rem 2.5rem; border-radius: 50px; border: none; box-shadow: 0 10px 25px rgba(245,158,11,.4); transition: .3s; }
  .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(245,158,11,.6); color: #78350f; }
  
  .floating-stats { margin-top: -50px; position: relative; z-index: 10; }
  .stat-card { background: var(--card); border-radius: 20px; padding: 1.8rem 1rem; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,.06); border: 1px solid rgba(0,0,0,.03); transition: .3s; }
  .stat-card:hover { transform: translateY(-5px); border-color: var(--gold); }
  .stat-card h3 { color: var(--primary); font-weight: 800; font-size: 2.2rem; margin: 0; }
  
  .jurusan-card { background: var(--card); border: none; border-radius: 24px; padding: 2.5rem; transition: .4s; box-shadow: 0 4px 20px rgba(0,0,0,.03); height: 100%; position: relative; overflow: hidden; }
  .jurusan-card::before { content:''; position:absolute; top:0; left:0; width:100%; height:4px; background: var(--gold); opacity: 0; transition: .3s; }
  .jurusan-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(5,150,105,.1); }
  .jurusan-card:hover::before { opacity: 1; }
  .jurusan-icon { width:80px; height:80px; border-radius:20px; display:flex; align-items:center; justify-content:center; font-size:2rem; color:#fff; margin-bottom:1.5rem; box-shadow: 0 10px 20px rgba(0,0,0,.1); }
  .bg-rpl { background: linear-gradient(135deg,#059669,#10b981); }
  .bg-tkj { background: linear-gradient(135deg,#d97706,#f59e0b); }
  
  .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
  .reveal.active { opacity: 1; transform: translateY(0); }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <div class="bg-success text-white rounded p-1"><i class="bi bi-mortarboard-fill fs-5"></i></div> 
      SMK PGRI 2 Ponorogo
    </a>
    <div class="ms-auto">
      <i class="bi bi-moon-stars-fill theme-toggle" id="themeToggle" title="Ubah Tema"></i>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container position-relative" style="z-index:2">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <span class="badge bg-white text-success mb-4 px-3 py-2 fw-bold shadow-sm rounded-pill">
          <i class="bi bi-star-fill text-warning me-1"></i> Penerimaan 2027/2028
        </span>
        <h1 class="mb-4">Masa Depan Gemilang Dimulai Dari Sini.</h1>
        <p class="lead mb-5 opacity-75" style="max-width: 500px;">
          Bergabunglah dengan SMK PGRI 2 Ponorogo. Daftar online sekarang, tanpa antre, dan raih impianmu.
        </p>
        <a href="form.php" class="btn btn-gold btn-lg">
          DAFTAR SEKARANG <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<section class="container floating-stats">
  <div class="row g-4">
    <div class="col-4"><div class="stat-card"><h3>2</h3><p class="text-muted mb-0 small fw-semibold">Jurusan Unggulan</p></div></div>
    <div class="col-4"><div class="stat-card"><h3>100%</h3><p class="text-muted mb-0 small fw-semibold">Online Gratis</p></div></div>
    <div class="col-4"><div class="stat-card"><h3>24/7</h3><p class="text-muted mb-0 small fw-semibold">Akses Kapan Saja</p></div></div>
  </div>
</section>

<section class="container py-5 mt-5">
  <div class="text-center mb-5 reveal">
    <h2 class="fw-bold fs-1" style="color:var(--primary-dark)">Pilihan Jurusan</h2>
    <p class="text-muted fs-6">Pilih yang paling sesuai dengan passion-mu</p>
  </div>
  <div class="row g-4">
    <div class="col-md-6 reveal">
      <div class="jurusan-card">
        <div class="jurusan-icon bg-rpl"><i class="bi bi-code-slash"></i></div>
        <h3 class="fw-bold">Rekayasa Perangkat Lunak</h3>
        <p class="text-muted mb-0">Belajar pemrograman web, mobile, database, dan pengembangan aplikasi modern.</p>
      </div>
    </div>
    <div class="col-md-6 reveal">
      <div class="jurusan-card">
        <div class="jurusan-icon bg-tkj"><i class="bi bi-router"></i></div>
        <h3 class="fw-bold">Teknik Komputer & Jaringan</h3>
        <p class="text-muted mb-0">Belajar instalasi jaringan, administrasi server, dan keamanan siber.</p>
      </div>
    </div>
  </div>
</section>

<footer class="py-5 text-center mt-5" style="border-top: 1px solid rgba(0,0,0,.05);">
  <p class="text-muted mb-0">&copy; 2026 SMK PGRI 2 Ponorogo. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toggle = document.getElementById('themeToggle');
  const html = document.documentElement;
  const storedTheme = localStorage.getItem('theme') || 'light';
  html.setAttribute('data-theme', storedTheme);
  toggle.className = storedTheme === 'dark' ? 'bi bi-sun-fill theme-toggle' : 'bi bi-moon-stars-fill theme-toggle';

  toggle.addEventListener('click', () => {
    const newTheme = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    toggle.className = newTheme === 'dark' ? 'bi bi-sun-fill theme-toggle' : 'bi bi-moon-stars-fill theme-toggle';
  });

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => { if(entry.isIntersecting) entry.target.classList.add('active'); });
  });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>