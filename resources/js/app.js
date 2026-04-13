import './bootstrap';

import 'preline';

// Re-initialize Preline after Livewire navigates
document.addEventListener('livewire:navigated', () => {
    if (window.HSStaticMethods) {
        window.HSStaticMethods.autoInit();
    }
});

