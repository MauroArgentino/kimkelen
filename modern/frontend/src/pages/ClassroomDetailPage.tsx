import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

import { errorMessage, getClassroom } from '../api'
import type { ClassroomDetail } from '../types'

export function ClassroomDetailPage() {
  const { id } = useParams()
  const classroomId = Number(id)
  const validId = Number.isInteger(classroomId) && classroomId > 0

  const [detail, setDetail] = useState<ClassroomDetail | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    getClassroom(classroomId, controller.signal)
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
  }, [classroomId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/classrooms">
        ← Volver a aulas
      </Link>

      {!validId && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          El aula solicitada no es válida.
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
          Cargando aula.
        </div>
      )}

      {!loading && detail && (
        <>
          <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p className="text-xs uppercase tracking-wide text-slate-500">Aula</p>
            <h1 className="mt-1 text-3xl font-semibold text-slate-900">{detail.name}</h1>

            <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2">
              <div>
                <dt className="text-slate-500">Capacidad</dt>
                <dd className="font-medium">{detail.seatNumber ?? '—'}</dd>
              </div>
            </dl>
          </div>

          <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 className="text-lg font-semibold text-slate-900">Recursos</h2>

            {0 === detail.resources.length ? (
              <p className="mt-3 text-sm text-slate-500">
                El aula no tiene recursos asignados.
              </p>
            ) : (
              <ul className="mt-3 list-disc space-y-1 pl-5 text-sm text-slate-700">
                {detail.resources.map((resource) => (
                  <li key={resource}>{resource}</li>
                ))}
              </ul>
            )}
          </section>
        </>
      )}
    </section>
  )
}
