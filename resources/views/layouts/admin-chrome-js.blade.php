<script>
/* Admin chrome: ONE delegated click listener for sidebar/theme/dropdown/groups.
   No inline onclick, no global toggle handlers, no duplicate listeners. */
(function () {
  'use strict';
  if (window.__admChromeReady) return;
  window.__admChromeReady = true;

  var lastActionAt = {};
  var wasDesktop = isDesktop();
  var sidebarOpen = wasDesktop && !document.body.classList.contains('adm-collapsed');

  function byId(id) { return document.getElementById(id); }
  function isDesktop() {
    return !!(window.matchMedia && window.matchMedia('(min-width:1024px)').matches);
  }
  function once(key) {
    var now = Date.now();
    if (now - (lastActionAt[key] || 0) < 350) return false;
    lastActionAt[key] = now;
    return true;
  }
  function important(el, property, value) {
    if (el && el.style && el.style.setProperty) el.style.setProperty(property, value, 'important');
  }

  function applyTheme(dark, persist) {
    var root = document.documentElement;
    var body = document.body;
    var vars = dark ? {
      '--adm-bg': '#020617', '--adm-card': '#0f172a', '--adm-ink': '#f1f5f9',
      '--adm-mut': '#a8b6c8', '--adm-line': '#1e293b', '--adm-soft': '#0b1e33'
    } : {
      '--adm-bg': '#f1f5f9', '--adm-card': '#ffffff', '--adm-ink': '#0f172a',
      '--adm-mut': '#52637a', '--adm-line': '#dbe4ef', '--adm-soft': '#eef6fd'
    };

    [root, body].forEach(function (el) {
      if (!el) return;
      el.classList.toggle('dark', dark);
      el.setAttribute('data-theme', dark ? 'dark' : 'light');
      Object.keys(vars).forEach(function (name) { important(el, name, vars[name]); });
    });
    root.style.colorScheme = dark ? 'dark' : 'light';

    /* Inline visual fallback: the change is visible even if every
       stylesheet rule somehow fails to apply. */
    important(body, 'background-color', dark ? '#020617' : '#f1f5f9');
    important(body, 'color', dark ? '#f1f5f9' : '#0f172a');
    ['.adm-main-wrap', '.adm-main'].forEach(function (selector) {
      var el = document.querySelector(selector);
      important(el, 'background-color', dark ? '#020617' : '#f1f5f9');
      important(el, 'color', dark ? '#f1f5f9' : '#0f172a');
    });
    ['#sidebar', '.adm-topbar', '#profileMenu'].forEach(function (selector) {
      var el = document.querySelector(selector);
      important(el, 'background-color', dark ? '#0f172a' : '#ffffff');
      important(el, 'color', dark ? '#f1f5f9' : '#0f172a');
      important(el, 'border-color', dark ? '#1e293b' : '#dbe4ef');
    });

    /* Repaint EVERY surface inline: cards/tables/inputs/buttons can never
       stay dark in light mode (or light in dark) whatever the CSS does. */
    var surface = dark ? '#0f172a' : '#ffffff';
    var ink = dark ? '#f1f5f9' : '#0f172a';
    var muted = dark ? '#a8b6c8' : '#52637a';
    var line = dark ? '#1e293b' : '#dbe4ef';
    document.querySelectorAll(
      '.card,.adm-card,.dropdown-menu,.settings-panel,.adm-mode,table,.adm-table'
    ).forEach(function (el) {
      important(el, 'background-color', surface);
      important(el, 'color', ink);
      important(el, 'border-color', line);
    });
    document.querySelectorAll('input,select,textarea').forEach(function (el) {
      if (el.type === 'checkbox' || el.type === 'radio' || el.type === 'hidden') return;
      important(el, 'background-color', dark ? '#0b1220' : '#ffffff');
      important(el, 'color', ink);
      important(el, 'border-color', line);
    });
    document.querySelectorAll('.btn-ghost').forEach(function (el) {
      important(el, 'background-color', dark ? '#0b1e33' : '#eef6fd');
      important(el, 'color', ink);
      important(el, 'border-color', line);
    });
    document.querySelectorAll('th,.th').forEach(function (el) {
      important(el, 'background-color', dark ? '#0b1e33' : '#eef6fd');
      important(el, 'color', muted);
      important(el, 'border-color', line);
    });
    document.querySelectorAll('td,.td').forEach(function (el) {
      important(el, 'color', ink);
      important(el, 'border-color', line);
    });
    /* Slate/dark: text utilities get the matching ink/muted colour inline. */
    document.querySelectorAll(
      '.text-slate-700,.text-slate-800,.text-slate-900'
    ).forEach(function (el) { important(el, 'color', ink); });
    document.querySelectorAll(
      '.text-slate-400,.text-slate-500,.text-slate-600'
    ).forEach(function (el) { important(el, 'color', muted); });

    var button = byId('themeToggle');
    if (button) {
      button.setAttribute('aria-pressed', dark ? 'true' : 'false');
      var moon = button.querySelector('.adm-icon-moon');
      var sun = button.querySelector('.adm-icon-sun');
      if (moon) moon.style.display = dark ? 'none' : 'block';
      if (sun) sun.style.display = dark ? 'block' : 'none';
    }
    if (body) void body.offsetHeight;

    if (!persist) return;
    var theme = dark ? 'dark' : 'light';
    try { localStorage.setItem('theme', theme); } catch (e) {}
    try { document.cookie = 'theme=' + theme + ';path=/;max-age=31536000;SameSite=Lax'; } catch (e) {}
    try {
      var url = body.getAttribute('data-theme-url');
      var csrf = body.getAttribute('data-csrf-token');
      if (url && window.fetch) {
        fetch(url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf || '', 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({ theme: theme })
        }).catch(function () {});
      }
    } catch (e) {}
  }

  function applySidebar(open) {
    var desktop = isDesktop();
    var sidebar = byId('sidebar');
    var overlay = byId('sidebarOverlay');
    var wrap = document.querySelector('.adm-main-wrap');
    var button = byId('sidebarToggle');
    sidebarOpen = !!open;

    document.body.classList.toggle('adm-sidebar-open', sidebarOpen);
    document.body.classList.toggle('adm-collapsed', desktop && !sidebarOpen);
    if (sidebar) {
      sidebar.classList.toggle('open', sidebarOpen);
      important(sidebar, 'transform', sidebarOpen ? 'translateX(0)' : 'translateX(-105%)');
      important(sidebar, 'visibility', sidebarOpen ? 'visible' : 'hidden');
      important(sidebar, 'z-index', '95');
      important(sidebar, 'transition', 'transform .3s ease, visibility .3s ease');
    }
    if (overlay) {
      var showOverlay = sidebarOpen && !desktop;
      overlay.classList.toggle('show', showOverlay);
      important(overlay, 'display', showOverlay ? 'block' : 'none');
      important(overlay, 'opacity', showOverlay ? '1' : '0');
      important(overlay, 'pointer-events', showOverlay ? 'auto' : 'none');
      important(overlay, 'z-index', '94');
    }
    if (wrap) {
      important(wrap, 'padding-left', desktop && sidebarOpen ? '264px' : '0px');
      important(wrap, 'transition', 'padding-left .3s ease');
    }
    important(document.body, 'overflow', sidebarOpen && !desktop ? 'hidden' : '');
    if (button) button.setAttribute('aria-expanded', sidebarOpen ? 'true' : 'false');
  }

  function closeDropdowns(except) {
    document.querySelectorAll('.dropdown-menu').forEach(function (menu) {
      if (menu === except) return;
      menu.classList.remove('open');
      important(menu, 'display', 'none');
    });
    document.querySelectorAll('[data-adm-action="dropdown"]').forEach(function (button) {
      if (!except || button.getAttribute('data-adm-target') !== except.id) {
        button.setAttribute('aria-expanded', 'false');
      }
    });
  }

  function toggleDropdown(button) {
    var menu = byId(button.getAttribute('data-adm-target'));
    if (!menu) return;
    var open = !menu.classList.contains('open');
    closeDropdowns(menu);
    menu.classList.toggle('open', open);
    important(menu, 'display', open ? 'block' : 'none');
    important(menu, 'z-index', '100');
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  function toggleGroup(button) {
    var box = button.nextElementSibling;
    if (!box) return;
    var collapsed = !box.classList.contains('collapsed');
    box.classList.toggle('collapsed', collapsed);
    button.classList.toggle('collapsed', collapsed);
    important(box, 'display', collapsed ? 'none' : 'block');
    button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
  }

  function onAdmChromeClick(event) {
    var target = event.target;
    var button = target && target.closest ? target.closest('[data-adm-action]') : null;

    if (!button) {
      if (!target || !target.closest || !target.closest('.dropdown-menu')) closeDropdowns(null);
      return;
    }

    var action = button.getAttribute('data-adm-action');
    var key = action + ':' + (button.getAttribute('data-adm-target') || button.id || button.textContent || '');
    event.preventDefault();
    event.stopPropagation();
    if (!once(key)) return;

    if (action === 'sidebar-toggle') applySidebar(!sidebarOpen);
    else if (action === 'sidebar-close') applySidebar(false);
    else if (action === 'theme-toggle') {
      applyTheme(!document.documentElement.classList.contains('dark'), true);
    } else if (action === 'dropdown') toggleDropdown(button);
    else if (action === 'group-toggle') toggleGroup(button);
  }

  document.addEventListener('click', onAdmChromeClick);
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    closeDropdowns(null);
    if (!isDesktop()) applySidebar(false);
  });
  window.addEventListener('resize', function () {
    var desktop = isDesktop();
    if (desktop === wasDesktop) return;
    wasDesktop = desktop;
    applySidebar(desktop);
  });

  /* Init from the single source of truth (cookie, then localStorage, then
     the server-rendered class) so reload can never flip the icon while
     the visual theme stays behind. */
  var initialTheme = null;
  try {
    initialTheme = (document.cookie.match(/(?:^|; )theme=(dark|light)/) || [])[1]
      || localStorage.getItem('theme');
  } catch (e) {}
  applyTheme(initialTheme
    ? initialTheme === 'dark'
    : document.documentElement.classList.contains('dark'), false);
  applySidebar(sidebarOpen);
  closeDropdowns(null);

  /* Exposed only for diagnostics/tests; buttons do not call these directly. */
  window.__admChrome = {
    applyTheme: applyTheme,
    applySidebar: applySidebar,
    isSidebarOpen: function () { return sidebarOpen; }
  };
})();
</script>
