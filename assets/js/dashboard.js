// Mengatur mode gelap dan terang
const themeButton = document.getElementById('themeButton');
const themeIcon = document.getElementById('themeIcon');

let tema = localStorage.getItem('daytrace-theme') || 'light';

function aturTema() {
    document.documentElement.setAttribute('data-theme', tema);

    if (tema === 'dark') {
        themeIcon.className = 'bi bi-sun';
    } else {
        themeIcon.className = 'bi bi-moon-stars';
    }
}

aturTema();

themeButton.addEventListener('click', function() {
    tema = tema === 'light' ? 'dark' : 'light';
    localStorage.setItem('daytrace-theme', tema);
    aturTema();
});
