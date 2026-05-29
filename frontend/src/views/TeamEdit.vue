<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'
import { role } from './types/TeamUser'

const token = localStorage.getItem('auth_token')

if (token) {
  axios.defaults.headers.common[
    'Authorization'
  ] = `Bearer ${token}`
}
const loadMe = async () => {
  const res = await axios.get(
    'http://localhost:80/api/me'
  )

  console.log(res.data)
}
interface User {
  id: number
  name: string
  email: string
  pivot: {
    role: number
  }
}

interface Project {
  id: number
  name: string
  description: string
}

interface Team {
  id: number
  name: string
}

const team = ref<Team | null>(null)
const users = ref<User[]>([])
const projects = ref<Project[]>([])

const currentUserRole = ref<number>(3)

const canEdit = computed(() => {
  return [1, 2].includes(currentUserRole.value)
})

const loadTeam = async () => {
  const res = await axios.get('http://localhost:80/api/teams/1')

  team.value = res.data
  users.value = res.data.users
  projects.value = res.data.projects

  currentUserRole.value = res.data.users
  console.log(currentUserRole.value)
}

const updateTeam = async () => {
  if (!team.value) return

  await axios.put(
    `http://localhost:80/api/teams/${team.value.id}`,
    {
      name: team.value.name
    }
  )

  alert('更新しました')
}

const updateProject = async (project: Project) => {
  await axios.put(
    `http://localhost:80/api/projects/${project.id}`,
    project
  )

  alert('プロジェクト更新')
}

const deleteProject = async (projectId: number) => {
  if (!confirm('削除しますか？')) return

  await axios.delete(
    `http://localhost:80/api/projects/${projectId}`
  )

  projects.value = projects.value.filter(
    project => project.id !== projectId
  )
}

const removeUser = async (userId: number) => {
  if (!confirm('チームから除外しますか？')) return

  await axios.delete(
    `http://localhost:80/api/teams/1/users/${userId}`
  )

  users.value = users.value.filter(
    user => user.id !== userId
  )
}
// onMounted(async () => {
//   await loadMe()
//   await loadTeam()
// })
onMounted(loadTeam)
</script>

<template>
  <div v-if="team">
    <h1>チーム編集</h1>

    <div>
      <label>チーム名</label>

      <input v-model="team.name" :disabled="!canEdit"/>

      <button v-if="canEdit" @click="updateTeam"> 保存 </button>
    </div>

    <hr />

    <h2>ユーザー一覧</h2>

    <table border="1">
      <thead>
        <tr>
          <th>名前</th>
          <th>メール</th>
          <th>ロール</th>
          <th>操作</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="user in users" :key="user.id">
          <td>{{ user.name }}</td>

          <td>{{ user.email }}</td>

          <td>{{ role[user.pivot.role] }}</td>

          <td>
            <button v-if="canEdit">
              編集
            </button>

            <button @click="removeUser(user.id)">
              除外
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <hr />

    <h2>プロジェクト一覧</h2>

    <table border="1">
      <thead>
        <tr>
          <th>名前</th>
          <th>説明</th>
          <th>操作</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="project in projects" :key="project.id">
          <td>
            {{ project.name }}
          </td>

          <td>
            {{ project.description }}
          </td>

          <td>
            <button @click="updateProject(project)">
              編集
            </button>

            <button @click="deleteProject(project.id)">
              削除
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
