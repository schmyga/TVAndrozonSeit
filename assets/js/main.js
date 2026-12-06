const burger = document.getElementById('burger');
const nav = document.getElementById('mainNav');
if (burger && nav) {
  burger.addEventListener('click', () => nav.classList.toggle('open'));
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));
}
document.querySelectorAll('.brand-card, .post-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const x = e.clientX - r.left, y = e.clientY - r.top;
    card.style.setProperty('--mx', x+'px');
    card.style.setProperty('--my', y+'px');
    if (card.classList.contains('brand-card')) {
      const rx = ((y/r.height)-0.5)*-10;
      const ry = ((x/r.width)-0.5)*10;
      card.style.transform = `translateY(-8px) rotateX(${rx}deg) rotateY(${ry}deg)`;
    }
  });
  card.addEventListener('mouseleave', () => { card.style.transform = ''; });
});
const hero3d = document.querySelector('.hero-3d');
if (hero3d) {
  const cards = hero3d.querySelectorAll('.tv-card');
  window.addEventListener('mousemove', e => {
    const x = (e.clientX/window.innerWidth - .5) * 30;
    const y = (e.clientY/window.innerHeight - .5) * 30;
    cards.forEach((c,i) => { const d = (i+1)*.4; c.style.marginLeft = x*d+'px'; c.style.marginTop = y*d+'px'; });
  });
}
const io = new IntersectionObserver(entries => {
  entries.forEach(en => { if (en.isIntersecting) { en.target.style.opacity='1'; en.target.style.transform='translateY(0)'; io.unobserve(en.target); }});
}, { threshold: .12 });
document.querySelectorAll('.brand-card, .why-card, .post-card, .section-title').forEach(el => {
  el.style.opacity='0'; el.style.transform='translateY(30px)';
  el.style.transition='opacity .7s ease, transform .7s ease';
  io.observe(el);
});