export const enum TaskStatus {
  '未対応',
  '対応中',
  '承認待ち',
  '完了'
}

export const Mammal = {
  "未対応": 0,
  "対応中": 1,
  "承認待ち": 2,
  "完了": 3,
} as const;

export const enum TaskPriority {
  '低',
  '中',
  '高'
}

export interface Task {
  readOnly id: number
  title: string
  description: string
  status: TaskStatus
  priority: TaskPriority
  order: number
}


