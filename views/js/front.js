/**
 * Design Cart Utilities — Front scripts
 *
 * @author    Paweł Nosko
 * @company   Design Cart
 * @website   https://www.designcart.pl
 */
(function () {
  'use strict';

  /* ─── TABS ─── */
  function initTabs(root) {
    var buttons = root.querySelectorAll('.dc-ut-tab-btn');
    var panels = root.querySelectorAll('.dc-ut-tab-panel');
    if (!buttons.length) return;

    buttons.forEach(function (btn, i) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-selected', 'false');
        });
        panels.forEach(function (p) { p.hidden = true; });

        btn.classList.add('is-active');
        btn.setAttribute('aria-selected', 'true');
        if (panels[i]) panels[i].hidden = false;
      });
    });
  }

  /* ─── ACCORDION ─── */
  function initAccordion(root) {
    var singleOpen = root.getAttribute('data-dc-ut-single-open') === '1';
    var items = root.querySelectorAll('.dc-ut-accordion-item');

    items.forEach(function (item) {
      var header = item.querySelector('.dc-ut-accordion-header');
      if (!header) return;

      header.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');

        if (isOpen) {
          item.classList.remove('is-open');
          header.setAttribute('aria-expanded', 'false');
          return;
        }

        if (singleOpen) {
          items.forEach(function (other) {
            other.classList.remove('is-open');
            var h = other.querySelector('.dc-ut-accordion-header');
            if (h) h.setAttribute('aria-expanded', 'false');
          });
        }

        item.classList.add('is-open');
        header.setAttribute('aria-expanded', 'true');
      });
    });
  }

  /* ─── DOCS ACCORDION (admin) ─── */
  function initDocsAccordion(root) {
    var items = root.querySelectorAll('.dc-ut-docs-item');
    items.forEach(function (item) {
      var header = item.querySelector('.dc-ut-docs-header');
      if (!header) return;
      header.addEventListener('click', function () {
        var body = item.querySelector('.dc-ut-docs-body');
        var isOpen = item.classList.contains('is-open');
        item.classList.toggle('is-open');
        header.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
      });
    });
  }

  /* ─── INIT ─── */
  function init() {
    document.querySelectorAll('.dc-ut-tab').forEach(initTabs);
    document.querySelectorAll('.dc-ut-accordion').forEach(initAccordion);
    document.querySelectorAll('[data-dc-docs-accordion]').forEach(initDocsAccordion);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
