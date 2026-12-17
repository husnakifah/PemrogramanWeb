const DATA = {
  'Teknologi Elektro dan Informatika Cerdas': {
    'Teknik Informatika': ['Pemrograman Web', 'Struktur Data', 'Basis Data'],
    'Sistem Informasi': ['Analisis Sistem', 'Manajemen Proyek TI'],
    'Teknik Elektro': ['Rangkaian Listrik', 'Elektronika'],
  },
  'Sains dan Analitika Data': {
    'Matematika': ['Kalkulus', 'Aljabar Linear'],
    'Statistika': ['Probabilitas', 'Analisis Regresi'],
  },
};
const [a, b, c, hasil, form, baru] = ['a', 'b', 'c', 'hasil', 'tambah', 'baru'].map(id => document.getElementById(id));
const isi = (sel, arr) => sel.replaceChildren(...arr.map(v => new Option(v)));

function gantiFakultas() { isi(b, Object.keys(DATA[a.value])); gantiDepartemen(); }
function gantiDepartemen() { isi(c, DATA[a.value][b.value]); ringkas(); }
function ringkas() { hasil.textContent = `Pilihan: ${a.value} / ${b.value} / ${c.value}`; }

a.onchange = gantiFakultas;
b.onchange = gantiDepartemen;
c.onchange = ringkas;
form.onsubmit = e => {
  e.preventDefault();
  const v = baru.value.trim(), daftar = DATA[a.value][b.value];
  if (!v) return;
  if (!daftar.includes(v)) daftar.push(v);
  isi(c, daftar); c.value = v; ringkas(); form.reset();
};
isi(a, Object.keys(DATA));
gantiFakultas();
