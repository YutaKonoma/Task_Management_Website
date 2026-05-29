import { createRouter, createWebHistory } from 'vue-router';

import MainLayout from '../views/layouts/Layout.vue'
import Login from '../views/Login.vue';
import Project from '../views/ProjectList.vue';
import ProjectDetail from '../views/ProjectDetail.vue';
import Task from '../views/Task.vue';
import TaskDetail from '../views/TaskDetail.vue';
import CreateTask from '../views/TaskCreate.vue';
import TeamEdit from '../views/TeamEdit.vue';
import CreateUser from '../views/UserCreate.vue';
import editUser from '../views/UserEdit.vue';
import Dashboard from '../views/Dashboard.vue';

const routes = [

  {　path: '/',　component: MainLayout, children: [
    { path: '', name: 'Dashboard', component: Dashboard },

    { path: '/projects', name: 'Project', component: Project, meta: { requiresAuth: true } },

    { path: '/projects/:id', name: 'ProjectDetail', component: ProjectDetail },

    { path: '/projects/:projectId/tasks', name: 'Task', component: Task },

    { path: '/projects/:projectId/tasks/create', name: 'CreateTask', component: CreateTask },

    { path: '/projects/:projectId/tasks/:id', name: 'TaskDetail', component: TaskDetail, props: true},

    { path: '/users/edit', name: 'editUser', component: editUser },

    { path: '/team', name: 'TeamEdit', component: TeamEdit },
  ]
  },

  { path: '/login', name: 'Login', component: Login },

  { path: '/users/create', name: 'CreateUser', component: CreateUser },
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to, from, next) => {
  const token = !!localStorage.getItem('token');

  if (to.meta.requiresAuth && !token) {
    if (!token) {

      next('/login');
    } else {
      next();
    }
  } else {

    next();
  }
});

export default router;
