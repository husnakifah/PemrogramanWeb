const WILAYAH = {};
const [prov, kab, kec, hasil, status] = ['prov', 'kab', 'kec', 'hasil', 'status'].map(id => document.getElementById(id));

function isi(sel, pasangan, label) {
  sel.replaceChildren(new Option('Pilih ' + label, ''), ...pasangan.map(([v, t]) => new Option(t, v)));
  sel.disabled = !pasangan.length;
}
const kunci = o => Object.keys(o).sort().map(k => [k, k]);

// data tiap provinsi dimuat hanya saat dipilih (tetap jalan tanpa server)
function muat(i) {
  return new Promise((ok, gagal) => {
    if (WILAYAH[i]) return ok();
    const s = document.createElement('script');
    s.src = `data/p${i}.js`; s.onload = ok; s.onerror = gagal;
    document.body.append(s);
  });
}

isi(prov, PROVINSI.map((n, i) => [i, n]), 'provinsi');
prov.onchange = async () => {
  const i = prov.value;
  isi(kab, [], 'kabupaten/kota'); isi(kec, [], 'kecamatan'); hasil.replaceChildren();
  if (!i) return;
  status.textContent = 'Memuat data...';
  try {
    await muat(i);
    if (prov.value !== i) return;
    isi(kab, kunci(WILAYAH[i]), 'kabupaten/kota');
    status.textContent = '';
  } catch { status.textContent = 'Data gagal dimuat. Pastikan folder data lengkap.'; }
};
kab.onchange = () => {
  hasil.replaceChildren();
  isi(kec, kab.value ? kunci(WILAYAH[prov.value][kab.value]) : [], 'kecamatan');
};
kec.onchange = () => {
  hasil.replaceChildren();
  if (!kec.value) return;
  for (const [desa, kode, lat, lng, zona] of WILAYAH[prov.value][kab.value][kec.value]) {
    const el = document.createElement('article');
    el.className = 'kartu';
    const h = document.createElement('h2');
    h.textContent = `${kode} · ${desa}`;
    const p = document.createElement('p');
    p.textContent = `Kec. ${kec.value}, ${kab.value}, ${PROVINSI[prov.value]}. Zona waktu ${zona}. `;
    const a = document.createElement('a');
    a.href = `https://www.google.com/maps?q=${lat},${lng}`;
    a.target = '_blank'; a.textContent = 'Lihat peta';
    p.append(a); el.append(h, p); hasil.append(el);
  }
};
