import { createRouter, createWebHistory } from 'vue-router'
import FormView from '@/views/FormView.vue'
import SuccessView from '@/views/SuccessView.vue'

const routes = [
    {
        path: '/form/:id',
        name: 'FormView',
        component: FormView,
    },
    {
        path: '/success',
        name: 'SuccessView',
        component: SuccessView,
    }
]

export default createRouter({
    history: createWebHistory(),
    routes,
})