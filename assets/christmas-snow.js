(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const snow = document.createElement('div');
  snow.setAttribute('aria-hidden', 'true');
  Object.assign(snow.style, {
    position: 'fixed',
    inset: '0',
    overflow: 'hidden',
    pointerEvents: 'none',
    zIndex: '790',
  });

  const layers = [
    { desktop: 110, mobile: 52, size: [2, 4], seconds: [13, 22], opacity: [0.35, 0.65], sway: 7 },
    { desktop: 63, mobile: 29, size: [3, 6], seconds: [9, 16], opacity: [0.45, 0.8], sway: 13 },
    { desktop: 7, mobile: 4, size: [7, 10], seconds: [5, 9], opacity: [0.21, 0.36], sway: 19 },
  ];

  function randomBetween(min, max) {
    return min + Math.random() * (max - min);
  }

  function addFlake(layer, fragment) {
    const flake = document.createElement('span');
    const size = randomBetween(...layer.size);
    const duration = randomBetween(...layer.seconds) * 1000;
    const drift = randomBetween(30, 85);
    const phase = randomBetween(0, 2 * Math.PI);
    const sway = randomBetween(layer.sway / 2, layer.sway);
    const angle = randomBetween(-90, 90);
    const tumble = randomBetween(-55, 55);
    const height = size * randomBetween(0.6, 1.25);

    Object.assign(flake.style, {
      position: 'absolute',
      top: '-28px',
      left: `${randomBetween(-10, 105)}%`,
      width: `${size}px`,
      height: `${height}px`,
      background: [
        'radial-gradient(ellipse at 35% 40%, #fff 8%, rgb(246 251 255 / 70%) 24%, transparent 51%)',
        'radial-gradient(ellipse at 64% 56%, rgb(242 249 255 / 85%), transparent 48%)',
        'radial-gradient(ellipse at 45% 71%, rgb(250 253 255 / 60%), transparent 38%)',
      ].join(', '),
      opacity: String(randomBetween(...layer.opacity)),
    });

    const path = Array.from({ length: 13 }, (_, step) => {
      const progress = step / 12;
      const x = drift * progress + sway * Math.sin(phase + progress * 2 * Math.PI);
      const rotation = angle + tumble * progress;
      return {
        offset: progress,
        transform: `translate(${x}px, calc(${progress * 100}vh + ${progress * 60}px)) rotate(${rotation}deg)`,
      };
    });

    fragment.append(flake);
    flake.animate(path, {
      duration,
      delay: -Math.random() * duration,
      iterations: Infinity,
    });
  }

  function updateSnow() {
    snow.remove();
    snow.replaceChildren();

    if (reducedMotion.matches) return;

    const screen = window.innerWidth < 600 ? 'mobile' : 'desktop';
    const fragment = document.createDocumentFragment();

    for (const layer of layers) {
      for (let index = 0; index < layer[screen]; index++) {
        addFlake(layer, fragment);
      }
    }

    snow.append(fragment);
    document.body.append(snow);
  }

  reducedMotion.addEventListener('change', updateSnow);
  updateSnow();
})();
