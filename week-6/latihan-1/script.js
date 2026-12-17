const NAMA = ['Adinda Putri','Aditya Pratama','Agus Setiawan','Anisa Rahma','Bagas Wicaksono','Bunga Lestari','Cahyo Nugroho','Citra Ayu','Dewi Anggraini','Dimas Saputra','Eka Wulandari','Fajar Ramadhan','Galih Prakoso','Hana Safitri','Indra Kurniawan','Kevin Wijaya','Laras Sekar','Muhammad Rizky','Nadia Kusuma','Rafi Alamsyah','Salsabila Zahra','Yoga Firmansyah'];
const MATKUL = {
  'Pemrograman Web': ['Dosen Web A', 'Dosen Web B'],
  'Basis Data': ['Dosen Basis Data A', 'Dosen Basis Data B'],
  'Struktur Data': ['Dosen Struktur Data A'],
  'Jaringan Komputer': ['Dosen Jaringan A', 'Dosen Jaringan B'],
};
const $ = id => document.getElementById(id);
const nama = $('nama'), saran = $('saran');
let aktif = -1;

function isi(sel, daftar) {
  sel.replaceChildren(new Option('Pilih', ''), ...daftar.map(v => new Option(v)));
}
isi($('matkul'), Object.keys(MATKUL));
isi($('dosen'), []);
$('matkul').onchange = e => isi($('dosen'), MATKUL[e.target.value] || []);

function tutup() { saran.hidden = true; aktif = -1; nama.setAttribute('aria-expanded', false); }
function pilih(v) { nama.value = v; tutup(); }

nama.oninput = () => {
  const q = nama.value.trim().toLowerCase();
  // cocokkan awal setiap kata (nama depan maupun belakang)
  const cocok = q ? NAMA.filter(n => (' ' + n.toLowerCase()).includes(' ' + q)).slice(0, 6) : [];
  if (!cocok.length) return tutup();
  saran.replaceChildren(...cocok.map(n => {
    const li = document.createElement('li');
    li.setAttribute('role', 'option');
    li.textContent = n;
    li.onmousedown = () => pilih(n);
    return li;
  }));
  aktif = -1; saran.hidden = false; nama.setAttribute('aria-expanded', true);
};
nama.onkeydown = e => {
  if (saran.hidden) return;
  const n = saran.children.length;
  if (e.key === 'ArrowDown') aktif = (aktif + 1) % n;
  else if (e.key === 'ArrowUp') aktif = (aktif <= 0 ? n : aktif) - 1;
  else if (e.key === 'Enter' && aktif >= 0) pilih(saran.children[aktif].textContent);
  else if (e.key === 'Escape') tutup();
  else return;
  e.preventDefault();
  [...saran.children].forEach((li, i) => li.setAttribute('aria-selected', i === aktif));
};
nama.onblur = tutup;
$('f').onsubmit = e => {
  e.preventDefault();
  $('hasil').hidden = false;
  $('hasil').textContent = `Registrasi berhasil\nNama: ${nama.value}\nNIM: ${$('nim').value}\nMata kuliah: ${$('matkul').value}\nDosen: ${$('dosen').value}`;
};
