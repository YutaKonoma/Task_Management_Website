<script setup lang="ts">
import { ref, onMounted,watch } from 'vue'
import axios from 'axios'
import TaskColumn from './TaskColumn.vue'
import type { Task } from './types/task'
import { TaskStatus,TaskPriority,Mammal } from './types/task'


const tasks = ref<Task[]>([])
const users = ref([])
const filters = ref({
  user_id: null,
  priority: null,
  status: null,
  due_date: null,
  keyword: ''
})
const showFilterModal = ref(false)

const selectedUser = ref<number | null>(null)
const selectedPriority = ref<TaskPriority | null>(null)
const selectedStatus = ref<Mammal | null>(null)
const searchKeyword = ref('')
const selectedDue_date = ref('')
const selectedcreated_date = ref('')

onMounted(async () => {
  fetchTasks();
  // fetchProjectUsers();
})

const fetchTasks = async () => {
  const token = localStorage.getItem('token');
  try {
    const res = await axios.get(`http://localhost:80/api/tasks` , {
      headers: {
        Authorization: `Bearer ${token}`
      },

      params: {
        keyword: searchKeyword.value || null,
        user_id: selectedUser.value,
        priority: selectedPriority.value,
        status: selectedStatus.value,
        due_date: selectedDue_date.value,
        created_date: selectedcreated_date.value
      }
    })
    tasks.value = res.data;
    console.log(selectedPriority.value,selectedStatus.value);
  } catch (error) {
    console.error("データ取得に失敗しました:", error);
  }
}

const fetchProjectUsers = async () => {
  const token = localStorage.getItem('token');
  try {
    const res = await axios.get('http://localhost:80/api/user', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    users.value = res.data
  } catch (error) {
    console.error('ユーザー取得失敗', error)
  }
}

watch(
  [searchKeyword, selectedUser, selectedPriority, selectedStatus, selectedDue_date, selectedcreated_date],
  () => {
    fetchTasks();
  }
)

const getTasksByStatus = (status: TaskStatus): Task[] => {
  return tasks.value
    .filter((t) => t.status === status)

    .filter((t) => {
      if (!selectedUser.value) return true
      return t.user_id === selectedUser.value
    })

    .filter((t) => {
      if (selectedPriority.value === null) return true
      return t.priority === selectedPriority.value
    })

    .sort((a, b) => {
      if (a.priority !== b.priority) {
        return b.priority - a.priority
      }
      return (a.order ?? 0) - (b.order ?? 0)
    })

    .filter((t) => {
      if (selectedStatus.value === null) return true
      return t.status === selectedStatus.value
    })

    .sort((a, b) => {
      if (a.status !== b.status) {
        return b.status - a.status
      }
    })
}

const updateOrder = async (newTasks: Task[]) => {

  newTasks.forEach((task, index) => {
    task.order = index
  })

  try {
    await axios.post('/api/tasks/reorder', {
      tasks: newTasks.map((t) => ({
        id: t.id,
        order: t.order
      }))
    })

  } catch (error) {
    console.error(error)
  }
}
</script>

<template>
  <div class="page">
    <button @click="showFilterModal = true">フィルター</button>
    <div v-if="showFilterModal" class="modal-overlay">
      <div class="modal">
        <h3>フィルター条件</h3>

        <select v-model="filters.user_id">
          <option :value="null">担当者（全て）</option>
          <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
        </select>

        <select v-model="filters.priority">
          <option :value="null">優先度（全て）</option>
          <option :value="2">高</option>
          <option :value="1">中</option>
          <option :value="0">低</option>
        </select>

        <select v-model="filters.status">
          <option :value="null">状態（全て）</option>
          <option :value="0">未着手</option>
          <option :value="1">進行中</option>
          <option :value="2">完了</option>
        </select>

        <input type="date" v-model="filters.due_date" />

        <div class="actions">
          <button @click="applyFilters">適用</button>
          <button @click="resetFilters">リセット</button>
          <button @click="showFilterModal = false">閉じる</button>
        </div>
      </div>
    </div>
    <div class="filters">

      <input v-model="searchKeyword" type="text" placeholder="タスク検索"/>

      <select v-model="selectedUser">
        <option :value="null">全ユーザー</option>

        <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
      </select>

      <select v-model="selectedPriority">
        <option :value="null">全優先度</option>
        <option :value="2">高</option>
        <option :value="1">中</option>
        <option :value="0">低</option>
      </select>

      <select v-model="selectedStatus">
        <option :value="null">全状態</option>
        <option :value="3">完了</option>
        <option :value="2">承認待ち</option>
        <option :value="1">対応中</option>
        <option :value="0">未対応</option>
      </select>


      <input type="date" v-model="selectedDue_date"/>
    </div>

    <div class="board">
      <!-- <TaskColumn v-for="col in columns" :key="col" :status="col" :tasks="getTasksByStatus(col)" @update="updateOrder"/> -->
      <TaskColumn :tasks="tasks" @update="updateOrder"/>
    </div>

  </div>
</template>

<style scoped>

*,
*::before,
*::after {
  box-sizing: border-box;
}

/* ページ */

.page {
  min-height: 100vh;
  background: #f1f5f9;

  display: flex;
  flex-direction: column;
  align-items: center;
}

/* ボード */

.board {
  max-width: 1400px;
  gap: 20px;

  align-items: flex-start;

  overflow-x: auto;
  padding-bottom: 10px;
}

/* スクロールバー */

.board::-webkit-scrollbar {
  height: 8px;
}

.board::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}

.filters {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.filters input,
.filters select {
  padding: 10px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  background: white;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.4);

  display: flex;
  justify-content: center;
  align-items: center;
}

.modal {
  width: 400px;
  background: white;
  padding: 20px;
  border-radius: 12px;
}

/* モバイル */

@media (max-width: 768px) {

  .page {
    padding: 12px;
  }

  .board {
    gap: 14px;
  }
}

/* スマホ */

@media (max-width: 640px) {

  .board {
    flex-direction: column;
    overflow-x: visible;
  }
}
</style>
