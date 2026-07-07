import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

// Layouts
import UserLayout from '../layouts/UserLayout.vue';
import SellerLayout from '../layouts/SellerLayout.vue';

// User Pages
import Home from '../pages/user/Home.vue';
import MenuDetail from '../pages/user/MenuDetail.vue';
import Cart from '../pages/user/Cart.vue';
import History from '../pages/user/History.vue';

// Seller Pages
import Login from '../pages/seller/Login.vue';
import Dashboard from '../pages/seller/Dashboard.vue';
import OrderList from '../pages/seller/OrderList.vue';
import OrderDetail from '../pages/seller/OrderDetail.vue';
import Profit from '../pages/seller/Profit.vue';

const routes = [
    {
        path: '/',
        component: UserLayout,
        children: [
            { path: '', name: 'Home', component: Home },
            { path: 'menu/:id', name: 'MenuDetail', component: MenuDetail },
            { path: 'cart', name: 'Cart', component: Cart },
            { path: 'history', name: 'History', component: History },
        ]
    },
    {
        path: '/login',
        name: 'SellerLogin',
        component: Login
    },
    {
        path: '/seller',
        component: SellerLayout,
        meta: { requiresAuth: true },
        children: [
            { path: 'dashboard', name: 'SellerDashboard', component: Dashboard },
            { path: 'orders', name: 'SellerOrderList', component: OrderList },
            { path: 'orders/:id', name: 'SellerOrderDetail', component: OrderDetail },
            { path: 'profit', name: 'SellerProfit', component: Profit },
            { path: 'menus', name: 'SellerMenuList', component: () => import('../pages/seller/MenuList.vue') },
        ]
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from) => {
    const authStore = useAuthStore();
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        return { name: 'SellerLogin' };
    } else if (to.name === 'SellerLogin' && authStore.isAuthenticated) {
        return { name: 'SellerDashboard' };
    }
    return true;
});

export default router;
