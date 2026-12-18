// Menerapkan tema yang dipilih di dashboard
const tema = localStorage.getItem('daytrace-theme') || 'light';
document.documentElement.setAttribute('data-theme', tema);
document.documentElement.setAttribute('data-bs-theme', tema);

// Memuat warna tema gelap
const gayaGelap = document.createElement('link');
gayaGelap.rel = 'stylesheet';
gayaGelap.href = '../assets/css/gelap.css';
document.head.appendChild(gayaGelap);
