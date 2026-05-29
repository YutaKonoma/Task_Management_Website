<script setup lang="ts">
import { computed } from 'vue'
import draggable from 'vuedraggable'
import TaskCard from './TaskCard.vue'
import { TaskStatus,TaskPriority } from './types/task'
import type { Task } from '@/types/task'

interface Props {
  status: TaskStatus
  tasks: Task[]
}

const props = defineProps<Props>()

const emit = defineEmits<{
  (e: 'update', status: TaskStatus, tasks: Task[]): void
}>()

const localTasks = computed({
  get: () => props.tasks,
  set: (value) => {
    emit('update', props.status, value)
  }
})

const formatDate = (date: string | null) => {
  if (!date) return '-'

  return new Date(date).toLocaleDateString('ja-JP')
}

const onEnd = () => {
  emit('update', props.status, localTasks.value)
}
</script>

<template>
  <div class="task-wrapper">
    <div class="task-header">
      <div>タスク名</div>
      <div>優先度</div>
      <div>状態</div>
      <div>作成者</div>
      <div>対応者</div>
      <div>期限</div>
      <div>作成日</div>
      <div>更新日</div>
    </div>

    <draggable v-model="localTasks" item-key="id" animation="200" class="task-list" @end="onEnd">
      <template #item="{ element }">
        <div class="task-row">
          <div class="task-title">
            {{ element.title }}
          </div>

          <div>
            <span class="priority" :class="'p-' + element.priority">
              {{ TaskPriority[element.priority] }}
            </span>
          </div>

          <div class="status">{{ TaskStatus[element.status] }}</div>

          <div class="user">{{ element.creator?.name || '-' }}</div>

          <div class="user">{{ element.assignee?.name || '-' }}</div>

          <div class="date">{{ formatDate(element.due_date) }}</div>

          <div class="date">{{ formatDate(element.created_at) }}</div>

          <div class="date">{{ formatDate(element.updated_at) }}</div>
        </div>
      </template>
    </draggable>

    <div v-if="!tasks.length" class="empty">
      タスクなし
    </div>
  </div>
</template>

<style scoped>

/* 全体 */
.task-wrapper {
  width: 100%;
  max-width: 1200px;

  margin: 0 auto;

  background: white;

  border-radius: 16px;

  overflow: hidden;

  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* ヘッダー */

.task-header {
  display: grid;

  grid-template-columns: 2.5fr 1.5fr 1.5fr 1.5fr 1.5fr 1.2fr 1.2fr 1.2fr;

  align-items: center;

  text-align: center;

  gap: 12px;

  padding: 16px 20px;

  background: #eaf0f3;

  color: #1e293b;

  font-weight: 700;

}

/* 行 */

.task-row {
  display: grid;

  grid-template-columns: 2.5fr 1.5fr 1.5fr 1.5fr 1.5fr 1.2fr 1.2fr 1.2fr;

  align-items: center;

  gap: 12px;

  padding: 16px 20px;

  border-bottom: 1px solid #e2e8f0;

  background: white;

  transition: 0.2s;

}

.task-row:hover {
  background: #f8fafc;
}

/* タイトル */

.task-title {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  min-width: 0;
  font-weight: 600;
  color: #1e293b;
}

/* 優先度 */

.priority {
  padding: 4px;

  border-radius: 999px;

  font-size: 13px;
  font-weight: 700;

  display: inline-flex;
  justify-content: center;
  align-items: center;
  width: 100%;
}

.p-2 {
  background: #fee2e2;
  color: #dc2626;
}

.p-1 {
  background: #fef3c7;
  color: #d97706;
}

.p-0 {
  background: #dcfce7;
  color: #16a34a;
}

/* 状態 */

.status {
  font-weight: 600;
  text-align: center;
}

.user {
  font-weight: 600;
  text-align: center;
}

.date {
  font-weight: 600;
  text-align: center;
}

/* 空 */

.empty {
  padding: 40px;
  text-align: center;
  color: #64748b;
}

.task-row > div,
.task-header > div {
  min-width: 0;
}

/* スマホ */

@media (max-width: 768px) {

  .task-header,
  .task-row {
    grid-template-columns: 2fr 1fr;
    gap: 10px;
  }
}
</style>
