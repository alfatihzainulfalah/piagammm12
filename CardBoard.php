<!-- Add/Update card -->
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

<!-- Template untuk card -->
<template id="card-template">
    <div class="card">
        <!-- Card Label -->
        <div class="card-label"></div>
        
        <div class="card-content">
            <div class="card-title"></div>
            
            <!-- Progress Bar -->
            <div class="card-progress">
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <span class="progress-text">0%</span>
            </div>
            
            <div class="card-description"></div>
        </div>
        
        <!-- Card Footer -->
        <div class="card-footer">
            <div class="card-meta">
                <!-- Icons -->
                <div class="card-icons">
                    <span class="card-icon" title="Komentar">💬</span>
                    <span class="card-icon" title="Lampiran">📎</span>
                    <span class="card-icon" title="Checklist">✅</span>
                </div>
                
                <!-- Deadline -->
                <div class="card-deadline">
                    <span class="deadline-date">15 Jan</span>
                </div>
            </div>
            
            <!-- Team Members -->
            <div class="card-members">
                <div class="member-avatar" title="John Doe">
                    <span>JD</span>
                </div>
                <div class="member-avatar" title="Jane Smith">
                    <span>JS</span>
                </div>
            </div>
        </div>
        
        <div class="card-actions">
            <button class="edit-card-btn" title="Edit Card">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.3333 1.99999C11.5083 1.82498 11.7163 1.68704 11.945 1.59427C12.1736 1.5015 12.4186 1.45581 12.6667 1.45581C12.9147 1.45581 13.1597 1.5015 13.3884 1.59427C13.617 1.68704 13.825 1.82498 14 1.99999C14.175 2.175 14.3129 2.38303 14.4057 2.61167C14.4985 2.84031 14.5442 3.0853 14.5442 3.33332C14.5442 3.58135 14.4985 3.82634 14.4057 4.05498C14.3129 4.28362 14.175 4.49165 14 4.66666L4.99999 13.6667L1.33333 14.6667L2.33333 11L11.3333 1.99999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <button class="delete-card" title="Hapus Card">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 4H14M5.5 4V3C5.5 2.44772 5.94772 2 6.5 2H9.5C10.0523 2 10.5 2.44772 10.5 3V4M12.5 4V13C12.5 13.5523 12.0523 14 11.5 14H4.5C3.94772 14 3.5 13.5523 3.5 13V4H12.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
</template>

<style>
    /* Styles khusus untuk card */
    .card {
        background-color: white;
        border-radius: 8px;
        padding: 0;
        cursor: grab;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        position: relative;
        user-select: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }

    .card:active {
        cursor: grabbing;
        transform: rotate(1deg) scale(1.02);
    }

    /* Card Label */
    .card-label {
        height: 4px;
        background: linear-gradient(90deg, #1a2a57, #3c70d8);
        width: 100%;
        border-radius: 8px 8px 0 0;
    }

    .card-content {
        padding: 12px 14px 8px;
    }

    .card-title {
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 0.95rem;
        color: #1a2a57;
        line-height: 1.3;
    }

    /* Progress Bar */
    .card-progress {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .progress-bar {
        flex: 1;
        height: 4px;
        background-color: #e5e7eb;
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #1a2a57, #3c70d8);
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 2px;
    }

    .progress-text {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6b7280;
        min-width: 30px;
    }

    .card-description {
        font-size: 0.85rem;
        color: #6b7280;
        white-space: pre-wrap;
        line-height: 1.4;
        margin-bottom: 12px;
    }

    /* Card Footer */
    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 14px 12px;
        border-top: 1px solid #f3f4f6;
        background-color: #fafafa;
    }

    .card-meta {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-icons {
        display: flex;
        gap: 4px;
    }

    .card-icon {
        font-size: 0.8rem;
        opacity: 0.7;
        transition: opacity 0.2s ease;
    }

    .card-icon:hover {
        opacity: 1;
    }

    .card-deadline {
        background-color: #dbeafe;
        color: #1e40af;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .deadline-date {
        font-size: 0.7rem;
    }

    /* Team Members */
    .card-members {
        display: flex;
        gap: -4px;
    }

    .member-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1a2a57, #3c70d8);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
        border: 2px solid white;
        margin-left: -4px;
        transition: transform 0.2s ease;
    }

    .member-avatar:hover {
        transform: scale(1.1);
        z-index: 1;
    }

    .member-avatar:first-child {
        margin-left: 0;
    }

    .card-actions {
        display: flex;
        gap: 4px;
        position: absolute;
        top: 8px;
        right: 8px;
        opacity: 0;
        transition: all 0.2s ease;
    }

    .card:hover .card-actions {
        opacity: 1;
    }

    .card-actions button {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 4px;
        color: #1a2a57;
        cursor: pointer;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        transition: all 0.2s ease;
        backdrop-filter: blur(10px);
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .card-actions button:hover {
        background: rgba(255, 255, 255, 1);
        transform: scale(1.05);
    }

    .delete-card {
        color: #ef4444 !important;
    }

    .delete-card:hover {
        background: rgba(239, 68, 68, 0.1) !important;
    }

    /* Animation for card movement */
    .card-move {
        transition: transform 0.3s ease;
    }

    /* SortableJS styles */
    .card-ghost {
        opacity: 0.3;
        transform: rotate(2deg);
    }

    .card-drag {
        transform: rotate(3deg) scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    /* Empty state for cards */
    .card-description:empty {
        display: none;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-content {
            padding: 10px 12px 6px;
        }
        
        .card-footer {
            padding: 6px 12px 10px;
        }
        
        .card-title {
            font-size: 0.9rem;
        }
        
        .card-description {
            font-size: 0.8rem;
        }
    }
</style>

<script>
    // Card-related elements
    const cardModal = document.getElementById('card-modal');
    const cardForm = document.getElementById('card-form');
    const cardTemplate = document.getElementById('card-template');
    const cancelCardBtn = document.getElementById('cancel-card');

    let currentCardId = null;
    let isEditingCard = false;

    // Initialize card functionality
    document.addEventListener('DOMContentLoaded', function() {
        setupCardEventListeners();
    });

    // Setup event listeners for card modals
    function setupCardEventListeners() {
        document.querySelector('#card-modal .close').addEventListener('click', closeCardModal);
        cancelCardBtn.addEventListener('click', closeCardModal);
        cardForm.addEventListener('submit', handleCardSubmit);
        
        // Close modal when clicking outside
        window.addEventListener('click', (event) => {
            if (event.target === cardModal) {
                closeCardModal();
            }
        });
    }

    // Create card element
    function createCardElement(card) {
        const cardEl = cardTemplate.content.cloneNode(true).querySelector('.card');
        cardEl.dataset.id = card.id;
        cardEl.querySelector('.card-title').textContent = card.title;
        
        const descriptionEl = cardEl.querySelector('.card-description');
        if (card.description && card.description.trim()) {
            descriptionEl.textContent = card.description;
        } else {
            descriptionEl.style.display = 'none';
        }

        // Edit card event
        cardEl.querySelector('.edit-card-btn').addEventListener('click', () => {
            openCardModal(card.board_id, card.id, card.title, card.description);
        });

        // Delete card event
        cardEl.querySelector('.delete-card').addEventListener('click', (e) => {
            e.stopPropagation();
            deleteCard(card.id);
        });

        // Inline edit on double click
        cardEl.addEventListener('dblclick', () => {
            openCardModal(card.board_id, card.id, card.title, card.description);
        });

        return cardEl;
    }

    // Open card modal for adding or editing
    function openCardModal(boardId, cardId = null, cardTitle = '', cardDescription = '') {
        isEditingCard = !!cardId;
        currentBoardId = boardId;
        currentCardId = cardId;
        
        const modalTitle = document.getElementById('card-modal-title');
        const cardTitleInput = document.getElementById('card-title');
        const cardDescriptionInput = document.getElementById('card-description');
        
        if (isEditingCard) {
            modalTitle.textContent = 'Edit Card';
            cardTitleInput.value = cardTitle;
            cardDescriptionInput.value = cardDescription || '';
        } else {
            modalTitle.textContent = 'Tambah Card Baru';
            cardTitleInput.value = '';
            cardDescriptionInput.value = '';
        }
        
        cardModal.style.display = 'block';
        cardTitleInput.focus();
    }

    // Close card modal
    function closeCardModal() {
        cardModal.style.display = 'none';
        isEditingCard = false;
        currentCardId = null;
        cardForm.reset();
    }

    // Handle card form submission
    async function handleCardSubmit(e) {
        e.preventDefault();
        
        const cardTitle = document.getElementById('card-title').value.trim();
        const cardDescription = document.getElementById('card-description').value.trim();
        
        if (!cardTitle) return;
        
        try {
            if (isEditingCard) {
                await updateCard(currentCardId, cardTitle, cardDescription);
            } else {
                await createCard(currentBoardId, cardTitle, cardDescription);
            }
            closeCardModal();
            if (typeof fetchBoards === 'function') {
                await fetchBoards();
            }
        } catch (error) {
            showCardError('Gagal menyimpan card: ' + error.message);
        }
    }

    // Create new card
    async function createCard(boardId, title, description = '') {
        try {
            const res = await fetch('api/CardBoard/Create.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ board_id: boardId, title, description })
            });
            if (!res.ok) throw new Error('Gagal membuat card');
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Unknown error');
        } catch (error) {
            throw error;
        }
    }

    // Update card
    async function updateCard(cardId, title, description = '') {
        try {
            const res = await fetch('api/CardBoard/Update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: cardId, title, description })
            });
            if (!res.ok) throw new Error('Gagal mengupdate card');
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Unknown error');
        } catch (error) {
            throw error;
        }
    }

    // Update card 
    async function updateCardPosition(cardId, newBoardId, newPosition) {
        try {
            const res = await fetch('api/CardBoard/Update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: cardId, board_id: newBoardId, position: newPosition })
            });
            if (!res.ok) throw new Error('Gagal mengupdate posisi card');
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Unknown error');
        } catch (error) {
            showCardError('Gagal mengupdate posisi card: ' + error.message);
        }
    }

    // Delete card
    async function deleteCard(cardId) {
        if (!confirm('Yakin ingin menghapus card ini?')) {
            return;
        }
        
        try {
            const res = await fetch('api/CardBoard/Delete.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: cardId })
            });
            if (!res.ok) throw new Error('Gagal menghapus card');
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Unknown error');
            if (typeof fetchBoards === 'function') {
                await fetchBoards();
            }
        } catch (error) {
            showCardError('Gagal menghapus card: ' + error.message);
        }
    }

    // Show error message for card operations
    function showCardError(message) {
        alert('Error: ' + message);
    }
</script>