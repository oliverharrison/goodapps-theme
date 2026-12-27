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
