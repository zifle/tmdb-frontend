import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/movies',
      name: 'movieOverview',
      component: () => import('../views/Movies/Overview.vue'),
    },
    {
      path: '/movies/:id',
      name: 'showMovie',
      component: () => import('../views/Movies/Show.vue'),
    },
    {
      path: '/tv',
      name: 'tvOverview',
      component: () => import('../views/Tv/Overview.vue'),
    },
    {
      path: '/tv/:id',
      name: 'showTv',
      component: () => import('../views/Tv/Show.vue'),
    },
    {
      path: '/watchlist',
      name: 'watchlistOverview',
      component: () => import('../views/Watchlist/Overview.vue'),
    },
  ],
})

export default router
