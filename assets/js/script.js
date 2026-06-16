document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.querySelector('#booking_date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
});
