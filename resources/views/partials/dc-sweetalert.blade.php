{{-- ══════════════════════════════════════════════════════════════════
     DossierClair — SweetAlert2 Custom Theme & Helpers
     (Fraunces display, Geist sans, warm cream surfaces, pill buttons)
     ══════════════════════════════════════════════════════════════════ --}}
<style>
.swal2-container.dc-swal-backdrop {
    background: rgba(25, 22, 16, 0.42) !important;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

.swal2-popup.dc-swal-popup {
    background: var(--card, #FFFDF3) !important;
    color: var(--foreground, #191610) !important;
    border: 1px solid var(--border, #E5E1D7) !important;
    border-radius: 1.5rem !important;
    box-shadow: var(--shadow-panel, 0 24px 60px -20px rgba(25, 22, 16, 0.18)) !important;
    padding: 1.85rem 1.75rem 1.5rem !important;
    width: min(440px, calc(100vw - 2rem)) !important;
    font-family: 'Geist', system-ui, -apple-system, sans-serif !important;
}

.dc-swal-popup .swal2-icon {
    margin: 0 auto 1rem !important;
    border: none !important;
    width: 3.25rem !important;
    height: 3.25rem !important;
    border-radius: 9999px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.dc-swal-popup .swal2-icon.swal2-warning,
.dc-swal-popup .swal2-icon.swal2-error {
    background: var(--danger-soft, #FEF2F2) !important;
    color: var(--danger, #DB423C) !important;
}

.dc-swal-popup .swal2-icon.swal2-success {
    background: var(--success-soft, #ECFDF5) !important;
    color: var(--success, #1E7E4E) !important;
}

.dc-swal-popup .swal2-icon.swal2-info,
.dc-swal-popup .swal2-icon.swal2-question {
    background: var(--muted, #F0ECE0) !important;
    color: var(--foreground, #191610) !important;
}

.dc-swal-popup .swal2-icon .swal2-icon-content {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1.25rem !important;
}

.dc-swal-popup .swal2-title {
    font-family: var(--font-display, 'Fraunces', Georgia, serif) !important;
    font-size: 1.45rem !important;
    font-weight: 500 !important;
    line-height: 1.2 !important;
    letter-spacing: -0.02em !important;
    color: var(--foreground, #191610) !important;
    padding: 0 !important;
    margin: 0 0 0.45rem !important;
}

.dc-swal-popup .swal2-html-container {
    font-family: 'Geist', system-ui, -apple-system, sans-serif !important;
    font-size: 0.92rem !important;
    line-height: 1.55 !important;
    color: var(--muted-foreground, #5E5A53) !important;
    margin: 0 !important;
    padding: 0 !important;
}

.dc-swal-popup .swal2-actions {
    margin: 1.5rem 0 0 !important;
    gap: 0.625rem !important;
    width: 100% !important;
    justify-content: center !important;
}

.dc-swal-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0.45rem !important;
    height: 40px !important;
    padding: 0 1.35rem !important;
    border-radius: 9999px !important;
    font-family: 'Geist', system-ui, -apple-system, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    cursor: pointer !important;
    transition: opacity 0.15s ease, background-color 0.15s ease, transform 0.15s ease !important;
    box-shadow: none !important;
    outline: none !important;
}

.dc-swal-btn:active {
    transform: scale(0.98);
}

.dc-swal-btn-ink {
    background: var(--foreground, #191610) !important;
    color: var(--primary-foreground, #FFFDF3) !important;
    border: none !important;
}
.dc-swal-btn-ink:hover {
    opacity: 0.9 !important;
}

.dc-swal-btn-danger {
    background: var(--danger, #DB423C) !important;
    color: #FFFDF3 !important;
    border: none !important;
}
.dc-swal-btn-danger:hover {
    opacity: 0.92 !important;
}

.dc-swal-btn-soft {
    background: var(--card, #FFFDF3) !important;
    color: var(--foreground, #191610) !important;
    border: 1px solid var(--border, #E5E1D7) !important;
}
.dc-swal-btn-soft:hover {
    background: var(--muted, #F0ECE0) !important;
}

/* ── Toast DossierClair (pill flottante en bas) ── */
.swal2-container.dc-swal-toast-container {
    padding: 1.25rem !important;
}

.swal2-popup.dc-swal-toast {
    background: var(--foreground, #191610) !important;
    color: var(--primary-foreground, #FFFDF3) !important;
    border: 1px solid rgba(255, 253, 243, 0.12) !important;
    border-radius: 9999px !important;
    padding: 0.65rem 1.25rem !important;
    box-shadow: var(--shadow-float, 0 18px 40px -12px rgba(25, 22, 16, 0.32)) !important;
    width: auto !important;
    max-width: min(92vw, 480px) !important;
    display: flex !important;
    align-items: center !important;
    gap: 0.6rem !important;
}

.dc-swal-toast .swal2-icon {
    margin: 0 !important;
    width: 1.4rem !important;
    height: 1.4rem !important;
    border: none !important;
    flex-shrink: 0 !important;
    background: transparent !important;
}

.dc-swal-toast .swal2-icon.swal2-success {
    color: #4ADE80 !important;
}
.dc-swal-toast .swal2-icon.swal2-error,
.dc-swal-toast .swal2-icon.swal2-warning {
    color: #FCA5A5 !important;
}
.dc-swal-toast .swal2-icon.swal2-info {
    color: #93C5FD !important;
}

.dc-swal-toast .swal2-title {
    font-family: 'Geist', system-ui, -apple-system, sans-serif !important;
    font-size: 0.875rem !important;
    font-weight: 500 !important;
    color: var(--primary-foreground, #FFFDF3) !important;
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1.35 !important;
}

.dc-swal-toast .swal2-timer-progress-bar {
    background: rgba(255, 253, 243, 0.35) !important;
    height: 2px !important;
}
</style>

<script>
window.DcSwal = (function () {
    const ICONS = {
        trash: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>',
        warning: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
        success: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
        error: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        info: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
    };

    function confirmDelete(opts = {}) {
        return Swal.fire({
            icon: 'warning',
            iconHtml: ICONS.trash,
            title: opts.title || 'Confirmer la suppression',
            text: opts.text || 'Cette action est irréversible.',
            showCancelButton: true,
            reverseButtons: true,
            focusCancel: true,
            confirmButtonText: opts.confirmText || 'Supprimer',
            cancelButtonText: opts.cancelText || 'Annuler',
            buttonsStyling: false,
            customClass: {
                container: 'dc-swal-backdrop',
                popup: 'dc-swal-popup',
                confirmButton: 'dc-swal-btn dc-swal-btn-danger',
                cancelButton: 'dc-swal-btn dc-swal-btn-soft',
            }
        });
    }

    function alert(opts = {}) {
        const iconType = opts.icon || 'warning';
        return Swal.fire({
            icon: iconType,
            iconHtml: ICONS[iconType] || ICONS.warning,
            title: opts.title || 'Information',
            text: opts.text || '',
            confirmButtonText: opts.confirmText || 'Compris',
            buttonsStyling: false,
            customClass: {
                container: 'dc-swal-backdrop',
                popup: 'dc-swal-popup',
                confirmButton: 'dc-swal-btn dc-swal-btn-ink',
            }
        });
    }

    function toast(icon = 'success', title = '') {
        return Swal.fire({
            toast: true,
            position: 'bottom',
            icon: icon,
            iconHtml: ICONS[icon] || ICONS.success,
            title: title,
            showConfirmButton: false,
            timer: icon === 'error' ? 4200 : 3000,
            timerProgressBar: true,
            customClass: {
                container: 'dc-swal-toast-container',
                popup: 'dc-swal-toast',
            }
        });
    }

    return { confirmDelete, alert, toast };
})();
</script>
