document.addEventListener('DOMContentLoaded', () => {
  const elements = document.querySelectorAll('.scroll-animate, [data-animate]');
  if (!elements.length) return;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('animate-fadeIn');
      entry.target.classList.add('opacity-100');
      obs.unobserve(entry.target);
    });
  }, { threshold: 0.15 });

  elements.forEach((element) => {
    element.classList.add('opacity-0');
    observer.observe(element);
  });
});
