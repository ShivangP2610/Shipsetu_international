import './bootstrap';
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

// Import EasyDataTable globally
import EasyDataTable from 'vue3-easy-data-table';
import 'vue3-easy-data-table/dist/style.css';

// npm run dev
// require('bootstrap-notify')// 👇 Import Bootstrap and jQuery (needed for bootstrap-notify)
// import 'bootstrap/dist/css/bootstrap.min.css'
// import 'bootstrap'
import 'bootstrap-notify'
import '@fortawesome/fontawesome-free/css/all.min.css';


// axios.defaults.baseURL = 'https://fast2door.ottaboxtechnologies.com/api/'
// axios.defaults.baseURL = 'https://findropcapital.in/api/'
axios.defaults.baseURL = 'http://127.0.0.1:8000/api/'

const app = createApp(App)
app.use(router)
app.component('EasyDataTable', EasyDataTable)
app.mount('#app')




