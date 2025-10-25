const slides = document.querySelectorAll('.slide');
const track = document.querySelector('.slider-track');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');

let index = 0;
let maxVisible = 3; // default

function updateMaxVisible() {
    const width = window.innerWidth;
    if (width < 576) maxVisible = 1;
    else if (width < 992) maxVisible = 2;
    else maxVisible = 3;

    slides.forEach(slide => {
        slide.style.flex = `0 0 ${100 / maxVisible}%`;
    });
}

function updateSlider() {
    const totalSlides = slides.length;
    const maxIndex = Math.max(0, totalSlides - maxVisible);
    if (index > maxIndex) index = maxIndex;
    if (index < 0) index = 0;
    const shift = index * (100 / maxVisible);
    track.style.transform = `translateX(-${shift}%)`;
}

nextBtn.addEventListener('click', () => { index++; updateSlider(); });
prevBtn.addEventListener('click', () => { index--; updateSlider(); });

window.addEventListener('resize', () => {
    updateMaxVisible();
    updateSlider();
});

setInterval(() => {
    index++;
    updateSlider();
}, 3000);

updateMaxVisible();
updateSlider();