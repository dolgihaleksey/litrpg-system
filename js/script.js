document.addEventListener('DOMContentLoaded', () => {
    console.log('Frontend loaded successfully!');
    const btn = document.getElementById('test-btn');
    if(btn) {
        btn.addEventListener('click', () => {
            alert('JS работает! Привет от фронтенда.');
        });
    }
});