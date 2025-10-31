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
