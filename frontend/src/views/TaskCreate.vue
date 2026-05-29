<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'
import { TaskPriority } from './types/task'
import type { Task } from '@/types/task'

const errors = ref<string[]>([])
const messages = ref<string[]>([])

const isEditing = ref(false)

const form = reactive({
  id: null as number | null,
  title: '',
  description: '',
  due_date: '',
  priority: '1'
})

const tasks = ref<Task[]>([])

const fetchTasks = async (): Promise<void> => {
  try {
    const res = await axios.get<Task[]>(
      'http://localhost:80/api/tasks'
    )

    tasks.value = res.data
  } catch (e) {
    errors.value = ['タスク取得に失敗しました']
  }
}

const resetForm = (): void => {
  form.id = null
  form.title = ''
  form.description = ''
  form.due_date = ''
  form.priority = '1'

  isEditing.value = false
}

const createTask = async (): Promise<void> => {
  errors.value = []
  messages.value = []

  if (!form.title) {
    errors.value.push('タイトルは必須です')
    return
  }

  if (!form.due_date) {
    errors.value.push('期限は必須です')
    return
  }

  const confirmData =
    `タスク名: ${form.title}\n` +
    `概要: ${form.description}\n` +
    `期限: ${form.due_date}\n` +
    `優先度: ${TaskPriority[form.priority]}`

  if (
    confirm(
      `以下の内容で保存します\n\n${confirmData}`
    )
  ) {
    try {
      if (isEditing.value && form.id) {
        await axios.put(
          `http://localhost:80/api/tasks/${form.id}`,
          form
        )

        messages.value.push('タスクを更新しました')
      } else {
        await axios.post(
          'http://localhost:80/api/tasks',
          form
        )

        messages.value.push('タスクを作成しました')
      }

      resetForm()
      await fetchTasks()

    } catch (e) {
      errors.value.push('保存に失敗しました')
    }
  }
}

onMounted(() => {
  fetchTasks()
})
</script>

<template>
  <div class="page">

    <div class="container">

      <!-- タイトル -->
      <div class="header">
        <div>
          <h1>
            {{ isEditing ? 'タスク編集' : 'タスク作成' }}
          </h1>

          <p>
            タスク情報を入力してください
          </p>
        </div>
      </div>

      <!-- エラー -->
      <div
        v-if="errors.length"
        class="alert error-box"
      >
        <ul>
          <li
            v-for="error in errors"
            :key="error"
          >
            {{ error }}
          </li>
        </ul>
      </div>

      <!-- メッセージ -->
      <div
        v-if="messages.length"
        class="alert success-box"
      >
        <ul>
          <li
            v-for="message in messages"
            :key="message"
          >
            {{ message }}
          </li>
        </ul>
      </div>

      <!-- フォーム -->
      <form
        @submit.prevent="createTask"
        class="form-card"
      >

        <div class="form-group">
          <label>
            タスク名
            <span class="required">*</span>
          </label>

          <input
            v-model="form.title"
            placeholder="例: ログイン機能を作成"
          />
        </div>

        <div class="form-group">
          <label>概要</label>

          <textarea
            v-model="form.description"
            rows="4"
            placeholder="タスクの説明を入力"
          />
        </div>

        <div class="grid">

          <div class="form-group">
            <label>
              期限
              <span class="required">*</span>
            </label>

            <input
              type="date"
              v-model="form.due_date"
            />
          </div>

          <div class="form-group">
            <label>
              優先度
              <span class="required">*</span>
            </label>

            <select v-model="form.priority">
              <option value="2">高</option>
              <option value="1">中</option>
              <option value="0">低</option>
            </select>
          </div>

        </div>

        <!-- ボタン -->
        <div class="buttons">

          <button
            type="submit"
            class="primary-btn"
          >
            {{ isEditing ? '更新する' : '作成する' }}
          </button>

          <button
            v-if="isEditing"
            type="button"
            class="secondary-btn"
            @click="resetForm"
          >
            キャンセル
          </button>

        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
/* 全体 */
* {
  box-sizing: border-box;
}

.page {
  min-height: 100vh;
  background: #f4f7fb;
  padding: 24px;
}

.container {
  max-width: 720px;
  margin: 0 auto;
}

/* ヘッダー */

.header {
  margin-bottom: 24px;
}

.header h1 {
  font-size: 32px;
  font-weight: 700;
  color: #111827;
  margin-bottom: 8px;
}

.header p {
  color: #6b7280;
}

/* アラート */

.alert {
  padding: 14px 18px;
  border-radius: 12px;
  margin-bottom: 20px;
}

.error-box {
  background: #fee2e2;
  color: #b91c1c;
}

.success-box {
  background: #dcfce7;
  color: #166534;
}

/* フォーム */

.form-card {
  background: white;
  padding: 28px;
  border-radius: 18px;

  box-shadow:
    0 4px 12px rgba(0,0,0,0.05);
}

/* グループ */

.form-group {
  margin-bottom: 22px;
}

label {
  display: block;
  margin-bottom: 8px;

  font-weight: 600;
  color: #374151;
}

.required {
  color: #ef4444;
}

/* 入力 */

input,
select,
textarea {
  width: 100%;

  padding: 12px 14px;

  border: 1px solid #d1d5db;
  border-radius: 10px;

  font-size: 15px;

  transition: 0.2s;
  background: white;
}

input:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: #2563eb;

  box-shadow:
    0 0 0 4px rgba(37,99,235,0.12);
}

/* 2カラム */

.grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
}

/* ボタン */

.buttons {
  display: flex;
  gap: 12px;
  margin-top: 28px;
}

/* Primary */

.primary-btn {
  background: #2563eb;
  color: white;

  border: none;

  padding: 12px 20px;
  border-radius: 10px;

  font-size: 15px;
  font-weight: 600;

  cursor: pointer;
  transition: 0.2s;
}

.primary-btn:hover {
  background: #1d4ed8;
  transform: translateY(-1px);
}

/* Secondary */

.secondary-btn {
  background: #e5e7eb;
  color: #374151;

  border: none;

  padding: 12px 20px;
  border-radius: 10px;

  font-size: 15px;
  font-weight: 600;

  cursor: pointer;
}

.secondary-btn:hover {
  background: #d1d5db;
}

/* モバイル */

@media (max-width: 640px) {

  .page {
    padding: 16px;
  }

  .header h1 {
    font-size: 26px;
  }

  .form-card {
    padding: 20px;
    border-radius: 14px;
  }

  .grid {
    grid-template-columns: 1fr;
  }

  .buttons {
    flex-direction: column;
  }

  .primary-btn,
  .secondary-btn {
    width: 100%;
  }
}
</style>
