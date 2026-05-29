<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios'

const router = useRouter();

const name = ref('');
const email = ref('');
const password = ref('');
const Message = ref('');

const handleLogin = async () => {
  try {
    Message.value = '';

    const response = await axios.post('http://localhost:80/api/register', {
      name: name.value,
      email: email.value,
      password: password.value
    });

    router.push('/');

  } catch (error) {
    Message.value = error;
  }
};
</script>

<template>
  <div class="login-container">
    <div class="login-box">
      <h2>ログイン</h2>

      <div v-if="errorMessage" class="error">{{ errorMessage }}</div>

      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label>名前</label>
          <input type="name" v-model="name" required placeholder="">
        </div>

        <div class="form-group">
          <label>メールアドレス</label>
          <input type="email" v-model="email" required placeholder="admin@example.com">
        </div>

        <div class="form-group">
          <label>パスワード</label>
          <input type="password" v-model="password" required>
        </div>
        <button type="submit" class="'text-blue-700 '">作成</button>
      </form>
    </div>
  </div>
</template>

<style scoped>
.login-container { display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f3f4f6; }
.login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
.btn-login { width: 100%; padding: 10px; background-color: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
.btn-login:hover { background-color: #2563eb; }
.error { color: red; margin-bottom: 15px; font-size: 14px; }
</style>
