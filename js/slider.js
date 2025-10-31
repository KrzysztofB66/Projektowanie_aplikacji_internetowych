<<<<<<< HEAD
const track = document.querySelector('.slider-track');
const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.slider-btn.prev');
const nextBtn = document.querySelector('.slider-btn.next');

let index = 0;
let autoSlide;

slides.forEach(slide => {
  const clone = slide.cloneNode(true);
  track.appendChild(clone);
});

function getSlideWidth() {
  return slides[0].getBoundingClientRect().width;
}

function moveSlide() {
  index++;
  const slideWidth = getSlideWidth();
  track.style.transform = `translateX(-${index * slideWidth}px)`;

  if (index >= slides.length) {
    setTimeout(() => {
      track.style.transition = 'none';
      index = 0;
      track.style.transform = 'translateX(0)';
      setTimeout(() => track.style.transition = 'transform 0.6s ease', 50);
    }, 600);
  }
}

function startAutoSlide() {
  autoSlide = setInterval(moveSlide, 4000);
}

function stopAutoSlide() {
  clearInterval(autoSlide);
}

prevBtn.addEventListener('click', () => {
  stopAutoSlide();
  index = (index - 1 + slides.length) % slides.length;
  const slideWidth = getSlideWidth();
  track.style.transform = `translateX(-${index * slideWidth}px)`;
  startAutoSlide();
});

nextBtn.addEventListener('click', () => {
  stopAutoSlide();
  moveSlide();
  startAutoSlide();
});

window.addEventListener('resize', () => {
  const slideWidth = getSlideWidth();
  track.style.transform = `translateX(-${index * slideWidth}px)`;
});

startAutoSlide();
=======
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
>>>>>>> 874223675e8d3439e23150bde07e9d290b7213f0
