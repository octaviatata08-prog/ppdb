document.addEventListener("DOMContentLoaded", function () {
  const form     = document.getElementById("formDaftar");
  const nama     = document.getElementById("nama_lengkap");
  const nisn     = document.getElementById("nisn");
  const noHp     = document.getElementById("no_hp");
  const jurusan  = document.getElementById("jurusan");
  const modal    = new bootstrap.Modal(document.getElementById("modalKonfirmasi"));
  const inputs   = form.querySelectorAll("input[required], select[required], textarea[required]");

  // Validasi Nama
  nama.addEventListener("input", function () {
    const fb = document.getElementById("feedbackNama");
    if (this.value.trim().length < 3) {
      this.classList.add("is-invalid"); this.classList.remove("is-valid");
      fb.textContent = "Nama minimal 3 karakter";
    } else {
      this.classList.remove("is-invalid"); this.classList.add("is-valid");
    }
  });

  // Validasi NISN
  nisn.addEventListener("keyup", function () {
    this.value = this.value.replace(/\D/g, "");
    const fb = document.getElementById("feedbackNisn");
    if (this.value.length !== 10) {
      this.classList.add("is-invalid"); this.classList.remove("is-valid");
      fb.textContent = `NISN harus 10 digit (${this.value.length}/10)`;
    } else {
      this.classList.remove("is-invalid"); this.classList.add("is-valid");
    }
  });

  // Validasi HP
  noHp.addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, "");
    const fb = document.getElementById("feedbackHp");
    if (this.value.length < 9) {
      this.classList.add("is-invalid"); this.classList.remove("is-valid");
      fb.textContent = "Nomor HP minimal 9 digit";
    } else {
      this.classList.remove("is-invalid"); this.classList.add("is-valid");
    }
  });

  // Jurusan berubah
  jurusan.addEventListener("change", function () {
    const fb = document.getElementById("feedbackJurusan");
    if (this.value === "") {
      this.classList.add("is-invalid");
      fb.textContent = "Pilih jurusan dulu ya!";
    } else {
      this.classList.remove("is-invalid"); this.classList.add("is-valid");
    }
  });

  // Submit (Tampilkan Modal)
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.classList.add("was-validated");
      alert("⚠️ Masih ada data yang belum lengkap!");
      return;
    }
    
    const fd = new FormData(form);
    const labels = {
      nama_lengkap:"Nama Lengkap", nisn:"NISN", tempat_lahir:"Tempat Lahir",
      tanggal_lahir:"Tanggal Lahir", jenis_kelamin:"Jenis Kelamin", alamat:"Alamat",
      asal_sekolah:"Asal Sekolah", no_hp:"No HP", jurusan:"Jurusan"
    };
    let html = "";
    fd.forEach((val, key) => {
      html += `<li class="list-group-item d-flex justify-content-between align-items-start px-0 bg-transparent">
        <span class="text-muted small">${labels[key] || key}</span>
        <strong class="text-end ms-3">${val}</strong>
      </li>`;
    });
    document.getElementById("ringkasanData").innerHTML = html;
    modal.show();
  });

  // Tombol Setuju (Loading Efek)
  document.getElementById("btnSetuju").addEventListener("click", function () {
    modal.hide();
    document.getElementById("btnSubmit").disabled = true;
    document.getElementById("loadingSpinner").classList.remove("d-none");
    document.getElementById("btnText").textContent = "Memproses...";
    setTimeout(() => { form.submit(); }, 800); 
  });
});