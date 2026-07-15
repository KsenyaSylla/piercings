// js/router.js
const router = {
  routes: {
    '/': 'home',
    '/about': 'about',
    '/contacts': 'contacts'
    // можете добавить больше страниц
  },

  init() {
    this.handleRoute();
    window.addEventListener('hashchange', () => this.handleRoute());
  },

  handleRoute() {
    // Получаем путь из URL, без #
    const hash = window.location.hash.slice(1) || '/';
    const page = this.routes[hash] || 'home'; // default: home

    // Очищаем контейнер и загружаем контент
    const app = document.getElementById('app');
    app.innerHTML = '';

    // Пример: загрузка содержимого из других HTML-файлов
    fetch(`pages/${page}.html`)
      .then(res => res.text())
      .then(html => {
        app.innerHTML = html;
        this.loadStyles(page); // опционально: подгружаем нужные CSS
        this.runScripts(page); // опционально: скрипты на странице
      })
      .catch(() => {
        app.innerHTML = '<h1>404 — Страница не найдена</h1>';
      });
  },

  loadStyles(page) {
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = `css/${page}.css`;
    document.head.appendChild(link);
  },

  runScripts(page) {
    const script = document.createElement('script');
    script.src = `js/${page}.js`;
    document.body.appendChild(script);
  }
};