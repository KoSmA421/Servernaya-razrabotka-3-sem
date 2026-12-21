import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [

        // Подключаем поддержку Vue-компонентов
        vue(),

        // Указываем файлы для сборки проекта
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],

            refresh: true,
        }),
    ],
});