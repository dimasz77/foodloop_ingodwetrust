import Alpine from 'alpinejs';

window.Alpine = Alpine;

const start = () => Alpine.start();

if (document.readyState === 'loading') {
   document.addEventListener('DOMContentLoaded', start);
} else {
   start();
}
