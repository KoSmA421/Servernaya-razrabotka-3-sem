<template>

    <!-- Уведомление отображается только при получении статьи -->
    <div v-if="article !== null"
         class="news-notification"
         role="alert">

        <!-- Кнопка закрытия уведомления -->
        <button class="close-button"
                @click="article = null"
                aria-label="Закрыть уведомление">

            ×

        </button>

        <strong>Добавлена новая статья!</strong>

        <p>
            <a :href="article.url">
                {{ article.name }}
            </a>
        </p>

    </div>

</template>

<script>

export default {

    // Данные Vue-компонента
    data() {
        return {
            article: null
        };
    },

    // Метод вызывается при создании компонента
    created() {

        // Подписываемся на канал test и слушаем событие
        window.Echo.channel('test')
            .listen('NewArticleEvent', (event) => {

                // Выводим полученные данные в консоль
                console.log(event);

                // Сохраняем полученную статью
                this.article = event.article;

            });

    },

    // Отписываемся от канала при удалении компонента
    beforeUnmount() {
        window.Echo.leave('test');
    }

};

</script>

<style scoped>

.news-notification {
    position: fixed;
    top: 75px;
    right: 20px;
    background-color: #e3f0ff;
    border: 1px solid #90b8df;
    color: #174a80;
    padding: 20px;
    padding-right: 40px;
    border-radius: 6px;
    max-width: 300px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 9999;
}

.news-notification a {
    color: #174a80;
    font-weight: bold;
}

.close-button {
    position: absolute;
    top: 5px;
    right: 10px;
    background: none;
    border: none;
    color: #174a80;
    font-size: 24px;
    cursor: pointer;
}

</style>