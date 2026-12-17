const $ = s => document.querySelector(s);
const KUNCI = 'mhsDashboard';
let data = [], nrpDiubah = null;
try { data = JSON.parse(localStorage.getItem(KUNCI)) || []; } catch {}
const form = $('#formulir');

function tampil() {
  const q = $('#cari').value.toLowerCase();
  $('#baris').replaceChildren(...data.filter(m => (m.nama + m.nrp).toLowerCase().includes(q)).map(m => {
    const tr = document.createElement('tr');
    [m.nrp, m.nama, m.prodi, (+m.ipk).toFixed(2)].forEach(v => tr.insertCell().textContent = v);
    const s = document.createElement('span');
    s.className = 'lencana ' + m.status; s.textContent = m.status;
    tr.insertCell().append(s);
    const aksi = tr.insertCell();
    [['Ubah', 'sekunder', () => ubah(m)], ['Hapus', 'hapus', () => hapus(m)]].forEach(([t, c, f]) => {
      const b = document.createElement('button');
      b.textContent = t; b.className = c; b.onclick = f; aksi.append(b);
    });
    return tr;
  }));
  $('#total').textContent = data.length;
  $('#aktif').textContent = data.filter(m => m.status === 'Aktif').length;
  $('#rata').textContent = (data.reduce((t, m) => t + +m.ipk, 0) / (data.length || 1)).toFixed(2);
}
function simpan() { try { localStorage.setItem(KUNCI, JSON.stringify(data)); } catch {} tampil(); }
function ubah(m) {
  nrpDiubah = m.nrp;
  Object.entries(m).forEach(([k, v]) => form.elements[k].value = v);
  form.scrollIntoView();
}
function hapus(m) {
  if (confirm(`Hapus data ${m.nama}?`)) { data = data.filter(x => x !== m); simpan(); }
}
form.onsubmit = e => {
  e.preventDefault();
  const m = Object.fromEntries(new FormData(form));
  if (data.some(x => x.nrp === m.nrp && x.nrp !== nrpDiubah)) return $('#pesan').textContent = 'NRP sudah terdaftar.';
  const i = data.findIndex(x => x.nrp === nrpDiubah);
  i < 0 ? data.push(m) : data[i] = m;
  nrpDiubah = null; $('#pesan').textContent = ''; form.reset(); simpan();
};
$('#cari').oninput = tampil;
tampil();
