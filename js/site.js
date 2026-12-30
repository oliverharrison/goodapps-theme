// Light and dark. The choice is only saved when someone makes one;
// until then the site follows their device (see the script in the page head).
const root = document.documentElement;
const themeToggle = document.getElementById('theme-toggle');

function showTheme(theme) {
  root.dataset.theme = theme;
  themeToggle.setAttribute('aria-pressed', theme === 'dark');
}

showTheme(root.dataset.theme);

themeToggle.addEventListener('click', () => {
  const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
  showTheme(theme);
  localStorage.setItem('theme', theme);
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

// Tilt each card by up to a degree either way, differently every time
document.querySelectorAll('.cards > li').forEach((card) => {
  card.addEventListener('pointerenter', () => {
    card.style.setProperty('--tilt', `${(Math.random() * 2 - 1).toFixed(2)}deg`);
  });
});

// The guide: update as soon as a filter or the sort order changes
const filters = document.getElementById('filters');

if (filters) {
  const wide = matchMedia('(min-width: 62em)');
  const panel = filters.querySelector('details');

  panel.open = wide.matches;
  wide.addEventListener('change', () => { panel.open = wide.matches; });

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

  button.addEventListener('click', async () => {
    if (sending) return;
    sending = true;
    const love = !loved.includes(id);
    setLove(id, love);
    showLove(id);

    if (love && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      button.querySelector('svg:last-of-type').animate({ scale: [0.7, 1.25, 1] }, { duration: 350, easing: 'ease-out' });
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

// Open source bookmarks. A tap opens one; tapping anywhere else, or Escape, closes it.
const bookmarks = document.querySelectorAll('[data-open-source] > button');

function openBookmark(chosen) {
  bookmarks.forEach((bookmark) => bookmark.setAttribute('aria-expanded', bookmark === chosen));
}

document.addEventListener('click', (event) => {
  const bookmark = event.target.closest('[data-open-source] > button');
  openBookmark(bookmark?.getAttribute('aria-expanded') === 'false' ? bookmark : null);
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  // Don't leave the keyboard on a link that's about to be hidden
  document.activeElement.closest('[data-open-source]')?.querySelector('button').focus();
  openBookmark(null);
});
