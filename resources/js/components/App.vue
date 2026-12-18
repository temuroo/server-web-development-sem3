<template>
    <div v-if="article" class="success" role="alert">
        Добавлена новая статья <strong><a :href="`/article/${article.id}`">{{ article.name }}</a></strong>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        window.Echo?.channel('test').listen('NewArticleEvent', (event) => {
            this.article = event.article;
        });
    },
    beforeUnmount() {
        window.Echo?.leaveChannel('test');
    }
};
</script>
