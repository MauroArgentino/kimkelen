import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

import { errorMessage, getSchoolYear } from '../api'
import type { SchoolYearDetail } from '../types'

function yesNo(value: boolean): string {
  return value ? 'Sí' : 'No'
}

export function SchoolYearDetailPage() {
  const { id } = useParams()
  const yearId = Number(id)
  const validId = Number.isInteger(yearId) && yearId > 0

  const [detail, setDetail] = useState<SchoolYearDetail | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    getSchoolYear(yearId, controller.signal)
      .then(setDetail)
      .catch((reason: unknown) => {
        if (!controller.signal.aborted) {
          setError(errorMessage(reason))
        }
      })
      .finally(() => {
        if (!controller.signal.aborted) {
          setLoading(false)
        }
      })

    return () => controller.abort()
  }, [yearId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/school-years">
        ← Volver a años lectivos
      </Link>

      {!validId && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          El año lectivo solicitado no es válido.
        </div>
      )}

      {error && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          {error}
        </div>
      )}

      {loading && validId && (
        <div className="rounded-lg border border-slate-200 bg-white px-4 py-10 text-center text-sm text-slate-500">
          Cargando año lectivo.
        </div>
      )}

      {!loading && detail && (
        <>
          <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 className="text-3xl font-semibold text-slate-900">
              Año lectivo {detail.year ?? `#${detail.id}`}
            </h1>

            <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-5">
              <div>
                <dt className="text-slate-500">Vigente</dt>
                <dd className="font-medium">{yesNo(detail.isActive)}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Cerrado</dt>
                <dd className="font-medium">{yesNo(detail.isClosed)}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Carreras</dt>
                <dd className="font-medium">{detail.careersCount}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Cursos</dt>
                <dd className="font-medium">{detail.coursesCount}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Alumnos inscriptos</dt>
                <dd className="font-medium">{detail.studentsCount}</dd>
              </div>
            </dl>
          </div>

          <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 className="text-lg font-semibold text-slate-900">Carreras</h2>
            {0 === detail.careers.length ? (
              <p className="mt-3 text-sm text-slate-500">
                El año lectivo no tiene carreras asociadas.
              </p>
            ) : (
              <div className="mt-4 overflow-x-auto">
                <table className="min-w-full text-left text-sm">
                  <thead className="text-xs uppercase text-slate-500">
                    <tr>
                      <th className="py-2">Carrera</th>
                      <th className="py-2">Plan</th>
                      <th className="py-2">Procesada</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {detail.careers.map((career) => (
                      <tr key={career.id}>
                        <td className="py-2">{career.careerName}</td>
                        <td className="py-2">{career.planName}</td>
                        <td className="py-2">{yesNo(career.isProcessed)}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </section>

          <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 className="text-lg font-semibold text-slate-900">Cursos</h2>
            {0 === detail.courses.length ? (
              <p className="mt-3 text-sm text-slate-500">
                El año lectivo no tiene cursos cargados.
              </p>
            ) : (
              <div className="mt-4 overflow-x-auto">
                <table className="min-w-full text-left text-sm">
                  <thead className="text-xs uppercase text-slate-500">
                    <tr>
                      <th className="py-2">Curso</th>
                      <th className="py-2">División</th>
                      <th className="py-2">Año de la división</th>
                      <th className="py-2">Cupo</th>
                      <th className="py-2">Cerrado</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {detail.courses.map((course) => (
                      <tr key={course.id}>
                        <td className="py-2">{course.name}</td>
                        <td className="py-2">{course.divisionName ?? '—'}</td>
                        <td className="py-2">{course.divisionYear ?? '—'}</td>
                        <td className="py-2">{course.quota ?? '—'}</td>
                        <td className="py-2">{yesNo(course.isClosed)}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </section>
        </>
      )}
    </section>
  )
}
