const f = document.getElementById('f'), ok = document.getElementById('ok');
const wajib = v => v.trim() !== '';
// [fungsi uji, pesan galat]
const ATURAN = {
  nama: [v => /^[A-Za-z' .]{3,}$/.test(v.trim()), 'Isi minimal 3 huruf, tanpa angka.'],
  alamat: [wajib, 'Alamat wajib diisi.'],
  email: [v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v), 'Format email: nama@domain.com'],
  sandi: [v => /^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(v), 'Minimal 8 karakter, berisi huruf dan angka.'],
  matkul: [wajib, 'Pilih satu mata kuliah.'],
  kampus: [wajib, 'Perguruan tinggi wajib diisi.'],
  setuju: [(v, el) => el.checked, 'Centang pernyataan ini.'],
};
function cek(nama) {
  const el = f.elements[nama], [uji, pesan] = ATURAN[nama];
  const lolos = uji(el.value, el);
  el.closest('label').nextElementSibling.textContent = lolos ? '' : pesan;
  el.setAttribute('aria-invalid', !lolos);
  return lolos;
}
f.addEventListener('focusout', e => ATURAN[e.target.name] && cek(e.target.name));
f.onsubmit = e => {
  e.preventDefault();
  const salah = Object.keys(ATURAN).filter(n => !cek(n));
  if (salah.length) { ok.textContent = ''; return f.elements[salah[0]].focus(); }
  ok.textContent = `Terima kasih, ${f.elements.nama.value}. Data valid.`;
};
f.onreset = () => { ok.textContent = ''; f.querySelectorAll('.galat').forEach(s => s.textContent = ''); };
