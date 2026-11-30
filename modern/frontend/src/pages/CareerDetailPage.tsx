import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

import { errorMessage, getCareer } from '../api'
import type { CareerDetail } from '../types'

export function CareerDetailPage() {
  const { id } = useParams()
  const careerId = Number(id)
  const validId = Number.isInteger(careerId) && careerId > 0

  const [detail, setDetail] = useState<CareerDetail | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    getCareer(careerId, controller.signal)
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
  }, [careerId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/careers">
        ← Volver a planes de estudio
      </Link>

      {!validId && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          El plan de estudios solicitado no es válido.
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
          Cargando plan de estudios.
        </div>
      )}

      {!loading && detail && (
        <>
          <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p className="text-xs uppercase tracking-wide text-slate-500">Plan de estudios</p>
            <h1 className="mt-1 text-3xl font-semibold text-slate-900">
              {detail.careerName}
            </h1>
            <p className="mt-1 text-sm text-slate-600">{detail.planName}</p>

            <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-5">
              <div>
                <dt className="text-slate-500">Años</dt>
                <dd className="font-medium">{detail.quantityYears}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Materias</dt>
                <dd className="font-medium">{detail.subjectsCount}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Alumnos</dt>
                <dd className="font-medium">{detail.studentsCount}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Resolución</dt>
                <dd className="font-medium">{detail.resolutionNumber ?? '—'}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Código araucano</dt>
                <dd className="font-medium">{detail.araucanoCode ?? '—'}</dd>
              </div>
            </dl>

            {detail.orientations.length > 0 && (
              <div className="mt-4 flex flex-wrap gap-2">
                {detail.orientations.map((orientation) => (
                  <span
                    className="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700"
                    key={orientation}
                  >
                    {orientation}
                  </span>
                ))}
              </div>
            )}
          </div>

          {detail.years.map((planYear) => (
            <section
              className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
              key={planYear.year}
            >
              <h2 className="text-lg font-semibold text-slate-900">Año {planYear.year}</h2>

              {0 === planYear.subjects.length ? (
                <p className="mt-3 text-sm text-slate-500">
                  Sin materias cargadas para este año.
                </p>
              ) : (
                <div className="mt-4 overflow-x-auto">
                  <table className="min-w-full text-left text-sm">
                    <thead className="text-xs uppercase text-slate-500">
                      <tr>
                        <th className="py-2">Materia</th>
                        <th className="py-2">Orientación</th>
                        <th className="py-2">Correlativas</th>
                        <th className="py-2">Observaciones</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {planYear.subjects.map((subject) => (
                        <tr key={subject.id}>
                          <td className="py-2">
                            {subject.name}
                            {subject.isOption && (
                              <span className="ml-2 rounded bg-amber-50 px-1.5 py-0.5 text-xs text-amber-700">
                                opción
                              </span>
                            )}
                          </td>
                          <td className="py-2 text-slate-600">
                            {subject.orientation ?? '—'}
                            {subject.subOrientation ? ` / ${subject.subOrientation}` : ''}
                          </td>
                          <td className="py-2 text-slate-600">
                            {0 === subject.correlatives.length
                              ? '—'
                              : subject.correlatives.join(', ')}
                          </td>
                          <td className="py-2 text-slate-600">
                            {subject.hasCorrelativePreviousYear && planYear.year > 1
                              ? 'Requiere año anterior'
                              : '—'}
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}
            </section>
          ))}
        </>
      )}
    </section>
  )
}
