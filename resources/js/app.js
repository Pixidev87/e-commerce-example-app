import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Images nad fonts loading
import.meta.glob([
    '../images/**',
    '../fonts/**',
]);