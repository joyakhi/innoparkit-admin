<script>
/* Blog pages only: scroll DOWN hides the top company header and leaves
   ONLY the lower "InnoPark News" bar sticky at top:0. Scroll UP brings
   the top header back. Same behaviour at every viewport width. */
(function () {
  'use strict';
  if (window.__ipBlogScrollReady) return;

  var blogNav = document.querySelector('.ipb-nav');
  var header = document.querySelector('.ip-header');
  if (!blogNav || !header) return;
  window.__ipBlogScrollReady = true;
  document.body.classList.add('has-blog-nav');

  var headerHeight = 65;
  var hidden = false;
  var lastY = Math.max(0, window.scrollY || document.documentElement.scrollTop || 0);
  var downDistance = 0;
  var upDistance = 0;
  var ticking = false;

  function important(el, property, value) {
    if (el && el.style && el.style.setProperty) el.style.setProperty(property, value, 'important');
  }

  function measureHeader() {
    var bar = header.querySelector('.ip-header-in');
    headerHeight = (bar && bar.offsetHeight ? bar.offsetHeight : 64) + 1;
    document.documentElement.style.setProperty('--ip-header-h', headerHeight + 'px');
    applyState(hidden);
  }

  function applyState(nextHidden) {
    hidden = !!nextHidden;
    document.documentElement.classList.toggle('ip-header-hidden', hidden);

    /* Inline fallback guarantees the visual result even if a stylesheet
       is stale or a sticky/top rule loses specificity. */
    important(header, 'position', 'fixed');
    important(header, 'top', '0');
    important(header, 'transform', hidden ? 'translateY(-100%)' : 'translateY(0)');
    important(header, 'visibility', hidden ? 'hidden' : 'visible');
    important(header, 'pointer-events', hidden ? 'none' : 'auto');
    important(header, 'transition', 'transform .35s ease, visibility .35s ease');
    important(header, 'z-index', '60');

    important(blogNav, 'position', 'sticky');
    important(blogNav, 'display', 'block');
    important(blogNav, 'visibility', 'visible');
    important(blogNav, 'transform', 'none');
    important(blogNav, 'opacity', '1');
    important(blogNav, 'top', hidden ? '0px' : headerHeight + 'px');
    important(blogNav, 'transition', 'top .35s ease');
    important(blogNav, 'z-index', '55');
  }

  function onScroll() {
    ticking = false;
    var y = Math.max(0, window.scrollY || document.documentElement.scrollTop || 0);
    var delta = y - lastY;
    lastY = y;

    var menuOpen = document.querySelector('.ip-mobile-menu.open,.ip-user.open');
    if (menuOpen || y <= 80) {
      downDistance = 0;
      upDistance = 0;
      if (hidden) applyState(false);
      return;
    }

    if (delta > 0) {
      downDistance += delta;
      upDistance = 0;
      if (!hidden && y > 120 && downDistance >= 24) {
        applyState(true);
        downDistance = 0;
      }
    } else if (delta < 0) {
      upDistance += -delta;
      downDistance = 0;
      if (hidden && upDistance >= 16) {
        applyState(false);
        upDistance = 0;
      }
    }
  }

  measureHeader();
  window.addEventListener('resize', measureHeader, { passive: true });
  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(onScroll);
    }
  }, { passive: true });

  /* Diagnostics/tests only; page controls do not call this directly. */
  window.__ipBlogScroll = {
    isHeaderHidden: function () { return hidden; },
    applyState: applyState
  };
})();
</script>
