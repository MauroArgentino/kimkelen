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

export interface SchoolYearSummary {
  id: number
  year: number | null
  isActive: boolean
  isClosed: boolean
  careersCount: number
  coursesCount: number
  studentsCount: number
}

export interface CareerSchoolYearSummary {
  id: number
  careerId: number
  careerName: string
  planName: string
  isProcessed: boolean
}

export interface CourseSummary {
  id: number
  name: string
  divisionName: string | null
  divisionYear: number | null
  quota: number | null
  isClosed: boolean
}

export interface SchoolYearDetail extends SchoolYearSummary {
  careers: CareerSchoolYearSummary[]
  courses: CourseSummary[]
}

export interface SchoolYearListResponse {
  data: SchoolYearSummary[]
}

export interface CareerPlanSummary {
  id: number
  careerName: string
  planName: string
  quantityYears: number
  subjectsCount: number
  studentsCount: number
  orientations: string[]
}

export interface CareerSubjectSummary {
  id: number
  name: string
  fantasyName: string
  year: number
  isOption: boolean
  orientation: string | null
  subOrientation: string | null
  hasCorrelativePreviousYear: boolean
  correlatives: string[]
}

export interface StudyPlanYear {
  year: number
  subjects: CareerSubjectSummary[]
}

export interface CareerDetail {
  id: number
  careerName: string
  planName: string
  quantityYears: number
  resolutionNumber: string | null
  araucanoCode: number | null
  subjectsCount: number
  studentsCount: number
  orientations: string[]
  years: StudyPlanYear[]
}

export interface CareerListResponse {
  data: CareerPlanSummary[]
}

export interface SubjectSummary {
  id: number
  name: string
  fantasyName: string
  plansCount: number
  coursesCount: number
}

export interface SubjectPlanUsage {
  careerId: number
  careerName: string
  planName: string
  year: number
  orientation: string | null
}

export interface SubjectDetail {
  id: number
  name: string
  fantasyName: string
  plansCount: number
  coursesCount: number
  plans: SubjectPlanUsage[]
}

export interface SubjectListResponse {
  data: SubjectSummary[]
}

export interface UserSummary {
  id: number
  username: string
  isActive: boolean
  isSuperAdmin: boolean
  mustChangePassword: boolean
  roles: string[]
}

export type UserDetail = UserSummary

export interface ClassroomSummary {
  id: number
  name: string
  seatNumber: number | null
}

export interface ClassroomDetail extends ClassroomSummary {
  resources: string[]
}

export interface ClassroomListResponse {
  data: ClassroomSummary[]
}

export interface UserListResponse {
  data: UserSummary[]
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
