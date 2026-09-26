document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  const catalog = document.querySelector('.product-catalog');
  if (catalog) {
    const viewInputs = document.querySelectorAll('.products-view-switch input[name="view"]');

    viewInputs.forEach(function (input) {
      input.addEventListener('change', function () {
        const nextView = this.value === 'list' ? 'list' : 'card';
        catalog.classList.remove('product-catalog--card', 'product-catalog--list');
        catalog.classList.add('product-catalog--' + nextView);
      });
    });
  }
});
