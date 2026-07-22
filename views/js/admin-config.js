/**
 * Design Cart Utilities — Admin config scripts
 *
 * @author    Paweł Nosko
 * @company   Design Cart
 * @website   https://www.designcart.pl
 */
(function () {
  'use strict';

  function initDocsAccordion() {
    var items = document.querySelectorAll('.dc-ut-docs-item');
    items.forEach(function (item) {
      var header = item.querySelector('.dc-ut-docs-header');
      if (!header) return;
      header.addEventListener('click', function () {
        item.classList.toggle('is-open');
        var expanded = item.classList.contains('is-open');
        header.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDocsAccordion);
  } else {
    initDocsAccordion();
  }
})();
