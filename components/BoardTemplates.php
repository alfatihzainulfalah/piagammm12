<!-- Template untuk board -->
<template id="board-template">
    <section class="board">
        <div class="board-header">
            <h2 class="board-name"></h2>
            <div class="board-actions">
                <button class="edit-board-btn" title="Edit Board">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.3333 1.99999C11.5083 1.82498 11.7163 1.68704 11.945 1.59427C12.1736 1.5015 12.4186 1.45581 12.6667 1.45581C12.9147 1.45581 13.1597 1.5015 13.3884 1.59427C13.617 1.68704 13.825 1.82498 14 1.99999C14.175 2.175 14.3129 2.38303 14.4057 2.61167C14.4985 2.84031 14.5442 3.0853 14.5442 3.33332C14.5442 3.58135 14.4985 3.82634 14.4057 4.05498C14.3129 4.28362 14.175 4.49165 14 4.66666L4.99999 13.6667L1.33333 14.6667L2.33333 11L11.3333 1.99999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button class="delete-board-btn" title="Hapus Board">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 4H14M5.5 4V3C5.5 2.44772 5.94772 2 6.5 2H9.5C10.0523 2 10.5 2.44772 10.5 3V4M12.5 4V13C12.5 13.5523 12.0523 14 11.5 14H4.5C3.94772 14 3.5 13.5523 3.5 13V4H12.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
        <div class="cards-list"></div>
        <button class="add-card-btn">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 1V15M1 8H15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Card
        </button>
    </section>
</template>