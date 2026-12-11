<script>
    $(document).ready(function() {
        $(document).on('keydown', '.erp-decimal-only, .erp-integer-only', function(e) {
            const allowedKeys = ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
            if (allowedKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                return;
            }
            if (/^[0-9]$/.test(e.key)) {
                return;
            }
            if ($(this).hasClass('erp-decimal-only') && e.key === '.') {
                const val = String($(this).val() || '');
                const selStart = this.selectionStart ?? val.length;
                const selEnd = this.selectionEnd ?? val.length;
                const nextVal = val.slice(0, selStart) + '.' + val.slice(selEnd);
                if ((nextVal.match(/\./g) || []).length <= 1) {
                    return;
                }
            }
            e.preventDefault();
        });

        $(document).on('input', '.erp-decimal-only', function() {
            const raw = String($(this).val() || '');
            let cleaned = raw.replace(/[^0-9.]/g, '');
            const dotIdx = cleaned.indexOf('.');
            if (dotIdx !== -1) {
                cleaned = cleaned.slice(0, dotIdx + 1) + cleaned.slice(dotIdx + 1).replace(/\./g, '');
            }
            if (raw !== cleaned) {
                $(this).val(cleaned);
            }
        });

        $(document).on('input', '.erp-integer-only', function() {
            const raw = String($(this).val() || '');
            const cleaned = raw.replace(/[^0-9]/g, '');
            if (raw !== cleaned) {
                $(this).val(cleaned);
            }
        });
    });
</script>
