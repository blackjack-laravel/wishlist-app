import { createRouter, createWebHistory } from 'vue-router';
import HomePage from '../pages/HomePage.vue';
import LoginPage from '../pages/LoginPage.vue';
import RegisterPage from '../pages/RegisterPage.vue';
import DashboardPage from '../pages/DashboardPage.vue';
import WishlistPage from '../pages/WishlistPage.vue';
import PublicWishlistPage from '../pages/PublicWishlistPage.vue';
import { getUser } from '../auth';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', name: 'home', component: HomePage },
        { path: '/login', name: 'login', component: LoginPage, meta: { guestOnly: true } },
        { path: '/register', name: 'register', component: RegisterPage, meta: { guestOnly: true } },
        { path: '/dashboard', name: 'dashboard', component: DashboardPage, meta: { requiresAuth: true } },
        { path: '/wishlists/:id', name: 'wishlist', component: WishlistPage, meta: { requiresAuth: true } },
        { path: '/shared/:token', name: 'shared-wishlist', component: PublicWishlistPage },
    ],
});

router.beforeEach(async (to) => {
    const user = await getUser();

    if (to.meta.requiresAuth && !user) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.guestOnly && user) {
        return { name: 'dashboard' };
    }
});

export default router;
