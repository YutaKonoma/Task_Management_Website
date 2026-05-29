// export const role = {
//   "管理者": 0,
//   "順管理者": 1,
//   "ユーザー": 2,
// } as const;

// export const enum UserRole {
//   "管理者",
//   "順管理者",
//   "ユーザー",
// }
export enum UserRole {
  Admin = 1,
  Member = 2,
  Viewer = 3
}

export const role: Record<number, string> = {
  0: '管理者',
  1: '順管理者',
  2: 'メンバー'
}

// 数値からラベルを取得する便利な関数も一緒にエクスポートしておくと便利です
export const getUserRoleLabel = (role: number): string => {
  switch (role) {
    case UserRole.Admin: return '管理者';
    case UserRole.Member: return '順管理者';
    case UserRole.Viewer: return '閲覧者';
    default: return '不明';
  }
};

export interface Team_User {
  readOnly id: number
  readOnly team_id: number
  readOnly user_id: number
  role: UserRole
}
