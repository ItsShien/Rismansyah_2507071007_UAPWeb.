document.addEventListener('DOMContentLoaded', function () {
    var deleteForm = document.querySelector('.delete-form');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function (event) {
            if (!window.confirm('Yakin ingin menghapus data peminjaman ini?')) {
                event.preventDefault();
            }
        });
    }
});
