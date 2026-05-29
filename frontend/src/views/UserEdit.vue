<script setup lang="ts">
import { reactive, ref, onMounted } from 'vue'
import axios from 'axios'

const loading = ref(false)

const errors = ref<string[]>([])
const messages = ref<string[]>([])

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const fetchUser = async () => {
  try {
    const token = localStorage.getItem('token')

    const res = await axios.get(
      'http://localhost:80/api/user/login',
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    form.name = res.data.name
    form.email = res.data.email

  } catch (e) {
    errors.value = ['ユーザ取得に失敗しました']
  }
}

const updateUser = async () => {
  errors.value = []
  messages.value = []

  if (!form.name) {
    errors.value.push('名前は必須です')
  }

  if (!form.email) {
    errors.value.push('メールアドレスは必須です')
  }

  if (
    form.password &&
    form.password !== form.password_confirmation
  ) {
    errors.value.push('パスワード確認が一致しません')
  }

  if (errors.value.length) return

  loading.value = true

  try {
    const token = localStorage.getItem('token')

    await axios.put(
      'http://localhost:80/api/user',
      form,
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    messages.value.push('ユーザ情報を更新しました')

    form.password = ''
    form.password_confirmation = ''

  } catch (e) {
    errors.value.push('更新に失敗しました')
  } finally {
    loading.value = false
  }
}

onMounted(fetchUser)
</script>

<template>
  <div class="page">

    <div class="container">

      <!-- タイトル -->
      <div class="header">
        <h1>プロフィール編集</h1>
        <p>ユーザ情報を更新できます</p>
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

      <!-- 成功 -->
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
        class="form-card"
        @submit.prevent="updateUser"
      >

        <!-- 名前 -->
        <div class="form-group">
          <label>
            ユーザ名
            <span class="required">*</span>
          </label>

          <input
            v-model="form.name"
            placeholder="山田 太郎"
          />
        </div>

        <!-- メール -->
        <div class="form-group">
          <label>
            メールアドレス
            <span class="required">*</span>
          </label>

          <input
            type="email"
            v-model="form.email"
            placeholder="sample@example.com"
          />
        </div>

        <!-- パスワード -->
        <div class="form-group">
          <label>新しいパスワード</label>

          <input
            type="password"
            v-model="form.password"
            placeholder="変更する場合のみ入力"
          />
        </div>

        <!-- 確認 -->
        <div class="form-group">
          <label>パスワード確認</label>

          <input
            type="password"
            v-model="form.password_confirmation"
          />
        </div>

        <!-- ボタン -->
        <button
          type="submit"
          class="primary-btn"
          :disabled="loading"
        >
          {{ loading ? '更新中...' : '更新する' }}
        </button>

      </form>
    </div>
  </div>
</template>

<style scoped>

*,
*::before,
*::after {
  box-sizing: border-box;
}

/* 全体 */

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
  margin-bottom: 8px;
  color: #111827;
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

/* 入力 */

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

input {
  width: 100%;
  max-width: 100%;

  padding: 12px 14px;

  border: 1px solid #d1d5db;
  border-radius: 10px;

  font-size: 15px;

  transition: 0.2s;
}

input:focus {
  outline: none;
  border-color: #2563eb;

  box-shadow:
    0 0 0 4px rgba(37,99,235,0.12);
}

/* ボタン */

.primary-btn {
  width: 100%;

  background: #2563eb;
  color: white;

  border: none;
  border-radius: 10px;

  padding: 14px;

  font-size: 15px;
  font-weight: 600;

  cursor: pointer;
  transition: 0.2s;
}

.primary-btn:hover {
  background: #1d4ed8;
}

.primary-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* モバイル */

@media (max-width: 640px) {

  .page {
    padding: 16px;
  }

  .form-card {
    padding: 20px;
    border-radius: 14px;
  }

  .header h1 {
    font-size: 26px;
  }
}
</style>
