import './bootstrap';

// лаба 11: подключаем Vue и монтируем компонент App в <div id="app"> на макете
import { createApp } from 'vue';
import App from './components/App.vue';

const app = createApp(App);

app.mount('#app');
