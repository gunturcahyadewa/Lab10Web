const url = document.getElementById('api-demo').dataset.url;
const daftar = document.getElementById('daftar-api');
const form = document.getElementById('form-api');
const pesan = document.getElementById('pesan-api');

async function request(options) {
  const response = await fetch(url, options);
  const result = await response.json();
  if (!response.ok) throw new Error(result.message || `HTTP ${response.status}`);
  return result;
}

async function loadBarang() {
  daftar.textContent = 'Memuat data...';
  try {
    const { data } = await request();
    daftar.replaceChildren();
    data.forEach((b) => {
      const p = document.createElement('p');
      p.textContent = `${b.nama} (${b.kategori}), stok ${b.stok}`;
      daftar.appendChild(p);
    });
    if (data.length === 0) daftar.textContent = 'Belum ada barang.';
  } catch (error) {
    daftar.textContent = 'Gagal memuat data: ' + error.message;
  }
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  pesan.textContent = 'Mengirim data...';
  try {
    const result = await request({
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(Object.fromEntries(new FormData(form)))
    });
    pesan.textContent = result.message;
    form.reset();
    await loadBarang();
  } catch (error) {
    pesan.textContent = 'Gagal: ' + error.message;
  }
});

loadBarang();