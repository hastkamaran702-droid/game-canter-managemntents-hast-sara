import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Global modal management
window.ModalManager = {
    open(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.dispatchEvent(new CustomEvent('open-modal'));
        }
    },
    //      .
    close(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.dispatchEvent(new CustomEvent('close-modal'));
        }
    },
    
    closeAll() {
        document.querySelectorAll('[id$="-modal"]').forEach(modal => {
            modal.dispatchEvent(new CustomEvent('close-modal'));
        });
    }
};
