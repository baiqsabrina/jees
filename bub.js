const jin = document.getElementById("jin");

jin.addEventListener("submit", function (e) {
  const nama = jin.namaInput.value.trim();
  const nim = jin.NIM.value.trim();

  // VALIDASI
  if (nama === "" || nim === "") {
    e.preventDefault();
    alert("Semua form wajib diisi!");
    return;
  }

  if (/[0-9]/.test(nama)) {
    e.preventDefault();
    alert("Nama tidak boleh mengandung angka!");
    return;
  }

  if (nim.length < 10) {
    e.preventDefault();
    alert("NIM terlalu pendek!");
    return;
  }
});