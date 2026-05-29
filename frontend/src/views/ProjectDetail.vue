<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRoute, useRouter } from 'vue-router'
import { TaskStatus,TaskPriority } from './types/task'
import type { Task } from '@/types/task'
// import type { Project } from '@/types/project'

const project = ref<Project | null>(null)
const errorMessage = ref('')

const route = useRoute()
const router = useRouter()

const fetchProject = async () => {
  try {
    const res = await axios.get(
      `http://localhost:80/api/projects/${route.params.id}`
    )

    project.value = res.data
  } catch (e) {
    console.error(e)
    errorMessage.value = 'プロジェクト取得に失敗しました'
  }
}

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('ja-JP')
}

const createTask = (projectId: number) => {
  router.push(`/projects/${projectId}/tasks/create`)
}

const editTask = (projectId: number, id: number) => {
  router.push(`/projects/${projectId}/tasks/create/${id}`)
}

const goTask = (projectId: number, id: number) => {
  router.push(`/projects/${projectId}/tasks/${id}`)
}

const taskDelete = (projectId: number, id: number) => {
  router.push(`/projects/${projectId}/tasks/create/${id}`)
}


onMounted(fetchProject)
</script>

<template>
  <div class="page">
    <div v-if="errorMessage" class="error">{{ errorMessage }}</div>

    <div v-if="project" class="project-container">
      <div class="project-header">
        <div>
          <h1>{{ project.name }}</h1>

          <p class="description">{{ project.description || '説明なし' }}</p>
        </div>

        <button class="primary-btn"@click="createTask(project.id)">+ タスク作成</button>
      </div>

      <div class="info-grid">
        <div class="info-card">
          <span class="label">所属グループ</span>
          <span>{{ project.team.name }}</span>
        </div>

        <div class="info-card">
          <span class="label">作成者</span>
          <span>{{ project.user.name }}</span>
        </div>

        <div class="info-card">
          <span class="label">作成日</span>
          <span>{{ formatDate(project.created_at) }}</span>
        </div>
      </div>

      <div class="task-section">
        <h2>タスク一覧</h2>

        <div v-if="project.tasks?.length" class="task-grid">
          <div v-for="task in project.tasks" :key="task.id" class="task-card" @click="goTask(task.project_id, task.id)">
            <div class="task-top">
              <h3>{{ task.title }}</h3>

              <span class="priority">{{ TaskPriority[task.priority] }}</span>
            </div>

            <div class="task-meta">
              <p>
                <strong>担当:</strong>{{ task.assignee?.name || '未設定' }}
              </p>
              <p>
                <strong>作成者:</strong>{{ task.creator?.name }}
              </p>
              <p>
                <strong>状態:</strong>{{ TaskStatus[task.status] }}
              </p>
              <p>
                <strong>期限:</strong>{{ formatDate(task.due_date) }}
              </p>
            </div>
            <div class="task-actions">
              <button class="edit-btn" @click.stop="editTask(project.id ,task.id)">編集</button>

              <button class="delete-btn" @click.stop="taskDelete(task.id)">削除</button>
            </div>
          </div>
        </div>
        <div v-else class="empty">タスクがありません</div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page {
  padding: 24px;
  background: #f5f7fb;
  min-height: 100vh;
}

.project-container {
  max-width: 1200px;
  margin: 0 auto;
}

.project-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  margin-bottom: 24px;
  flex-wrap: wrap;
}

.project-header h1 {
  font-size: 32px;
  margin-bottom: 8px;
  color: #111827;
}

.description {
  color: #6b7280;
  line-height: 1.6;
}

.primary-btn {
  background: #2563eb;
  color: white;
  border: none;
  padding: 12px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-size: 14px;
  transition: 0.2s;
  white-space: nowrap;
}

.primary-btn:hover {
  background: #1d4ed8;
}

/* 情報カード */

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
  margin-bottom: 32px;
}

.info-card {
  background: white;
  padding: 18px;
  border-radius: 14px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);

  display: flex;
  flex-direction: column;
  gap: 8px;
}

.label {
  font-size: 13px;
  color: #6b7280;
}


.task-section h2 {
  margin-bottom: 16px;
  color: #111827;
}

.task-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 18px;
}

.task-card {
  background: white;
  border-radius: 16px;
  padding: 20px;
  cursor: pointer;
  transition: 0.2s;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  display: flex;
  flex-direction: column;
}

.task-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

.task-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  gap: 12px;
}

.task-top h3 {
  font-size: 18px;
  color: #111827;
  word-break: break-word;
}

.priority {
  background: #dbeafe;
  color: #2563eb;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: bold;
}

.task-meta {
  display: flex;
  flex-direction: column;
  gap: 8px;
  color: #4b5563;
  font-size: 14px;
  flex: 1;
}

/* アクション */

.task-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;

  margin-top: 20px;
}

/* 編集 */

.edit-btn {
  background: #2563eb;
  color: white;

  border: none;
  border-radius: 8px;

  padding: 8px 14px;

  font-size: 13px;
  font-weight: 600;

  cursor: pointer;
  transition: 0.2s;
}

.edit-btn:hover {
  background: #1d4ed8;
}

/* 削除 */

.delete-btn {
  background: #ef4444;
  color: white;

  border: none;
  border-radius: 8px;

  padding: 8px 14px;

  font-size: 13px;
  font-weight: 600;

  cursor: pointer;
  transition: 0.2s;
}

.delete-btn:hover {
  background: #dc2626;
}

/* 空 */

.empty {
  background: white;
  padding: 32px;
  border-radius: 14px;
  text-align: center;
  color: #6b7280;
}

/* エラー */

.error {
  background: #fee2e2;
  color: #dc2626;
  padding: 14px;
  border-radius: 10px;
  margin-bottom: 20px;
}

/* モバイル */

@media (max-width: 640px) {
  .page {
    padding: 16px;
  }

  .project-header h1 {
    font-size: 24px;
  }

  .task-card {
    padding: 16px;
  }
   .task-actions {
    flex-direction: column;
  }

  .edit-btn,
  .delete-btn {
    width: 100%;
  }
}
</style>
