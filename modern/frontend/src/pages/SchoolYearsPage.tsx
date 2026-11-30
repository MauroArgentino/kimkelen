import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'

import { errorMessage, listSchoolYears } from '../api'
import type { SchoolYearSummary } from '../types'

function yesNo(value: boolean): string {
  return value ? 'Sí' : 'No'
}

export function SchoolYearsPage() {
  const [years, setYears] = useState<SchoolYearSummary[]>([])
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()

    listSchoolYears(controller.signal)
      .then((response) => setYears(response.data))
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
  }, [])

  return (
    <section className="space-y-6">
      <div>
        <h1 className="text-3xl font-semibold text-slate-900">Años lectivos</h1>
        <p className="mt-1 text-sm text-slate-600">
          Listado de años lectivos con sus carreras, cursos y alumnos inscriptos.
        </p>
      </div>

      {error && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          {error}
        </div>
      )}

      {loading && (
        <div className="rounded-lg border border-slate-200 bg-white px-4 py-10 text-center text-sm text-slate-500">
          Cargando años lectivos.
        </div>
      )}

      {!loading && !error && (
        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <table className="min-w-full divide-y divide-slate-200 text-sm">
            <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
              <tr>
                <th className="px-4 py-3">Año</th>
                <th className="px-4 py-3">Vigente</th>
                <th className="px-4 py-3">Cerrado</th>
                <th className="px-4 py-3">Carreras</th>
                <th className="px-4 py-3">Cursos</th>
                <th className="px-4 py-3">Alumnos</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {0 === years.length ? (
                <tr>
                  <td className="px-4 py-8 text-center text-slate-500" colSpan={6}>
                    No hay años lectivos cargados.
                  </td>
                </tr>
              ) : (
                years.map((year) => (
                  <tr className="hover:bg-slate-50" key={year.id}>
                    <td className="px-4 py-3">
                      <Link
                        className="font-medium text-emerald-700 hover:underline"
                        to={`/school-years/${year.id}`}
                      >
                        {year.year ?? `#${year.id}`}
                      </Link>
                    </td>
                    <td className="px-4 py-3">{yesNo(year.isActive)}</td>
                    <td className="px-4 py-3">{yesNo(year.isClosed)}</td>
                    <td className="px-4 py-3">{year.careersCount}</td>
                    <td className="px-4 py-3">{year.coursesCount}</td>
                    <td className="px-4 py-3">{year.studentsCount}</td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      )}
    </section>
  )
}
