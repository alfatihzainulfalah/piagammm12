<!-- Modal untuk menambah/edit card -->
<div id="card-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="card-modal-title">Tambah Card Baru</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="card-form">
                <div class="form-group">
                    <label for="card-title">Judul Card</label>
                    <input type="text" id="card-title" placeholder="Masukkan judul card" required>
                </div>
                <div class="form-group">
                    <label for="card-description">Deskripsi</label>
                    <textarea id="card-description" placeholder="Masukkan deskripsi card (opsional)" rows="4"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-secondary" id="cancel-card">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>