<?php
// session_start();
// if (!isset($_SESSION['username']) || $_SESSION['level'] != 'Admin') {
//     header('Location: index.php');
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100" style="font-family: 'Inter', sans-serif;">
    <div class="min-h-screen">
        <?php include 'Template/Sidebar.php'; ?>

        <!-- Main Content -->
        <div id="main-content" class="flex-1 flex flex-col transition-all duration-300 ease-in-out" style="margin-left: 16rem;">
            <!-- Header -->
            <?php include 'Template/Header.php'; ?>

            <!-- Main Content -->
            <main class="flex-1" style="background: linear-gradient(135deg, #eaf3ff 0%, #f5f7fa 100%);">
                <?php include 'CardBoard.php'; ?>
                
                <div id="boards-container" class="flex gap-4 overflow-x-auto p-6">
                    <!-- Boards akan dimuat di sini -->
                </div>
            </main>
        </div>
    </div>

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

    <!-- Template untuk board -->
    <template id="board-template">
        <section class="board">
            <div class="board-header">
                <h2 class="board-name"></h2>
                <div class="board-menu-wrapper">
                    <button class="board-menu-btn" title="Menu">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="8" cy="3" r="1.5" fill="currentColor"/>
                            <circle cx="8" cy="8" r="1.5" fill="currentColor"/>
                            <circle cx="8" cy="13" r="1.5" fill="currentColor"/>
                        </svg>
                    </button>
                    <div class="board-dropdown-menu">
                        <button class="dropdown-item edit-board-btn">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.3333 1.99999C11.5083 1.82498 11.7163 1.68704 11.945 1.59427C12.1736 1.5015 12.4186 1.45581 12.6667 1.45581C12.9147 1.45581 13.1597 1.5015 13.3884 1.59427C13.617 1.68704 13.825 1.82498 14 1.99999C14.175 2.175 14.3129 2.38303 14.4057 2.61167C14.4985 2.84031 14.5442 3.0853 14.5442 3.33332C14.5442 3.58135 14.4985 3.82634 14.4057 4.05498C14.3129 4.28362 14.175 4.49165 14 4.66666L4.99999 13.6667L1.33333 14.6667L2.33333 11L11.3333 1.99999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Edit Board</span>
                        </button>
                        <button class="dropdown-item delete-board-btn">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 4H14M5.5 4V3C5.5 2.44772 5.94772 2 6.5 2H9.5C10.0523 2 10.5 2.44772 10.5 3V4M12.5 4V13C12.5 13.5523 12.0523 14 11.5 14H4.5C3.94772 14 3.5 13.5523 3.5 13V4H12.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Delete Board</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="cards-list"></div>
            <button class="add-card-btn">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 1V15M1 8H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span>Tambah Card</span>
            </button>
        </section>
    </template>

    <style>
        /* Main container background */
        body {
            background: linear-gradient(135deg, #eaf3ff 0%, #f5f7fa 100%);
        }

        #boards-container {
            display: flex;
            gap: 16px;
            padding: 24px;
            overflow-x: auto;
            flex-grow: 1;
            background: transparent;
            min-height: calc(100vh - 180px);
            align-items: flex-start;
        }

        /* Board - Trello Style */
        .board {
            background-color: #ebecf0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12);
            width: 280px;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 220px);
            transition: box-shadow 0.2s ease-in-out;
        }

        .board:hover {
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        /* Board Header */
        .board-header {
            padding: 10px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .board-header h2.board-name {
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0;
            flex: 1;
            color: #172b4d;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Board Menu */
        .board-menu-wrapper {
            position: relative;
        }

        .board-menu-btn {
            background: transparent;
            border: none;
            border-radius: 3px;
            color: #5e6c84;
            cursor: pointer;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease-in-out;
            padding: 0;
        }

        .board-menu-btn:hover {
            background: rgba(9, 30, 66, 0.08);
            color: #172b4d;
        }

        /* Dropdown Menu */
        .board-dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            min-width: 180px;
            margin-top: 4px;
            z-index: 100;
            overflow: hidden;
            animation: slideDown 0.2s ease-in-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .board-dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            width: 100%;
            padding: 10px 12px;
            border: none;
            background: transparent;
            color: #172b4d;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            transition: background 0.2s ease-in-out;
            text-align: left;
        }

        .dropdown-item:hover {
            background: rgba(9, 30, 66, 0.04);
        }

        .dropdown-item svg {
            color: #5e6c84;
        }

        .dropdown-item.delete-board-btn:hover {
            background: rgba(235, 87, 87, 0.08);
            color: #eb5757;
        }

        .dropdown-item.delete-board-btn:hover svg {
            color: #eb5757;
        }

        /* Cards list */
        .cards-list {
            padding: 0 8px 8px;
            overflow-y: auto;
            flex-grow: 1;
            min-height: 40px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* Add card button - Trello Style */
        .add-card-btn {
            background-color: transparent;
            color: #5e6c84;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            margin: 0 8px 8px;
            cursor: pointer;
            font-weight: 400;
            font-size: 0.875rem;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
            gap: 6px;
            text-align: left;
        }

        .add-card-btn:hover {
            background-color: rgba(9, 30, 66, 0.08);
            color: #172b4d;
        }

        .add-card-btn svg {
            width: 14px;
            height: 14px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background-color: white;
            margin: 10% auto;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background-color: #1a2a57;
            color: white;
            padding: 15px 20px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.3rem;
        }

        .close {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .close:hover {
            color: #7F7F7F;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a2a57;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            transition: border 0.2s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1a2a57;
            box-shadow: 0 0 0 2px rgba(26, 42, 87, 0.2);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-primary, .btn-secondary {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .btn-primary {
            background-color: #1a2a57;
            color: white;
        }

        .btn-primary:hover {
            background-color: #253a6f;
        }

        .btn-secondary {
            background-color: #e0e0e0;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #d0d0d0;
        }

        /* Scrollbar styling */
        .cards-list::-webkit-scrollbar {
            width: 8px;
        }

        .cards-list::-webkit-scrollbar-thumb {
            background-color: rgba(9, 30, 66, 0.13);
            border-radius: 4px;
        }

        .cards-list::-webkit-scrollbar-thumb:hover {
            background-color: rgba(9, 30, 66, 0.25);
        }

        #boards-container::-webkit-scrollbar {
            height: 8px;
        }

        #boards-container::-webkit-scrollbar-thumb {
            background-color: rgba(26, 42, 87, 0.2);
            border-radius: 4px;
        }

        #boards-container::-webkit-scrollbar-thumb:hover {
            background-color: rgba(26, 42, 87, 0.35);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #5e6c84;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            font-weight: 600;
            color: #172b4d;
        }

        /* Loading state */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
            color: #1a2a57;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #boards-container {
                padding: 12px;
                gap: 12px;
            }
            
            .board {
                min-width: 260px;
                width: 260px;
            }
            
            .modal-content {
                width: 95%;
                margin: 5% auto;
            }
        }

        @media (max-width: 1024px) {
            #main-content {
                margin-left: 0 !important;
            }
        }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        const boardsContainer = document.getElementById('boards-container');
        const boardTemplate = document.getElementById('board-template');

        // Modal elements
        const boardModal = document.getElementById('board-modal');
        const boardForm = document.getElementById('board-form');
        const addBoardBtn = document.getElementById('add-board-btn');
        const cancelBoardBtn = document.getElementById('cancel-board');

        let boardsData = [];
        let currentBoardId = null;
        let isEditingBoard = false;

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            fetchBoards();
            setupEventListeners();
        });

        // Setup event listeners for modals and buttons
        function setupEventListeners() {
            // Board modal events
            addBoardBtn.addEventListener('click', () => openBoardModal());
            
            document.querySelector('#board-modal .close').addEventListener('click', closeModals);
            
            cancelBoardBtn.addEventListener('click', closeModals);
            
            boardForm.addEventListener('submit', handleBoardSubmit);
            
            // Close modal when clicking outside
            window.addEventListener('click', (event) => {
                if (event.target === boardModal) {
                    closeModals();
                }
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.board-menu-wrapper')) {
                    document.querySelectorAll('.board-dropdown-menu').forEach(menu => {
                        menu.classList.remove('show');
                    });
                }
            });
        }

        // Fetch boards from backend
        async function fetchBoards() {
            try {
                showLoading();
                const res = await fetch('api/CardBoard/Get.php');
                if (!res.ok) throw new Error('Gagal mengambil data');
                const data = await res.json();
                boardsData = data;
                renderBoards();
            } catch (error) {
                console.error('Error', error);
                showError('Gagal memuat data: ' + error.message);
            }
        }

        // Render all boards and cards
        function renderBoards() {
            boardsContainer.innerHTML = '';
            
            if (boardsData.length === 0) {
                boardsContainer.innerHTML = `
                    <div class="empty-state">
                        <h3>Belum ada board</h3>
                        <p>Klik tombol "Tambah Board" untuk membuat board pertama Anda</p>
                    </div>
                `;
                return;
            }
            
            boardsData.forEach(board => {
                const boardEl = boardTemplate.content.cloneNode(true);
                const section = boardEl.querySelector('section.board');
                const boardNameEl = boardEl.querySelector('.board-name');
                const cardsList = boardEl.querySelector('.cards-list');
                const addCardBtn = boardEl.querySelector('.add-card-btn');
                const boardMenuBtn = boardEl.querySelector('.board-menu-btn');
                const dropdownMenu = boardEl.querySelector('.board-dropdown-menu');
                const editBoardBtn = boardEl.querySelector('.edit-board-btn');
                const deleteBoardBtn = boardEl.querySelector('.delete-board-btn');

                boardNameEl.textContent = board.name;
                section.dataset.boardId = board.id;

                // Board menu toggle
                boardMenuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    // Close other dropdowns
                    document.querySelectorAll('.board-dropdown-menu').forEach(menu => {
                        if (menu !== dropdownMenu) {
                            menu.classList.remove('show');
                        }
                    });
                    dropdownMenu.classList.toggle('show');
                });

                // Sort cards by position
                board.cards.sort((a, b) => a.position - b.position);

                // Render cards using CardBoard functionality
                if (board.cards.length === 0) {
                    cardsList.innerHTML = `
                        <div class="empty-state" style="padding: 12px;">
                            <p style="font-size: 0.8rem; margin: 0;">Tidak ada card</p>
                        </div>
                    `;
                } else {
                    board.cards.forEach(card => {
                        if (typeof createCardElement === 'function') {
                            const cardEl = createCardElement(card);
                            cardsList.appendChild(cardEl);
                        }
                    });
                }

                // Add card button event
                addCardBtn.addEventListener('click', () => {
                    if (typeof openCardModal === 'function') {
                        openCardModal(board.id);
                    }
                });

                // Edit board button event
                editBoardBtn.addEventListener('click', () => {
                    dropdownMenu.classList.remove('show');
                    openBoardModal(board.id, board.name);
                });

                // Delete board button event
                deleteBoardBtn.addEventListener('click', () => {
                    dropdownMenu.classList.remove('show');
                    deleteBoard(board.id);
                });

                boardsContainer.appendChild(section);

                // Initialize SortableJS for drag and drop
                if (typeof Sortable !== 'undefined') {
                    new Sortable(cardsList, {
                        group: 'shared-cards',
                        animation: 150,
                        ghostClass: 'card-ghost',
                        dragClass: 'card-drag',
                        onEnd: async (evt) => {
                            const cardId = parseInt(evt.item.dataset.id);
                            const fromBoardId = parseInt(evt.from.closest('.board').dataset.boardId);
                            const toBoardId = parseInt(evt.to.closest('.board').dataset.boardId);

                            updateBoardsDataAfterDrag(evt);
                            if (typeof updateCardPosition === 'function') {
                                await updateCardPosition(cardId, toBoardId, evt.newIndex);
                            }
                        }
                    });
                }
            });
        }

        // Open board modal for adding or editing
        function openBoardModal(boardId = null, boardName = '') {
            isEditingBoard = !!boardId;
            currentBoardId = boardId;
            
            const modalTitle = document.getElementById('modal-title');
            const boardNameInput = document.getElementById('board-name');
            
            if (isEditingBoard) {
                modalTitle.textContent = 'Edit Board';
                boardNameInput.value = boardName;
            } else {
                modalTitle.textContent = 'Tambah Board Baru';
                boardNameInput.value = '';
            }
            
            boardModal.style.display = 'block';
            boardNameInput.focus();
        }

        // Close all modals
        function closeModals() {
            boardModal.style.display = 'none';
            isEditingBoard = false;
            currentBoardId = null;
            boardForm.reset();
        }

        // Handle board form submission
        async function handleBoardSubmit(e) {
            e.preventDefault();
            
            const boardName = document.getElementById('board-name').value.trim();
            if (!boardName) return;
            
            try {
                if (isEditingBoard) {
                    await updateBoard(currentBoardId, boardName);
                } else {
                    await createBoard(boardName);
                }
                closeModals();
                await fetchBoards();
            } catch (error) {
                showError('Gagal menyimpan board: ' + error.message);
            }
        }

        // Create new board
        async function createBoard(name) {
            try {
                const res = await fetch('api/Board/CreateBoard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name })
                });
                if (!res.ok) throw new Error('Gagal membuat board');
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Unknown error');
            } catch (error) {
                throw error;
            }
        }

        // Update board
        async function updateBoard(boardId, name) {
            try {
                const res = await fetch('api/Board/UpdateBoard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: boardId, name })
                });
                if (!res.ok) throw new Error('Gagal mengupdate board');
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Unknown error');
            } catch (error) {
                throw error;
            }
        }

        // Delete board
        async function deleteBoard(boardId) {
            if (!confirm('Yakin ingin menghapus board ini? Semua card di dalamnya juga akan dihapus.')) {
                return;
            }
            
            try {
                const res = await fetch('api/Board/DeleteBoard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: boardId })
                });
                if (!res.ok) throw new Error('Gagal menghapus board');
                const data = await res.json();
                if (data.success) {
                    await fetchBoards();
                } else {
                    throw new Error(data.message || 'Unknown error');
                }
            } catch (error) {
                showError('Gagal menghapus board: ' + error.message);
            }
        }

        // Update boardsData after drag and drop
        function updateBoardsDataAfterDrag(evt) {
            const cardId = parseInt(evt.item.dataset.id);
            const fromBoardEl = evt.from.closest('.board');
            const toBoardEl = evt.to.closest('.board');

            const fromBoardId = parseInt(fromBoardEl.dataset.boardId);
            const toBoardId = parseInt(toBoardEl.dataset.boardId);

            // Find card data
            let cardData = null;
            for (const board of boardsData) {
                const idx = board.cards.findIndex(c => c.id === cardId);
                if (idx !== -1) {
                    cardData = board.cards.splice(idx, 1)[0];
                    break;
                }
            }
            if (!cardData) return;

            cardData.board_id = toBoardId;

            const toBoard = boardsData.find(b => b.id === toBoardId);
            toBoard.cards.splice(evt.newIndex, 0, cardData);

            // Recalculate positions for cards in both boards
            [fromBoardId, toBoardId].forEach(boardId => {
                const board = boardsData.find(b => b.id === boardId);
                board.cards.forEach((c, i) => {
                    c.position = i;
                });
            });
        }

        // Show loading state
        function showLoading() {
            boardsContainer.innerHTML = '<div class="loading">Memuat data...</div>';
        }

        // Show error message
        function showError(message) {
            alert('Error: ' + message);
        }

        // Handle sidebar state changes
        function handleSidebarStateChange() {
            const mainContent = document.getElementById('main-content');
            const sidebar = document.getElementById('sidebar');
            
            if (mainContent && sidebar) {
                // Listen for sidebar width changes
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                            const isCollapsed = sidebar.classList.contains('w-16');
                            if (isCollapsed) {
                                mainContent.style.marginLeft = '4rem';
                            } else {
                                mainContent.style.marginLeft = '16rem';
                            }
                        }
                    });
                });
                
                observer.observe(sidebar, { attributes: true });
            }
        }

        // Initialize sidebar state handling
        document.addEventListener('DOMContentLoaded', function() {
            handleSidebarStateChange();
        });
    </script>
</body>
</html>