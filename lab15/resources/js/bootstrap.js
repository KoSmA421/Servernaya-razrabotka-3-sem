/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Подключаем библиотеку Pusher
window.Pusher = Pusher;

// Настраиваем получение событий через Laravel Echo
window.Echo = new Echo({
    broadcaster: 'pusher',

    // Получаем публичный ключ из файла окружения
    key: import.meta.env.VITE_PUSHER_APP_KEY,

    // Указываем регион сервера Pusher
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,

    // Используем защищённое соединение
    forceTLS: true,
});
