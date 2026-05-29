<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'
import type { Task } from '@/types/task'
import { TaskStatus,TaskPriority } from './types/task'
import { useRoute } from 'vue-router'

export interface User {
  id: number;
  name: string;
}

export interface Task {
  id: number;
  title: string;
  description: string;
  status: string;
  due_date: string;
  user?: User;
}

const task = ref<Task | null>(null)
const route = useRoute();
const content = ref('');
const form = reactive({
  task_id: null as number | null,
  content: ''
})

const Message = ref('');

const fetchTask = async () => {
  try {
    const res = await axios.get(`http://localhost:80/api/tasks/${route.params.id}`)
    task.value = res.data
  } catch (e) {
    console.error(e)
  }
}

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString()
}

const editComment = (comment: Comment) => {
  form.task_id = task.id
  form.content = content.value
}

const createComment = async () => {
  try {
    Message.value = '';

    const response = await axios.post('http://localhost:80/api/comments/',{ content:content.value });

  } catch (error) {
    Message.value = error;
  }
};

onMounted(fetchTask)
</script>

<template>
  <div v-if="Message" class="error">
    {{ Message }}
  </div>

  <div v-else-if="task" class="task-detail">
    <div class="top-section">
      <div class="main-content">
        <h1 class="title">{{ task.title }}</h1>

        <div class="description-card">
          <h2>説明</h2>

          <p>{{ task.description || '説明はありません' }}</p>
        </div>
      </div>

      <aside class="sidebar">
        <div class="info-card">
          <h3>タスク情報</h3>

          <div class="info-row">
            <span class="label">ステータス</span>
            <span class="value">{{ TaskStatus[task.status] }}</span>
          </div>

          <div class="info-row">
            <span class="label">期限</span>
            <span class="value">{{ formatDate(task.due_date) }}</span>
          </div>

          <div class="info-row">
            <span class="label">作成者</span>
            <span class="value">{{ task.creator.name }}</span>
          </div>

          <div v-if="task.assignee" class="info-row">
            <span class="label">担当者</span>

            <span class="value">{{ task.assignee.name }}</span>
          </div>
        </div>
      </aside>
    </div>

    <div class="comment-section">
      <div class="comment-form-card">
        <h2>コメント追加</h2>

        <form @submit.prevent="createComment">
          <textarea v-model="content" rows="4" required placeholder="コメントを入力してください"></textarea>
          <button type="submit">送信</button>
        </form>
      </div>

      <div class="comments-card">
        <h2>コメント</h2>

        <div v-if="task.comments && task.comments.length" class="comments">
          <div v-for="comment in task.comments" :key="comment.id" class="comment">
            <p class="meta">
              {{ comment.user.name }} / {{ formatDate(comment.created_at) }}
            </p>

            <p class="content">
              {{ comment.content }}
            </p>
          </div>
        </div>

        <div v-else class="empty">
          コメントはまだありません
        </div>
      </div>
    </div>
  </div>

  <div v-else>
    読み込み中...
  </div>
</template>

<style scoped>
* {
  box-sizing: border-box;
}

.task-detail {
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px;
}

/* =========================
   上部
========================= */
.top-section {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 24px;
  margin-bottom: 32px;
}

/* =========================
   左
========================= */
.main-content {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.title {
  font-size: 32px;
  margin: 0;
}

.description-card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  border: 1px solid #e5e7eb;

  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.description-card h2 {
  margin-top: 0;
  margin-bottom: 16px;
}

.description-card p {
  line-height: 1.8;
  color: #374151;
  white-space: pre-wrap;
}

/* =========================
   右サイド
========================= */
.sidebar {
  display: flex;
  flex-direction: column;
}

.info-card {
  background: white;
  border-radius: 12px;
  padding: 20px;

  border: 1px solid #e5e7eb;

  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.info-card h3 {
  margin-top: 0;
  margin-bottom: 20px;
}

.info-row {
  display: flex;
  justify-content: space-between;
  gap: 12px;

  padding: 12px 0;

  border-bottom: 1px solid #f3f4f6;
}

.label {
  color: #6b7280;
  font-size: 14px;
}

.value {
  font-weight: bold;
  text-align: right;
}

/* =========================
   コメント
========================= */
.comment-section {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.comment-form-card,
.comments-card {
  background: white;
  border-radius: 12px;

  padding: 24px;

  border: 1px solid #e5e7eb;

  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.comment-form-card h2,
.comments-card h2 {
  margin-top: 0;
  margin-bottom: 18px;
}

/* =========================
   フォーム
========================= */
textarea {
  width: 100%;

  padding: 12px;

  border-radius: 8px;
  border: 1px solid #d1d5db;

  resize: vertical;

  font-size: 14px;

  margin-bottom: 14px;
}

button {
  border: none;
  border-radius: 8px;

  background: #2563eb;
  color: white;

  padding: 10px 18px;

  cursor: pointer;

  transition: 0.2s;
}

button:hover {
  opacity: 0.9;
}

/* =========================
   コメント一覧
========================= */
.comments {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.comment {
  padding-bottom: 16px;
  border-bottom: 1px solid #f3f4f6;
}

.meta {
  font-size: 13px;
  color: #6b7280;
  margin-bottom: 8px;
}

.content {
  line-height: 1.7;
  white-space: pre-wrap;
}

.empty {
  color: #9ca3af;
}

/* =========================
   エラー
========================= */
.error {
  color: #ef4444;
  padding: 20px;
}

/* =========================
   タブレット
========================= */
@media (max-width: 1024px) {
  .top-section {
    grid-template-columns: 1fr;
  }

  .sidebar {
    width: 100%;
  }
}

/* =========================
   スマホ
========================= */
@media (max-width: 640px) {
  .task-detail {
    padding: 14px;
  }

  .title {
    font-size: 24px;
  }

  .description-card,
  .info-card,
  .comment-form-card,
  .comments-card {
    padding: 18px;
  }

  .info-row {
    flex-direction: column;
    align-items: flex-start;
  }

  .value {
    text-align: left;
  }

  button {
    width: 100%;
  }
}
</style>
