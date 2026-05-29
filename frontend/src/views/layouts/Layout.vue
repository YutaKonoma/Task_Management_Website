<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const user = ref<any>(null)

const fetchUser = async () => {
  const token = localStorage.getItem('token')

  const res = await axios.get('http://localhost:80/api/user/login', {
    headers: {
      Authorization: `Bearer ${token}`
    }
  })

  user.value = res.data
}

const logout = async () => {
  const token = localStorage.getItem('token')

  await axios.post('http://localhost:80/api/logout', {}, {
    headers: {
      Authorization: `Bearer ${token}`
    }
  })

  localStorage.removeItem('token')
  router.push('/login')
}

const login = async () => {
  router.push('/login');
}
onMounted(fetchUser)
</script>

<template>
  <div class="layout">
    <header class="header">
      <div class="header-inner">
        <h1 class="logo">Task App</h1>

        <div v-if="user" class="user-info">
          <div class="user-meta">
            <span class="user-name">{{ user.name }}</span>
          </div>

          <button class="logout-btn" @click="logout">
            ログアウト
          </button>
        </div>
        <div v-else class="user-info">
          <span class="user-name">ログインしてください</span>
          <button class="logout-btn" @click="login">ログイン</button>
        </div>
      </div>
    </header>

    <main class="main">
      <router-view />
    </main>
  </div>
</template>

<style scoped>
/* =========================
   共通
========================= */
* {
  box-sizing: border-box;
}

.layout {
  min-height: 100vh;
  background: #f3f4f6;
}

/* =========================
   ヘッダー
========================= */
.header {
  position: sticky;
  top: 0;
  z-index: 100;

  background: #2563eb;
  color: white;

  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.header-inner {
  max-width: 1280px;
  margin: 0 auto;

  padding: 14px 24px;

  display: flex;
  align-items: center;
  justify-content: space-between;
}

/* =========================
   ロゴ
========================= */
.logo {
  margin: 0;

  font-size: 26px;
  font-weight: bold;
  letter-spacing: 0.5px;
}

/* =========================
   ユーザー情報
========================= */
.user-info {
  display: flex;
  align-items: center;
  gap: 16px;
}

.user-meta {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
}

.welcome {
  font-size: 12px;
  opacity: 0.8;
}

.user-name {
  font-size: 15px;
  font-weight: bold;
}

/* =========================
   ボタン
========================= */
.logout-btn {
  border: none;
  border-radius: 8px;

  padding: 10px 16px;

  background: white;
  color: #2563eb;

  font-size: 14px;
  font-weight: bold;

  cursor: pointer;
  transition: 0.2s;
}

.logout-btn:hover {
  background: #dbeafe;
  transform: translateY(-1px);
}

/* =========================
   メイン
========================= */
.main {
  width: 100%;
  padding: 24px 16px;
}

/* =========================
   タブレット
========================= */
@media (max-width: 1024px) {
  .header-inner {
    padding: 12px 18px;
  }

  .logo {
    font-size: 22px;
  }
}

/* =========================
   スマホ
========================= */
@media (max-width: 640px) {
  .header-inner {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .user-info {
    width: 100%;
    justify-content: space-between;
  }

  .user-meta {
    align-items: flex-start;
  }

  .logo {
    font-size: 20px;
  }

  .logout-btn {
    padding: 8px 14px;
    font-size: 13px;
  }

  .main {
    padding: 16px 10px;
  }
}
</style>
