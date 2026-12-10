import { createRouter, createWebHistory } from 'vue-router';
import { authStore } from '../services/api';

import HomeView from '../views/HomeView.vue';
import EventDetailView from '../views/EventDetailView.vue';
import TicketsView from '../views/TicketsView.vue';
import HostEventView from '../views/HostEventView.vue';
import OrganizerView from '../views/OrganizerView.vue';
import ScannerView from '../views/ScannerView.vue';
import LoginView from '../views/auth/LoginView.vue';
import RegisterView from '../views/auth/RegisterView.vue';
import ForgotPasswordView from '../views/auth/ForgotPasswordView.vue';
import ResetPasswordView from '../views/auth/ResetPasswordView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/events/:id', name: 'event-detail', component: EventDetailView },
    { path: '/login', name: 'login', component: LoginView, meta: { layout: 'auth' } },
    { path: '/register', name: 'register', component: RegisterView, meta: { layout: 'auth' } },
    { path: '/forgot-password', name: 'forgot-password', component: ForgotPasswordView, meta: { layout: 'auth' } },
    { path: '/reset-password/:token?', name: 'reset-password', component: ResetPasswordView, meta: { layout: 'auth' } },
    { path: '/tickets', name: 'tickets', component: TicketsView, meta: { requiresAuth: true } },
    { path: '/host-event', name: 'host-event', component: HostEventView, meta: { requiresAuth: true } },
    { path: '/organizer', name: 'organizer', component: OrganizerView, meta: { requiresAuth: true, roles: ['organizer'] } },
    { path: '/scanner', name: 'scanner', component: ScannerView, meta: { requiresAuth: true, roles: ['staff', 'organizer'] } },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach((to) => {
    if (to.meta.requiresAuth && (!authStore.token || !authStore.user)) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }
    if (to.meta.roles && authStore.user && !to.meta.roles.includes(authStore.user.role)) {
        return { name: 'home' };
    }
});

export default router;
