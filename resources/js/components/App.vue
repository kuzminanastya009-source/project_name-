<template>
    <!-- лаба 11: всплывающее уведомление, видно только когда пришли данные о новой статье -->
    <div v-if="article != null" class="new-article-alert" role="alert">
        Добавлена новая статья
        <strong><a :href="`/articles/${article.id}`">{{ article.name }}</a></strong>
        <button type="button" @click="article = null">×</button>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        // лаба 11: слушаем канал 'test' и событие NewArticleEvent (Laravel Echo)
        window.Echo.channel('test').listen('NewArticleEvent', (data) => {
            console.log(data);
            this.article = data.article; // ключ 'article' из broadcastWith()
            // alert('Добавлена новая статья!');
        });
    },
};
</script>

<style>
.new-article-alert {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
    max-width: 350px;
    padding: 15px 35px 15px 15px;
    background: #cfe2ff;
    color: #084298;
    border: 1px solid #b6d4fe;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}
.new-article-alert a { color: #084298; }
.new-article-alert button {
    position: absolute;
    top: 5px;
    right: 8px;
    border: none;
    background: none;
    font-size: 20px;
    cursor: pointer;
}
</style>
