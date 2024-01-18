import { createRouter, createWebHistory } from '@ionic/vue-router';
import TabsPage from '../views/TabsPage.vue'

const routes = [
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    component: () => import('@/views/Login.vue')
  },
  {
    path: '/groepenoverzicht',
    component: () => import('@/views/GroepenOverzicht.vue')
  },
  {
    path: '/tabs/',
    component: TabsPage,
    children: [
      {
        path: '',
        redirect: '/tabs/creategroup'
      },
      {
        path: 'creategroup',
        component: () => import('@/views/CreateGroupPage.vue')
      },
      {
        path: 'groepenoverzicht',
        component: () => import('@/views/GroepenOverzicht.vue')
      },
      {
        path: 'taken',
        component: () => import('@/views/Taken.vue')
      },
      {
        path: 'gemaaktetakenoverzicht',
        component: () => import('@/views/GemaakteTakenOverzicht.vue')
      },
      {
        path: 'userinfo',
        component: () => import('@/views/UserInfo.vue')
      }
    ]
  }
] 

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

export default router
