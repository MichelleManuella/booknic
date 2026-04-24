<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('click', function(event) {
        const trigger = event.target.closest('[data-swal-confirm]');

        if (!trigger) {
            return;
        }

        event.preventDefault();

        const message = trigger.dataset.swalConfirm || 'Yakin melanjutkan aksi ini?';
        const title = trigger.dataset.swalTitle || 'Konfirmasi';
        const icon = trigger.dataset.swalIcon || 'warning';
        const confirmText = trigger.dataset.swalConfirmText || 'Ya, lanjutkan';
        const cancelText = trigger.dataset.swalCancelText || 'Batal';
        const confirmColor = trigger.dataset.swalConfirmColor || '#5B7E3C';
        const cancelColor = trigger.dataset.swalCancelColor || '#6c757d';

        Swal.fire({
            title,
            text: message,
            icon,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            confirmButtonColor: confirmColor,
            cancelButtonColor: cancelColor,
            reverseButtons: true,
            focusCancel: true,
        }).then((result) => {
            if (!result.isConfirmed) {
                return;
            }

            if (trigger.tagName === 'A') {
                window.location.href = trigger.href;
                return;
            }

            const form = trigger.closest('form');

            if (form) {
                form.submit();
            }
        });
    });
</script>
