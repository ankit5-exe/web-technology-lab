// Dark / light mode. The choice is remembered in localStorage.
(function () {
  var root = document.documentElement;
  if (localStorage.getItem('theme') === 'dark') root.classList.add('dark');

  document.addEventListener('DOMContentLoaded', function () {
    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'theme-toggle';

    function label() {
      button.textContent = root.classList.contains('dark') ? '☀️ Light' : '🌙 Dark';
    }

    button.addEventListener('click', function () {
      var dark = root.classList.toggle('dark');
      localStorage.setItem('theme', dark ? 'dark' : 'light');
      label();
    });

    label();
    document.querySelector('header').appendChild(button);
  });
})();
