import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
import 'flowbite';

if (document.querySelector('[data-calendar]')) {
    import('./calendar').then(({ initializeCalendar }) => initializeCalendar());
}
