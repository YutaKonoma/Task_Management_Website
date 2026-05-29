<script setup lang="ts">
import axios from 'axios'
import draggable from 'vuedraggable'
import { fetchDashboard } from '@/api/dashboard'
import { ref, reactive, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import type { Task } from './types/task'
import { TaskStatus,TaskPriority } from './types/task'

const router = useRouter();

interface project {
  id: number;
  name: string;
  description: string;
}

const user = ref<any>([]);
const teams = ref<any>([]);
const projects = ref<project[]>([]);
const tasks = ref<Task[]>([]);
const stats = ref<any>(null);
const tasksP1 = ref<Task[]>([]);
const tasksP2 = ref<Task[]>([]);
const tasksP3 = ref<Task[]>([]);

const fetchDashboardData = async () => {
  const token = localStorage.getItem('token');

  console.log(token);
  const res = await axios.get('http://localhost:80/api/dashboard', {
    headers: {
      Authorization: `Bearer ${token}`
    }
  });

  return res.data;
};

const logout = async () => {
  const token = localStorage.getItem('token');

  try {
    await axios.post('http://localhost:80/api/logout', {}, {
      headers: {
        Authorization: `Bearer ${token}`
      }
    });
  } catch (e) {
    console.error(e);
  }

  localStorage.removeItem('token');

  router.push('/login');
}

const goProject = (id: number) => {
  router.push(`/projects/${id}`);
}

const goTask = (projectId: number, id: number) => {
  router.push(`/projects/${projectId}/tasks/${id}`);
}

const grouped = computed(() => {
  const groups: Record<number, Task[]> = {}

  tasks.value.forEach(t => {
    if (!groups[t.priority]) groups[t.priority] = []
    groups[t.priority].push(t)
  })

  return groups
})

const onDragEnd = async () => {
  const token = localStorage.getItem('token')

  const all = [
    ...tasksP1.value.map(t => ({ ...t, priority: 0 })),
    ...tasksP2.value.map(t => ({ ...t, priority: 1 })),
    ...tasksP3.value.map(t => ({ ...t, priority: 2 })),
  ]

  try {
    await axios.post('http://localhost:80/api/dashboard/reorder', {
      tasks: all.map(t => ({
        id: t.id,
        priority: t.priority
      }))
    }, {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
  } catch (e) {
    console.error(e)
  }
}

const priorityClass = (priority: number) => {
  switch (priority) {
    case 3:
      return 'priority-high'
    case 2:
      return 'priority-medium'
    default:
      return 'priority-low'
  }
}

const priorityBadgeClass = (priority: number) => {
  switch (priority) {
    case 2:
      return 'badge-high'
    case 1:
      return 'badge-medium'
    default:
      return 'badge-low'
  }
}

const statusBadgeClass = (status: number) => {
  switch (status) {
    case 1:
      return 'badge-progress'

    case 2:
      return 'badge-pending'

    case 3:
      return 'badge-completed'

    default:
      return 'badge-incomplete'
  }
}

onMounted(async () => {
  const data = await fetchDashboardData();

  user.value = data.user;
  teams.value = data.teams;
  tasks.value = data.tasks;
  stats.value = data.stats;
  projects.value = data.projects;
  tasksP1.value = tasks.value.filter(t => t.priority === 0);
  tasksP2.value = tasks.value.filter(t => t.priority === 1);
  tasksP3.value = tasks.value.filter(t => t.priority === 2);
});
</script>

<template>
  <div class="container">
    <h1 class="title">ダッシュボード</h1>

    <div class="task-list">
      <h2>所属チーム一覧</h2>
      <ul v-if="teams.length">
        <li v-for="team in teams" :key="team.id" class="task-item">{{ team.name }}</li>
      </ul>

      <p v-else>
        所属チームがありません
      </p>

      <h2>プロジェクト一覧</h2>
      <ul>
        <li v-for="project in projects" :key="project.id" class="task-item" @click="goProject(project.id)">{{ project.name }}</li>
      </ul>

      <h2>タスク一覧</h2>
      <ul v-if="tasks.length">
        <li v-for="task in tasks" :key="task.id" class="task-item" :class="priorityClass(task.priority)" @click="goTask(task.project_id, task.id)">
          <span class="task-title">{{ task.title }}</span>

          <span class="badge" :class="priorityBadgeClass(task.priority)">{{ TaskPriority[task.priority] }}</span>
          <span class="divider"></span>
          <span class="badge" :class="statusBadgeClass(task.status)">{{ TaskStatus[task.status] }}</span>
        </li>
      </ul>
      <p v-else class="empty">タスクがありません</p>
    </div>

    <div class="stats">
      <div class="card total">
        <p>総タスク</p>
        <h2>{{ stats?.total }}</h2>
      </div>
      <div class="card progress">
        <p>対応中</p>
        <h2>{{ stats?.progress }}</h2>
      </div>
      <div class="card pending">
        <p>承認待ち</p>
        <h2>{{ stats?.pending }}</h2>
      </div>
      <div class="card completed">
        <p>完了</p>
        <h2>{{ stats?.completed }}</h2>
      </div>
      <div class="card incomplete">
        <p>未完了</p>
        <h2>{{ stats?.incomplete }}</h2>
      </div>
    </div>

    <div class="board">
        <div class="column">
            <h3>優先度: 低</h3>
            <draggable v-model="tasksP1" group="tasks" item-key="id" @end="onDragEnd">
                <template #item="{ element }">
                    <div class="task-board">{{ element.title }}</div>
                </template>
            </draggable>
        </div>

        <div class="column">
            <h3>優先度: 中</h3>
            <draggable v-model="tasksP2" group="tasks" item-key="id" @end="onDragEnd">
                <template #item="{ element }">
                    <div class="task-board">{{ element.title }}</div>
                </template>
            </draggable>
        </div>

        <div class="column">
            <h3>優先度: 高</h3>
            <draggable v-model="tasksP3" group="tasks" item-key="id" @end="onDragEnd">
                <template #item="{ element }">
                    <div class="task-board">{{ element.title }}</div>
                </template>
            </draggable>
        </div>
    </div>
  </div>
</template>

<style scoped>
* {
  box-sizing: border-box;
}

.container {
  max-width: 1200px;
  margin: 40px auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

/* =========================
   タイトル
========================= */
.title {
  font-size: 32px;
  margin-bottom: 24px;
  font-weight: bold;
}

/* =========================
   統計カード
========================= */
.stats {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 16px;
  margin-bottom: 30px;
}

.card {
  padding: 20px;
  border-radius: 12px;
  color: white;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.card p {
  margin: 0;
  font-size: 14px;
}

.card h2 {
  font-size: 32px;
  margin-top: 10px;
}

.total {
  background: #3b82f6;
}

.completed {
  background: #10b981;
}

.pending{
  background: #8b5cf6;
}

.progress {
  background: #eab308;
}


.incomplete {
  background: #ef4444;
}

/* =========================
   一覧エリア
========================= */
.task-list {
  background: #f9fafb;
  padding: 24px;
  border-radius: 12px;
  margin-bottom: 30px;
}

.task-list h2 {
  margin-top: 24px;
  margin-bottom: 12px;
  font-size: 22px;
}

.task-list h2:first-child {
  margin-top: 0;
}

/* =========================
   リスト
========================= */
ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

li {
  list-style: none;
}

/* =========================
   タスクアイテム
========================= */
.task-board,
.task-item {
  display: grid;
  align-items: center;

  gap: 12px;
  padding: 14px;
  margin-bottom: 10px;

  background: white;
  border-radius: 10px;
  border-left: 6px solid transparent;
  border: 1px solid #e5e7eb;

  cursor: pointer;

  box-sizing: border-box;
}

.task-item {
  transition: 0.2s;
  grid-template-columns:1fr 90px 1px 90px;
}

.task-item:hover {
  background: #f3f4f6;
  transform: translateY(-1px);
}

.task-item.done {
  text-decoration: line-through;
  color: gray;
}

.task-title {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.status {
  font-size: 12px;
  background: #e5e7eb;
  padding: 4px 8px;
  border-radius: 20px;

  text-align: center;
}

.divider {
  width: 1px;
  height: 24px;
  background: #d1d5db;
  justify-self: center;
}
/* =========================
   空状態
========================= */
.empty {
  text-align: center;
  color: gray;
  padding: 20px 0;
}

/* =========================
   カンバンボード
========================= */
.board {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.column {
  background: #f9fafb;
  padding: 24px;
  border-radius: 12px;
  margin-bottom: 30px;
  min-width: 0;
}

.column h3 {
  margin-top: 0;
  margin-bottom: 14px;
  font-size: 18px;
}

/*クリック */
.clickable {
  cursor: pointer;
  transition: 0.2s;
}

.clickable:hover {
  background: #f3f4f6;
}

/* バッジ */
.badge {
  padding: 5px 10px;
  border-radius: 9999px;

  font-size: 12px;
  font-weight: bold;

  text-align: center;
  color: white;
}

/* ========優先度色======== */
.badge-high {
  background: #ef4444;
}

.badge-medium {
  background: #f59e0b;
}

.badge-low {
  background: #10b981;
}

/* ========ステータス色======== */
.badge-progress {
  background: #3b82f6;
}

.badge-pending {
  background: #8b5cf6;
}

.badge-completed {
  background: #10b981;
}

.badge-incomplete {
  background: #6b7280;
}

/* ========タブレット======== */
@media (max-width: 1024px) {
  .container {
    padding: 16px;
  }

  .stats {
    grid-template-columns: repeat(2, 1fr);
  }

  .board {
    grid-template-columns: 1fr;
  }
}

/* ========スマホ======== */
@media (max-width: 640px) {
  .divider {
    display: none;
  }

  .container {
    margin: 20px auto;
    padding: 12px;
  }

  .title {
    font-size: 24px;
  }

  .task-list {
    padding: 16px;
  }

  .task-list h2 {
    font-size: 18px;
  }

  .stats {
    grid-template-columns: 1fr;
  }

  .card {
    padding: 16px;
  }

  .card h2 {
    font-size: 26px;
  }

  .task-item {
    flex-direction: column;
    align-items: flex-start;
    grid-template-columns: 1fr;
  }

  .status {
    margin-top: 4px;
  }

  .column {
    min-height: auto;
  }
}

</style>
