export interface MenuItem {
  title: string
  url: string
  section: string | null
  target: string | null
}

export interface MenuResponse {
  items: MenuItem[]
}

export interface CareerSummary {
  id: number
  name: string | null
  startYear: number | null
}

export interface PersonSummary {
  id: number
  firstName: string
  lastName: string
  identificationNumber: string | null
  email: string | null
  phone: string | null
  cuil: string | null
  isActive: boolean
}

export interface StudentListItem {
  id: number
  globalFileNumber: string
  person: PersonSummary
  careers: CareerSummary[]
}

export interface StudentDetail extends StudentListItem {
  approvedSubjectsCount: number
}

export interface PaginatedStudents {
  data: StudentListItem[]
  page: number
  limit: number
  total: number
  pages: number
}

export interface StudentHistorySubject {
  name: string
  careerYear: number
  mark: string | null
  condition: string
}

export interface StudentHistoryEntry {
  schoolYear: number
  career: string
  careerYear: number
  status: number
  statusLabel: string
  subjects: StudentHistorySubject[]
}

export interface AnalyticSubject {
  name: string
  mark: string | null
  approved: boolean
  condition: string | null
  approvedDate: string | null
  schoolName: string | null
}

export interface AnalyticYear {
  year: number
  status: string
  average: number | null
  subjects: AnalyticSubject[]
}

export interface AnalyticalResponse {
  studentId: number
  flavor: string
  globalFileNumber: string
  career: string | null
  result: {
    years: AnalyticYear[]
    totalAverage: number | null
  }
}
