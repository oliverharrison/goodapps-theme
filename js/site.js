// Light and dark. The choice is only saved when someone makes one;
// until then the site follows their device (see the script in the page head).
const root = document.documentElement;
const themeToggle = document.getElementById('theme-toggle');

themeToggle.addEventListener('click', () => {
  root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
  localStorage.setItem('theme', root.dataset.theme);
});

// Animations on and off, in the same way. Anything still waiting to move settles straight away.
const stillness = {
  get matches() { return root.dataset.motion === 'reduce'; },
};

document.getElementById('motion-toggle').addEventListener('click', () => {
  root.dataset.motion = stillness.matches ? 'full' : 'reduce';
  localStorage.setItem('motion', root.dataset.motion);
  if (stillness.matches) dispatchEvent(new Event('still'));
});

// The menu on small screens
const menuToggle = document.getElementById('menu-toggle');

function openMenu(open) {
  menuToggle.setAttribute('aria-expanded', open);
}

menuToggle.addEventListener('click', () => {
  openMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
    openMenu(false);
    menuToggle.focus();
  }
});

// Screenshots slide from one to the next in the lightbox plugin, unless animations are off
document.querySelector('.screenshots')?.addEventListener('click', () => {
  if (window.lbwpsOptions) lbwpsOptions.desktop_slider = stillness.matches ? '0' : '1';
});

// Push each card away from the side the mouse comes in from. The further from the
// middle it's pushed, the more it turns, up to a degree, like a card on a table.
document.querySelectorAll('.cards > li').forEach((card) => {
  card.addEventListener('pointerenter', (event) => {
    const box = card.getBoundingClientRect();
    const x = ((event.clientX - box.left) / box.width) * 2 - 1; // -1 at the left, 1 at the right
    const y = ((event.clientY - box.top) / box.height) * 2 - 1;
    const fromSide = Math.abs(x) > Math.abs(y);
    const right = fromSide ? -Math.sign(x) : 0;
    const down = fromSide ? 0 : -Math.sign(y);
    card.style.setProperty('--push', `${right * 5}px, ${down * 5}px`);
    card.style.setProperty('--tilt', `${(x * down - y * right).toFixed(2)}deg`);
  });
});

// The guide: update as soon as a filter or the sort order changes
const filters = document.getElementById('filters');

if (filters) {
  const wide = matchMedia('(min-width: 62em)');
  const panel = filters.querySelector('details');

  panel.open = wide.matches;
  wide.addEventListener('change', () => { panel.open = wide.matches; });

  // A group and the categories inside it take turns: choosing one lets go of the other
  const groups = [...filters.querySelectorAll('.group')].map((group) => ({
    whole: group.querySelector('input'),
    parts: [...group.querySelectorAll(':scope > details input')],
  }));

  function showPartly() {
    groups.forEach(({ whole, parts }) => { whole.indeterminate = !whole.checked && parts.some((part) => part.checked); });
  }

  filters.addEventListener('change', ({ target }) => {
    groups.forEach(({ whole, parts }) => {
      if (target === whole && whole.checked) parts.forEach((part) => { part.checked = false; });
      if (parts.includes(target) && target.checked) whole.checked = false;
    });
    showPartly();
  });
  showPartly();
  addEventListener('pageshow', showPartly); // coming back with the Back button

  document.addEventListener('change', (event) => {
    const isSort = event.target.name === 'sort';
    if (isSort || (event.target.form === filters && event.target.type === 'checkbox' && wide.matches)) {
      filters.requestSubmit();
    }
  });
}

// Hearts. The ones a visitor has clicked are remembered in their own browser, not in a cookie.
const loveButtons = document.querySelectorAll('[data-love]');
let loved = JSON.parse(localStorage.getItem('loved') || '[]');

function showLove(id, count) {
  loveButtons.forEach((button) => {
    if (button.dataset.love !== id) return;
    button.setAttribute('aria-pressed', loved.includes(id));
    if (count !== undefined) {
      button.querySelector('strong').textContent = count ? count.toLocaleString(root.lang) : '';
    }
  });
}

function setLove(id, love) {
  // Read it again first, in case another tab has changed it
  loved = JSON.parse(localStorage.getItem('loved') || '[]').filter((other) => other !== id);
  if (love) loved.push(id);
  localStorage.setItem('loved', JSON.stringify(loved));
}

loveButtons.forEach((button) => {
  const id = button.dataset.love;
  let sending = false;
  showLove(id);

  function fillIn() {
    button.removeAttribute('data-filling');
    if (loved.includes(id) && !stillness.matches) {
      button.querySelector('svg:last-of-type').animate({ scale: [0.7, 1.25, 1] }, { duration: 350, easing: 'ease-out' });
    }
  }

  button.addEventListener('click', async () => {
    if (sending) return;
    sending = true;
    const love = !loved.includes(id);
    setLove(id, love);
    showLove(id);

    // A mouse has already shown the coral outline and its rays. A tap shows them first, then fills in.
    if (love && matchMedia('(hover: none)').matches) {
      button.setAttribute('data-filling', '');
      setTimeout(fillIn, 550);
    } else {
      fillIn();
    }

    try {
      const response = await fetch(`/wp-json/goodapps/v1/apps/${id}/love`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ loved: love }),
        credentials: 'omit',
      });
      if (!response.ok) throw new Error(response.status);
      showLove(id, (await response.json()).loves);
    } catch {
      // It wasn't counted, so put the heart back as it was
      setLove(id, !love);
      showLove(id);
    }
    sending = false;
  });
});

// Open source marks. A tap fills one in and keeps its bubble open; tapping anywhere else, or Escape, puts it back.
const marks = document.querySelectorAll('[data-open-source] > button');

function openMark(chosen) {
  marks.forEach((mark) => mark.setAttribute('aria-expanded', mark === chosen));
}

// A mouse only needs to point, so moving away closes it even after a click
marks.forEach((mark) => mark.parentElement.addEventListener('pointerleave', (event) => {
  if (event.pointerType === 'mouse') openMark(null);
}));

document.addEventListener('click', (event) => {
  if (event.target.closest('[data-open-source] > p')) return;
  const mark = event.target.closest('[data-open-source] > button');
  openMark(mark?.getAttribute('aria-expanded') === 'false' ? mark : null);
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  // Don't leave the keyboard on a link that's about to be hidden
  document.activeElement.closest('[data-open-source]')?.querySelector('button')?.focus();
  openMark(null);
});

// The songbird. Its head and body are one shape, so its neck bends: every point
// turns around the neck, fully at the head and not at all by the wing.
const songbird = document.getElementById('songbird');

if (songbird) {
  const neck = [215, 195];
  const shapes = [...songbird.querySelectorAll('[data-bends]')].map((path) => {
    const open = path.dataset.open?.split(' ').map(Number); // where the closing beak's points start from
    return { path, open, points: readPoints(path) };
  });
  const isNight = () => root.dataset.theme === 'dark';
  let sleepiness = 0; // 0 is awake, 1 is asleep
  let moving = 0;

  // The drawing is made of short straight lines: M, then l, with m starting each new piece
  function readPoints(path) {
    let x = 0;
    let y = 0;
    return path.getAttribute('d').match(/[Mm][^Mm]+/g).map((piece) => {
      const numbers = piece.match(/-?\d*\.?\d+/g).map(Number);
      if (piece[0] === 'M') x = y = 0;
      const points = [];
      for (let i = 0; i < numbers.length; i += 2) {
        x += numbers[i];
        y += numbers[i + 1];
        points.push([x, y]);
      }
      [x, y] = points[0]; // z returns to where the piece began
      return points;
    });
  }

  function turn([x, y], [middleX, middleY], degrees) {
    const angle = (degrees * Math.PI) / 180;
    const [dx, dy] = [x - middleX, y - middleY];
    return [middleX + dx * Math.cos(angle) - dy * Math.sin(angle), middleY + dx * Math.sin(angle) + dy * Math.cos(angle)];
  }

  // Draw it with its head tilted back this far. Asleep, its head drops and its beak shuts.
  function draw(tilt) {
    const degrees = tilt - 13 * sleepiness;
    songbird.toggleAttribute('data-sleepy', sleepiness > 0);
    shapes.forEach(({ path, open, points }) => {
      path.setAttribute('d', points.map((piece) => `M${piece.map((point, i) => {
        const [x, y] = open ? [0, 1].map((k) => open[i * 2 + k] + (point[k] - open[i * 2 + k]) * sleepiness) : point;
        const along = Math.min(1, Math.max(0, (235 - y - 0.4 * (x - 160)) / 75));
        return turn([x, y], neck, degrees * along * along * (3 - 2 * along))
          .map((number) => number.toFixed(1));
      }).join('L')}z`).join(''));
    });
  }

  // Run a movement from 0 to 1. With reduced motion, go straight to the end.
  function play(duration, frame, next) {
    cancelAnimationFrame(moving);
    delete songbird.dataset.chirping;
    const start = performance.now();

    const step = (now) => {
      const done = stillness.matches ? 1 : Math.min(1, Math.max(0, (now - start) / duration));
      frame(done);
      if (performance.now() - start < duration) return void (moving = requestAnimationFrame(step));
      frame(1);
      delete songbird.dataset.eyes;
      delete songbird.dataset.singing;
      next?.();
    };
    moving = requestAnimationFrame(step);
  }

  // Tilt back, hold, and return, with a slight sway while it sings
  function nod(degrees, duration, sway = 0) {
    songbird.dataset.eyes = 'closed';
    play(duration, (done) => {
      const ease = Math.min(1, Math.sin(done * Math.PI) * 1.6);
      draw(ease * (degrees + sway * Math.sin(done * Math.PI * 6)));
    });
  }

  // Its head drops and z Z Z drifts up. It's asleep well before the last Z.
  function fallAsleep() {
    const from = sleepiness;
    delete songbird.dataset.eyes;
    delete songbird.dataset.awake;
    songbird.dataset.singing = '';
    play(3400, (done) => {
      const part = Math.min(1, done / 0.45);
      sleepiness = from + (1 - from) * part * part * (3 - 2 * part);
      draw(0);
    });
  }

  function wake(duration, next) {
    const from = sleepiness;
    delete songbird.dataset.eyes;
    delete songbird.dataset.singing;
    songbird.dataset.awake = '';
    play(duration, (done) => {
      sleepiness = from * (1 - Math.min(1, done * duration / 220));
      draw(0);
    }, next);
  }

  // Awake for the day, so its notes drift back out of its beak
  function chirp() {
    delete songbird.dataset.awake;
    play(1300, () => draw(0), () => delete songbird.dataset.chirping);
    songbird.dataset.chirping = '';
  }

  // By day it sings. At night it wakes with a start, then nods off again.
  songbird.addEventListener('click', () => {
    if (isNight()) {
      if (!('awake' in songbird.dataset)) wake(1000, fallAsleep);
      return;
    }
    if ('singing' in songbird.dataset) return;
    songbird.dataset.singing = '';
    nod(16, 1900, 2);
  });

  // Fall asleep when the moon comes out, and wake with the sun
  themeToggle.addEventListener('click', () => {
    if (isNight()) fallAsleep();
    else wake(500, chirp);
  });

  if (isNight()) {
    sleepiness = 1;
    draw(0);
  }

  // Now and then, a small tilt of the head, or a snore
  setInterval(() => {
    if (document.hidden || stillness.matches || 'eyes' in songbird.dataset || 'singing' in songbird.dataset || 'awake' in songbird.dataset) return;
    if (isNight()) {
      songbird.dataset.singing = '';
      nod(4, 3400);
    } else nod(4, 900);
  }, 9000);
}

// Nudge a privacy label in a random direction, a different one every time
document.querySelectorAll('[data-nudge] > *').forEach((label) => {
  label.addEventListener('pointerenter', () => {
    const way = Math.random() * Math.PI * 2;
    label.style.setProperty('--nudge', `${(Math.cos(way) * 4).toFixed(1)}px, ${(Math.sin(way) * 4).toFixed(1)}px`);
    label.style.setProperty('--tilt', `${(Math.random() * 2 - 1).toFixed(2)}deg`);
  });
});

// Push an app's logo away from the side the mouse comes in from. A card's link
// covers its logo, so this watches the card and works out when the mouse is over it.
document.querySelectorAll('.cards article, main > header:has(> img)').forEach((holder) => {
  const logo = holder.querySelector('header img, :scope > img');
  if (!logo) return;

  const letGo = () => delete logo.dataset.pushed;

  holder.addEventListener('pointermove', (event) => {
    if (event.pointerType !== 'mouse') return;
    const box = logo.getBoundingClientRect();
    const x = event.clientX - (box.left + box.width / 2);
    const y = event.clientY - (box.top + box.height / 2);
    const pushed = 'pushed' in logo.dataset;
    const reach = box.width / 2 + (pushed ? 6 : 0); // a little give, so it can't flicker at the edge
    const over = Math.abs(x) < reach && Math.abs(y) < reach;

    if (!over) return letGo();
    if (pushed) return;
    const far = box.width * 0.06 / Math.hypot(x, y);
    logo.style.setProperty('--push', `${(-x * far).toFixed(1)}px, ${(-y * far).toFixed(1)}px`);
    logo.dataset.pushed = '';
  });
  holder.addEventListener('pointerleave', letGo);
});

// Deal the cards onto the page as they scroll into view, one after another and each a
// little differently. Any card already on screen before this runs is left where it is.
// After filtering or sorting, the first screenful is there straight away.
if (!stillness.matches) {
  const deals = new Map();
  const between = (low, high) => low + Math.random() * (high - low);
  const ready = location.search || performance.getEntriesByType('paint').length > 0;

  const dealing = new IntersectionObserver((entries) => {
    let turn = 0;
    entries.forEach(({ target, isIntersecting, boundingClientRect }) => {
      const passed = boundingClientRect.bottom < 0;
      if (!isIntersecting && !passed) return;
      if (!passed) deals.get(target).effect.updateTiming({ delay: turn++ * 80 + between(0, 50) });
      deals.get(target).play();
      dealing.unobserve(target);
    });
  }, { rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.cards > li').forEach((card) => {
    if (ready && card.getBoundingClientRect().top < innerHeight) return;
    const side = Math.random() < 0.5 ? -1 : 1;
    const deal = card.animate([
      { transform: `translate(${side * between(4, 16)}px, ${between(36, 64)}px) rotate(${side * between(0.8, 2.6)}deg)` },
      { transform: 'none' },
    ], { duration: between(480, 680), easing: 'cubic-bezier(0.2, 0.75, 0.25, 1)', fill: 'backwards' });
    deal.pause();
    deals.set(card, deal);
    dealing.observe(card);
  });

  // Never leave a card out when printing, when animations are turned off, or when the keyboard reaches it first
  ['beforeprint', 'still'].forEach((type) => addEventListener(type, () => deals.forEach((deal) => deal.finish())));
  document.addEventListener('focusin', (event) => deals.get(event.target.closest('.cards > li'))?.finish());
}

// Slide a sheet of paper up under its text the first time it scrolls into view.
// The panel at the top of a page stays still.
if (!stillness.matches) {
  const slides = new Map();

  const sliding = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting, boundingClientRect }) => {
      if (!isIntersecting && boundingClientRect.bottom >= 0) return;
      slides.get(target).play();
      sliding.unobserve(target);
    });
  }, { rootMargin: '0px 0px -15% 0px' });

  document.querySelectorAll('.paper').forEach((panel) => {
    const slide = panel.animate([
      { transform: 'translateY(0.9rem)' },
      { transform: 'none' },
    ], { duration: 800, easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)', fill: 'backwards', pseudoElement: '::before' });
    slide.pause();
    slides.set(panel, slide);
    sliding.observe(panel);
  });

  ['beforeprint', 'still'].forEach((type) => addEventListener(type, () => slides.forEach((slide) => slide.finish())));
}

// The logo. Let its heart fill in before going to the homepage,
// unless the link is being opened in another tab or window.
document.querySelectorAll('a[rel="home"]').forEach((logo) => {
  logo.addEventListener('click', (event) => {
    if (stillness.matches || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    logo.dataset.going = '';
    sessionStorage.setItem('heart', 'full'); // read and removed as the next page loads
    setTimeout(() => location.assign(logo.href), 420);
  });
  addEventListener('pageshow', () => delete logo.dataset.going); // coming back with the Back button

  // Once its heart has emptied, let it beat again as soon as it's pointed at
  logo.addEventListener('animationend', ({ animationName }) => {
    if (animationName !== 'empty-heart') return;
    const done = () => delete root.dataset.arriving;
    if (logo.matches(':hover')) logo.addEventListener('pointerleave', done, { once: true });
    else done();
  });
});
