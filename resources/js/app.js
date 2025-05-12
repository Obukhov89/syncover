import './bootstrap';
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate' 
import App from './App.vue'
import router from "./router";

// 3. Сначала создаём Pinia
const pinia = createPinia()
// 4. Подключаем плагин ДО использования в приложении
pinia.use(piniaPluginPersistedstate)

const app = createApp(App)

// 5. Порядок подключения важен!
app.use(pinia)
app.use(router)

app.mount("#app")