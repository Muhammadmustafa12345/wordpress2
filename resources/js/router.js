import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "@/stores/authStore";

const routes = [
    {
        path: "/",
        component: () => import("./Pages/Home.vue"),
        meta: { requiresAuth: false },
    },
    {
        path: "/login",
        component: () => import("./Pages/auth/Login.vue"),
        meta: { requiresGuest: true },
    },
    {
        path: "/register",
        component: () => import("./Pages/auth/Register.vue"),
        meta: { requiresGuest: true },
    },
    {
        path: "/forgot-password",
        component: () => import("./Pages/auth/ForgotPassword.vue"),
        meta: { requiresGuest: true },
    },
    {
        path: "/reset-password",
        component: () => import("./Pages/auth/ResetPassword.vue"),
        meta: { requiresGuest: true },
    },
    {
        path: "/dashboard",
        component: () => import("@/Pages/Dashboard.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/test",
        component: () => import("@/Pages/Test.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/dynamiccomponent",
        component: () => import("@/Pages/DynamicComponent.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/componentsdb",
        component: () => import("@/Pages/Componentsdb.vue"),
        meta: { requiresAuth: true },
    },
    // {
    //     path: "/Formdata",
    //     component: () => import("@/Pages/Formdata.vue"),
    //     meta: { requiresAuth: true },
    // },
    {
        path: "/tableinfo",
        component: () => import("@/Pages/Tableinfo.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: "/builder",
        component: () => import("@/Pages/Builder.vue"),
        meta: { requiresAuth: true },
    },
    {
        path: '/preview',
        name: 'Preview',
        component: () => import('@/Pages/Preview.vue'),
      },
      {
        path: '/export',
        name: 'Export',
        component: () => import('@/Pages/Export.vue'),
        meta: { requiresAuth: true },
      },
      {
        path: '/forms',
        name: 'FormsList',
        component: () => import('@/Pages/FormsList.vue'),
      },
      {
        path: '/forms/:id',
        name: 'FormPreview',
        component: () => import('@/Pages/FormPreview.vue'),
      },
      {
        path: '/builder-new',
        name: 'Buildernew',
        component: () => import('@/Pages/Buildernew.vue'),
      },
      {
        path: '/index-page',
        // name: 'FormPreview1',
        component: () => import('@/Pages/Indexpage.vue'),
      },
      {
        path: '/pages-create',
        // name: 'FormPreview',
        component: () => import('@/Pages/PagesCreate.vue'),
      },

      {
        path: '/:slug',
        name: 'Page',
        component: () => import('@/Pages/PageView.vue'),
        meta: { requiresAuth: false },
      },
      {
        path: '/:business/:slug',
        name: 'Pageview',
        component: () => import('@/Pages/PageView.vue'),
        meta: { requiresAuth: false },
      },
      {
        path: '/page/singlepage',
        name: 'SinglePage',
        component: () => import('@/Pages/SingelPage.vue')
      },
      {
        path: '/add-to-cart',
        name: 'addtocart',
        component: () => import('@/Pages/AddToCart.vue')
      },
      {
        path: '/Checkout',
        name: 'Checkout',
        component: () => import('@/Pages/Checkout.vue')
      },
      {
        path: '/form-edit/:id',
        name: 'EditForm',
        component: () => import('@/Pages/EditForm.vue'),
        meta: { requiresAuth: true },
      },
      {
        path: '/business-information',
        name: 'BusinessInformation',
        component: () => import('@/Pages/BusinessInformation.vue'),
        
      },
      {
        path: '/pdf',
        name: 'Pdf',
        component: () => import('@/Pages/Pdf.vue'),
        
      },
      
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    // For routes that don't require auth
    if (!to.meta.requiresAuth && !to.meta.requiresGuest) {
        next();
        return;
    }

    // Check authentication state
    const isAuthenticated = await authStore.checkAuth();

    // Redirect unauthenticated users trying to access protected routes
    if (to.meta.requiresAuth && !isAuthenticated) {
        next({ path: "/login", query: { redirect: to.fullPath } });
        return;
    }

    // Redirect authenticated users away from guest-only routes
    if (to.meta.requiresGuest && isAuthenticated) {
        next({ path: "/dashboard" });
        return;
    }

    // Role-based access control
    if (to.meta.requiredRole) {
        if (authStore.user?.role !== to.meta.requiredRole) {
            next({ path: "/unauthorized" });
            return;
        }
    }

    next();
});

export default router;
