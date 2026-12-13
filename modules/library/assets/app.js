const modal = document.getElementById('assetModal');
const form = document.getElementById('assetForm');
const fileInput = document.getElementById('mediaFile');
const dropTitle = document.getElementById('dropTitle');
const dropHint = document.getElementById('dropHint');

function openModal(mode) {
  form.reset();
  document.getElementById('assetId').value = '';
  document.getElementById('modalTitle').textContent = 'Upload aset baru';
  document.getElementById('saveButton').innerHTML = 'Simpan aset <span>↗</span>';
  document.getElementById('fileRequired').textContent = '*';
  dropTitle.textContent = 'Pilih file atau tarik ke sini';
  dropHint.textContent = 'Gambar, video, audio, atau dokumen · Maks. 100 MB';
  modal.classList.add('open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.classList.add('modal-open');
}
function closeModal() {
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('modal-open');
}
function editItem(id, item) {
  openModal('edit');
  document.getElementById('assetId').value = id;
  document.getElementById('assetTitle').value = item.title || '';
  document.getElementById('assetDescription').value = item.description || '';
  document.getElementById('modalTitle').textContent = 'Edit detail aset';
  document.getElementById('saveButton').innerHTML = 'Simpan perubahan <span>↗</span>';
  document.getElementById('fileRequired').textContent = 'OPSIONAL';
  dropTitle.textContent = 'Pilih file baru untuk mengganti file lama';
  dropHint.textContent = 'Kosongkan jika tidak ingin mengganti file.';
}
function toggleMenu(button) {
  const menu = button.nextElementSibling;
  document.querySelectorAll('.card-menu.show').forEach(el => { if (el !== menu) el.classList.remove('show'); });
  menu.classList.toggle('show');
}
function confirmDelete(id, title) {
  if (window.confirm(`Hapus aset "${title}"? File lokal yang terkait juga akan dihapus.`)) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteForm').submit();
  }
}
fileInput.addEventListener('change', () => {
  const file = fileInput.files[0];
  if (file) {
    dropTitle.textContent = file.name;
    dropHint.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB · Siap diunggah`;
  }
});
const dropzone = document.getElementById('dropzone');
['dragenter','dragover'].forEach(event => dropzone.addEventListener(event, e => { e.preventDefault(); dropzone.classList.add('dragging'); }));
['dragleave','drop'].forEach(event => dropzone.addEventListener(event, e => { e.preventDefault(); dropzone.classList.remove('dragging'); }));
dropzone.addEventListener('drop', e => {
  if (e.dataTransfer.files.length) {
    fileInput.files = e.dataTransfer.files;
    fileInput.dispatchEvent(new Event('change'));
  }
});
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeModal();
  if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
    e.preventDefault();
    document.querySelector('.search-box input').focus();
  }
});
document.addEventListener('click', e => {
  if (!e.target.closest('.asset-preview')) document.querySelectorAll('.card-menu.show').forEach(el => el.classList.remove('show'));
});
