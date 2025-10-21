<!-- Modal untuk menambah/edit board -->
<div id="board-modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modal-title">Tambah Board Baru</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="board-form">
                <div class="form-group">
                    <label for="board-name">Nama Board</label>
                    <input type="text" id="board-name" placeholder="Masukkan nama board" required>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-secondary" id="cancel-board">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>