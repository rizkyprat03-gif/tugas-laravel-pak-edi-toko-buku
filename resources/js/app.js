import './bootstrap';

// Form submit handler - disable button untuk prevent double submit
document.addEventListener('DOMContentLoaded', function() {
    // Disable submit button setelah form submit
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
            }
        });
    });

    // Delete confirmation
    const deleteLinks = document.querySelectorAll('[data-confirm]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // Toggle expand/collapse untuk detail buku
    const toggleButtons = document.querySelectorAll('.toggle-expand');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.getAttribute('data-book-id');
            const detailRow = document.querySelector(`.book-detail[data-book-id="${bookId}"]`);
            
            if (detailRow) {
                detailRow.classList.toggle('hidden');
                // Change arrow direction
                this.textContent = detailRow.classList.contains('hidden') ? '▶' : '▼';
            }
        });
    });
});
