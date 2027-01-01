<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE 4 JS (local public/dist) -->
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('confirmDeleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;
                const action = button.getAttribute('data-action');
                const itemName = button.getAttribute('data-name') || 'this record';
                const form = deleteModal.querySelector('#confirmDeleteForm');
                const nameEl = deleteModal.querySelector('#confirmDeleteItemName');
                if (form && action) form.setAttribute('action', action);
                if (nameEl) nameEl.textContent = itemName;
            });
        }
    });
</script>
@stack('scripts')
