// Konfirmasi sebelum hapus
document.querySelectorAll('form.form-hapus').forEach(f => {
  f.addEventListener('submit', e => {
    if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
  });
});

// Pencarian live
const cari = document.getElementById('cari');
if (cari) {
  cari.addEventListener('keyup', () => {
    const kata = cari.value.toLowerCase();
    document.querySelectorAll('.item-cari').forEach(el => {
      el.style.display = el.textContent.toLowerCase().includes(kata) ? '' : 'none';
    });
  });
}
