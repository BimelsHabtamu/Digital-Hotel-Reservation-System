import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

// ── Route definitions ─────────────────────────────────────────────────────────
const routes = [
  // Public
  {
    path: '/',
    name: 'home',
    component: () => import('../views/HomeView.vue'),
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('../views/LoginView.vue'),
    meta: { guestOnly: true },   // redirect logged-in users away
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('../views/RegisterView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/forgot-password',
    name: 'forgot-password',
    component: () => import('../views/ForgotPasswordView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/reset-password',
    name: 'reset-password',
    component: () => import('../views/ResetPasswordView.vue'),
    meta: { guestOnly: true },
  },
  {
    path: '/auth/google/callback',
    name: 'google-callback',
    component: () => import('../views/GoogleCallbackView.vue'),
  },
  {
    path: '/about',
    name: 'about',
    component: () => import('../views/AboutView.vue'),
  },
  {
    path: '/contact',
    name: 'contact',
    component: () => import('../views/ContactView.vue'),
  },
  {
    path: '/rooms',
    name: 'rooms',
    component: () => import('../views/RoomsView.vue'),
  },
  {
    path: '/rooms/:id',
    name: 'room-detail',
    component: () => import('../views/RoomDetailView.vue'),
  },

  {
    path: '/payment/chapa/callback',
    name: 'chapa-callback',
    component: () => import('../views/ChapaCallbackView.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/bookings',
    name: 'my-bookings',
    component: () => import('../views/BookingsView.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/bookings/:id',
    name: 'booking-detail',
    component: () => import('../views/BookingDetailView.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/profile',
    name: 'profile',
    component: () => import('../views/ProfileView.vue'),
    meta: { requiresAuth: true },
  },

  // Receptionist shortcut — redirects into the shared admin panel
  {
    path: '/receptionist',
    name: 'receptionist',
    redirect: '/admin/bookings',
    meta: { requiresAuth: true, requiresStaff: true },
  },

  // Admin / Staff panel — shared layout with role-aware sidebar
  {
    path: '/admin',
    name: 'admin',
    component: () => import('../views/admin/AdminDashboard.vue'),
    meta: { requiresAuth: true, requiresStaff: true },
    redirect: '/admin/bookings',
    children: [
      {
        path: 'rooms',
        name: 'admin-rooms',
        component: () => import('../views/admin/AdminRooms.vue'),
        // Both roles can view; create/edit/delete enforced inside component
      },
      {
        path: 'bookings',
        name: 'admin-bookings',
        component: () => import('../views/admin/AdminBookings.vue'),
      },
      {
        path: 'payments',
        name: 'admin-payments',
        component: () => import('../views/admin/AdminPayments.vue'),
      },
      {
        path: 'reviews',
        name: 'admin-reviews',
        component: () => import('../views/admin/AdminReviews.vue'),
      },
      {
        path: 'analytics',
        name: 'admin-analytics',
        component: () => import('../views/admin/AdminAnalytics.vue'),
        meta: { requiresAdmin: true },   // revenue data — admin only
      },
      {
        path: 'users',
        name: 'admin-users',
        component: () => import('../views/admin/AdminUsers.vue'),
        meta: { requiresAdmin: true },
      },
      {
        path: 'checkin',
        name: 'admin-checkin',
        component: () => import('../views/admin/QrScannerView.vue'),
      },
    ],
  },

  // 404 catch-all
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('../views/NotFoundView.vue'),
  },
]

// ── Router instance ───────────────────────────────────────────────────────────
const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),   // scroll to top on every navigation
})

// ── Global navigation guard ───────────────────────────────────────────────────
router.beforeEach((to, _from, next) => {
  const auth = useAuthStore()

  // 1. Guest-only pages (login/register) — redirect logged-in users home
  if (to.meta.guestOnly && auth.isLoggedIn) {
    return next({ name: 'home' })
  }

  // 2. Auth required — send to login, preserve intended destination
  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    return next({ name: 'login', query: { redirect: to.fullPath } })
  }

  // 3. Staff required (admin + receptionist)
  if (to.meta.requiresStaff && !auth.isStaff) {
    return next({ name: 'home' })
  }

  // 4. Admin-only pages — receptionists get redirected to their allowed area
  if (to.meta.requiresAdmin && !auth.isAdmin) {
    return next({ name: 'admin-bookings' })
  }

  next()
})

export default router
