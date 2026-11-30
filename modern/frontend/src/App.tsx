import { BrowserRouter, Link, Navigate, Route, Routes } from 'react-router-dom'
import { Layout } from './components/Layout'
import { CareerDetailPage } from './pages/CareerDetailPage'
import { CareersPage } from './pages/CareersPage'
import { ClassroomDetailPage } from './pages/ClassroomDetailPage'
import { ClassroomsPage } from './pages/ClassroomsPage'
import { SchoolYearDetailPage } from './pages/SchoolYearDetailPage'
import { SchoolYearsPage } from './pages/SchoolYearsPage'
import { StudentDetailPage } from './pages/StudentDetailPage'
import { StudentsRoute } from './pages/StudentsPage'
import { SubjectDetailPage } from './pages/SubjectDetailPage'
import { SubjectsPage } from './pages/SubjectsPage'
import { UserDetailPage } from './pages/UserDetailPage'
import { UsersPage } from './pages/UsersPage'

function NotFound() {
  return (
    <section className="rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm">
      <h1 className="text-2xl font-semibold text-slate-900">Página no encontrada</h1>
      <p className="mt-2 text-sm text-slate-600">
        La ruta solicitada no existe en la interfaz moderna.
      </p>
      <Link className="mt-4 inline-block text-emerald-700 hover:underline" to="/students">
        Ir al listado de alumnos
      </Link>
    </section>
  )
}

export default function App() {
  return (
    <BrowserRouter basename="/app">
      <Layout>
        <Routes>
          <Route element={<Navigate replace to="/students" />} path="/" />
          <Route element={<StudentsRoute />} path="/students" />
          <Route element={<StudentDetailPage />} path="/students/:id" />
          <Route element={<SchoolYearsPage />} path="/school-years" />
          <Route element={<SchoolYearDetailPage />} path="/school-years/:id" />
          <Route element={<CareersPage />} path="/careers" />
          <Route element={<CareerDetailPage />} path="/careers/:id" />
          <Route element={<SubjectsPage />} path="/subjects" />
          <Route element={<SubjectDetailPage />} path="/subjects/:id" />
          <Route element={<ClassroomsPage />} path="/classrooms" />
          <Route element={<ClassroomDetailPage />} path="/classrooms/:id" />
          <Route element={<UsersPage />} path="/users" />
          <Route element={<UserDetailPage />} path="/users/:id" />
          <Route element={<NotFound />} path="*" />
        </Routes>
      </Layout>
    </BrowserRouter>
  )
}
