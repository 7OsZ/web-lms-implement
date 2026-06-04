import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  scrollBehavior: () => ({ top: 0 }),
  routes: [
    // Auth
    {
      path: '/login',
      name: 'login',
      component: () => import('@/pages/auth/LoginPage.vue'),
      meta: { guest: true },
    },

    // App
    {
      path: '/',
      name: 'explorer',
      component: () => import('@/pages/explorer/ExplorerPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/books/:slug',
      name: 'book-detail',
      component: () => import('@/pages/books/BookDetailPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/search',
      name: 'search',
      component: () => import('@/pages/books/SearchPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/my-borrowings',
      name: 'my-borrowings',
      component: () => import('@/pages/borrowings/MyBorrowingsPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/wishlist',
      name: 'wishlist',
      component: () => import('@/pages/wishlist/WishlistPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/fines',
      name: 'fines',
      component: () => import('@/pages/fines/FinesPage.vue'),
      meta: { requiresAuth: true },
    },

    // Catch-all
    {
      path: '/:pathMatch(.*)*',
      redirect: '/',
    },
  ],
})

router.beforeEach((to, _from, next) => {
  const isAuthenticated = !!localStorage.getItem('token')

  if (to.meta.requiresAuth && !isAuthenticated) {
    return next({ name: 'login' })
  }

  if (to.meta.guest && isAuthenticated) {
    return next({ name: 'explorer' })
  }

  next()
})

export default router
