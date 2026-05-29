<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

interface Project {
  id: number
  name: string
  description?: string
}

const projects = ref<Project[]>([])

const form = reactive({
  id: null as number | null,
  name: '',
  description: ''
})

const user = ref(null)
const isEditing = ref(false)
const token = localStorage.getItem('token')

const fetchProjects = async () => {
  const res = await axios.get<Project[]>('http://localhost:80/api/projects/')
  projects.value = res.data
}

const submitProject = async () => {
  if (!form.name) return

  if (isEditing.value && form.id) {
    await axios.put(`http://localhost:80/api/projects/${form.id}`, form)
  } else {
    await axios.post('http://localhost:80/api/projects', form)
  }

  resetForm()
  fetchProjects()
}

const editProject = (project: Project) => {
  form.id = project.id
  form.name = project.name
  form.description = project.description || ''
  isEditing.value = true
}

const deleteProject = async (id: number) => {
  if (!confirm('削除しますか？')) return
  await axios.delete(`http://localhost:80/api/projects/${id}`)
  fetchProjects()
}

const resetForm = () => {
  form.id = null
  form.name = ''
  form.description = ''
  isEditing.value = false
}

onMounted(async () => {
    fetchProjects()

    const token = localStorage.getItem('token');
    const res = await axios.get('http://localhost:80/api/user/login', {
        headers: {
            Authorization: `Bearer ${token}`
        }
    })
    user.value = res.data;
});
</script>

<template>
  <div class="container">
    <h2>プロジェクト管理</h2>
    <div v-if="user">
        <p>名前: {{ user.name }}</p>
        <p>メール: {{ user.email }}</p>
  　</div>
    <input v-model="form.name" placeholder="プロジェクト名" />
    <textarea v-model="form.description" placeholder="説明"></textarea>

    <button @click="submitProject">
      {{ isEditing ? '更新' : '新規作成' }}
    </button>
    <button v-if="isEditing" @click="resetForm">キャンセル</button>

    <div v-for="project in projects" :key="project.id" class="project">
      <h3>{{ project.name }}</h3>
      <p>{{ project.description }}</p>

      <button @click="editProject(project)">編集</button>
      <button @click="deleteProject(project.id)">削除</button>
    </div>
  </div>
</template>

<style scoped>
* {
  box-sizing: border-box;
}

.container {
  max-width: 900px;
  margin: 40px auto;
  padding: 20px;
  font-family: Arial, sans-serif;
}

h2 {
  margin-bottom: 20px;
  font-size: 28px;
  font-weight: bold;
}


/* フォーム */
input,
textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
}

textarea {
  min-height: 80px;
  resize: vertical;
}

/* ボタン */
button {
  padding: 8px 14px;
  margin-right: 8px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  background: #3b82f6;
  color: white;
  transition: 0.2s;
}

button:hover {
  opacity: 0.9;
}

/* キャンセルボタン */
button:nth-of-type(2) {
  background: #9ca3af;
}

/* プロジェクトカード */
.project {
  background: white;
  border: 1px solid #e5e7eb;
  padding: 16px;
  border-radius: 10px;
  margin-top: 16px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.project h3 {
  margin: 0 0 8px;
}

.project p {
  margin-bottom: 12px;
  color: #555;
}

/* プロジェクト内ボタン */
.project button {
  margin-right: 6px;
  font-size: 13px;
}

/* 編集 */
.project button:first-of-type {
  background: #10b981;
}

/* 削除 */
.project button:last-of-type {
  background: #ef4444;
}

/* =========================
   タブレット
========================= */
@media (max-width: 1024px) {
  .container {
    padding: 16px;
  }

  .project-grid {
    grid-template-columns: 1fr;
  }
}
/* =========================
   スマホ
========================= */
@media (max-width: 640px) {
  .container {
    margin: 20px auto;
    padding: 14px;
  }

  h2 {
    font-size: 22px;
  }

  .form-area {
    padding: 16px;
  }

  input,
  textarea {
    font-size: 16px;
  }

  .button-group {
    flex-direction: column;
  }

  .button-group button {
    width: 100%;
  }

  .project {
    padding: 14px;
  }

  .project h3 {
    font-size: 18px;
  }

  .project-buttons {
    flex-direction: column;
  }

  .project-buttons button {
    width: 100%;
  }
}
</style>
