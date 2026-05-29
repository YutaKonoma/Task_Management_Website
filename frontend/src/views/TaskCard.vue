<script setup lang="ts">
import type { Task } from '@/types/task'
import { TaskStatus,TaskPriority } from './types/task'

interface Props {
  task: Task
}

defineProps<Props>()
</script>

<template>
  <div class="card">
    <h4>{{ task.title }}</h4>
    <div class="priority"> {{"優先度: " + TaskPriority[task.priority] }}</div>
    <div class="status"> {{"状態: " + TaskStatus[task.status] }}</div>

  </div>
</template>

<style>
.card {
  background: white;
  padding: 10px;
  margin-bottom: 8px;
  border-radius: 6px;
}
</style>
