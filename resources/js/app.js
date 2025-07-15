import './bootstrap';
import AOS from 'aos';

window.AOS = AOS;

document.addEventListener('livewire:initialized', () => {
    AOS.init({
        duration: 1000,
        once: true
    });
});

document.addEventListener('livewire:navigated', () => {
    AOS.refresh();
});
