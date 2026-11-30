import type {
  AnalyticalResponse,
  CareerDetail,
  CareerListResponse,
  ClassroomDetail,
  ClassroomListResponse,
  MenuResponse,
  PaginatedStudents,
  SchoolYearDetail,
  SchoolYearListResponse,
  StudentDetail,
  StudentHistoryEntry,
  SubjectDetail,
  SubjectListResponse,
  UserDetail,
  UserListResponse,
} from './types'

export class ApiError extends Error {
  readonly status: number

  constructor(status: number, message: string) {
    super(message)
    this.name = 'ApiError'
    this.status = status
  }
}

interface ErrorPayload {
  error?: { code?: number; message?: string }
}

async function request<T>(path: string, signal?: AbortSignal): Promise<T> {
  const response = await fetch(path, {
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
    signal,
  })

  const payload: unknown = await response.json().catch(() => null)

  if (!response.ok) {
    const message =
      (payload as ErrorPayload | null)?.error?.message ?? `Error ${response.status}`

    if (response.status === 401) {
      window.location.assign('/login')
    }

    throw new ApiError(response.status, message)
  }

  return payload as T
}

export function getMenu(signal?: AbortSignal): Promise<MenuResponse> {
  return request<MenuResponse>('/api/menu', signal)
}

export function listStudents(
  params: { query: string; page: number; limit: number },
  signal?: AbortSignal,
): Promise<PaginatedStudents> {
  const search = new URLSearchParams({
    query: params.query,
    page: String(params.page),
    limit: String(params.limit),
  })

  return request<PaginatedStudents>(`/api/students?${search.toString()}`, signal)
}

export function getStudent(id: number, signal?: AbortSignal): Promise<StudentDetail> {
  return request<StudentDetail>(`/api/students/${id}`, signal)
}

export function getStudentHistory(
  id: number,
  signal?: AbortSignal,
): Promise<StudentHistoryEntry[]> {
  return request<StudentHistoryEntry[]>(`/api/students/${id}/history`, signal)
}

export function getStudentAnalytical(
  id: number,
  signal?: AbortSignal,
): Promise<AnalyticalResponse> {
  return request<AnalyticalResponse>(`/api/students/${id}/analytical`, signal)
}

export function listSchoolYears(signal?: AbortSignal): Promise<SchoolYearListResponse> {
  return request<SchoolYearListResponse>('/api/school-years', signal)
}

export function getSchoolYear(id: number, signal?: AbortSignal): Promise<SchoolYearDetail> {
  return request<SchoolYearDetail>(`/api/school-years/${id}`, signal)
}

export function listCareers(
  params: { query: string },
  signal?: AbortSignal,
): Promise<CareerListResponse> {
  const search = new URLSearchParams()
  if ('' !== params.query) {
    search.set('query', params.query)
  }

  const suffix = '' === search.toString() ? '' : `?${search.toString()}`

  return request<CareerListResponse>(`/api/careers${suffix}`, signal)
}

export function getCareer(id: number, signal?: AbortSignal): Promise<CareerDetail> {
  return request<CareerDetail>(`/api/careers/${id}`, signal)
}

export function listSubjects(
  params: { query: string },
  signal?: AbortSignal,
): Promise<SubjectListResponse> {
  const search = new URLSearchParams()
  if ('' !== params.query) {
    search.set('query', params.query)
  }

  const suffix = '' === search.toString() ? '' : `?${search.toString()}`

  return request<SubjectListResponse>(`/api/subjects${suffix}`, signal)
}

export function getSubject(id: number, signal?: AbortSignal): Promise<SubjectDetail> {
  return request<SubjectDetail>(`/api/subjects/${id}`, signal)
}

export function listUsers(
  params: { query: string },
  signal?: AbortSignal,
): Promise<UserListResponse> {
  const search = new URLSearchParams()
  if ('' !== params.query) {
    search.set('query', params.query)
  }

  const suffix = '' === search.toString() ? '' : `?${search.toString()}`

  return request<UserListResponse>(`/api/users${suffix}`, signal)
}

export function getUser(id: number, signal?: AbortSignal): Promise<UserDetail> {
  return request<UserDetail>(`/api/users/${id}`, signal)
}

export function listClassrooms(
  params: { query: string },
  signal?: AbortSignal,
): Promise<ClassroomListResponse> {
  const search = new URLSearchParams()
  if ('' !== params.query) {
    search.set('query', params.query)
  }

  const suffix = '' === search.toString() ? '' : `?${search.toString()}`

  return request<ClassroomListResponse>(`/api/classrooms${suffix}`, signal)
}

export function getClassroom(id: number, signal?: AbortSignal): Promise<ClassroomDetail> {
  return request<ClassroomDetail>(`/api/classrooms/${id}`, signal)
}

export function errorMessage(error: unknown): string {
  return error instanceof Error ? error.message : 'Error inesperado'
}
