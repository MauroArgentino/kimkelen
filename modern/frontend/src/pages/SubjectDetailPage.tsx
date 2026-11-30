import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

import { errorMessage, getSubject } from '../api'
import type { SubjectDetail } from '../types'

export function SubjectDetailPage() {
  const { id } = useParams()
  const subjectId = Number(id)
  const validId = Number.isInteger(subjectId) && subjectId > 0

  const [detail, setDetail] = useState<SubjectDetail | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    getSubject(subjectId, controller.signal)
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
  }, [subjectId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/subjects">
        ← Volver a materias
      </Link>

      {!validId && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          La materia solicitada no es válida.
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
          Cargando materia.
        </div>
      )}

      {!loading && detail && (
        <>
          <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p className="text-xs uppercase tracking-wide text-slate-500">Materia</p>
            <h1 className="mt-1 text-3xl font-semibold text-slate-900">{detail.name}</h1>
            <p className="mt-1 text-sm text-slate-600">{detail.fantasyName}</p>

            <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2">
              <div>
                <dt className="text-slate-500">Planes de estudio</dt>
                <dd className="font-medium">{detail.plansCount}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Cursos</dt>
                <dd className="font-medium">{detail.coursesCount}</dd>
              </div>
            </dl>
          </div>

          <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 className="text-lg font-semibold text-slate-900">Planes que incluyen la materia</h2>

            {0 === detail.plans.length ? (
              <p className="mt-3 text-sm text-slate-500">
                La materia no está incluida en ningún plan de estudio.
              </p>
            ) : (
              <div className="mt-4 overflow-x-auto">
                <table className="min-w-full text-left text-sm">
                  <thead className="text-xs uppercase text-slate-500">
                    <tr>
                      <th className="py-2">Carrera</th>
                      <th className="py-2">Plan</th>
                      <th className="py-2">Año</th>
                      <th className="py-2">Orientación</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100">
                    {detail.plans.map((plan) => (
                      <tr key={`${plan.careerId}-${plan.year}-${plan.orientation ?? ''}`}>
                        <td className="py-2">
                          <Link
                            className="text-emerald-700 hover:underline"
                            to={`/careers/${plan.careerId}`}
                          >
                            {plan.careerName}
                          </Link>
                        </td>
                        <td className="py-2 text-slate-600">{plan.planName}</td>
                        <td className="py-2">{plan.year}</td>
                        <td className="py-2 text-slate-600">{plan.orientation ?? '—'}</td>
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
