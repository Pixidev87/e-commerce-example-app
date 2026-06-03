
// Axios
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

//Bootstrap JS
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// SweetAlert2
import Swal from 'sweetalert2';
window.swal = Swal;

// SweetAlert2 toast
window.toastAlert = (status, message = null) => {
    return Swal.fire({
        position: 'top-end',
        icon: status,
        title: message === null && status === 'error' ? 'Hiba történt!' : message ? message : '',
        showConfirmButton: false,
        timer: 2500,
        toast: true,
        showCloseButton: true,
    });
};