import './bootstrap';

import { createApp } from 'vue';
import App from './components/App.vue';

// Создаём экземпляр Vue-приложения
const app = createApp(App);

// Подключаем приложение к HTML-элементу
app.mount('#app');
