import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import {
  errorMessage,
  getStudent,
  getStudentAnalytical,
  getStudentHistory,
} from '../api'
import type {
  AnalyticalResponse,
  StudentDetail,
  StudentHistoryEntry,
} from '../types'

function formatAverage(value: number | null): string {
  return null === value ? '—' : value.toFixed(2)
}

export function StudentDetailPage() {
  const { id } = useParams()
  const studentId = Number(id)
  const validId = Number.isInteger(studentId) && studentId > 0
  const invalidMessage = validId ? null : 'El legajo solicitado no es válido.'

  const [detail, setDetail] = useState<StudentDetail | null>(null)
  const [history, setHistory] = useState<StudentHistoryEntry[]>([])
  const [analytical, setAnalytical] = useState<AnalyticalResponse | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    Promise.all([
      getStudent(studentId, controller.signal),
      getStudentHistory(studentId, controller.signal),
      getStudentAnalytical(studentId, controller.signal),
    ])
      .then(([studentResponse, historyResponse, analyticalResponse]) => {
        setDetail(studentResponse)
        setHistory(historyResponse)
        setAnalytical(analyticalResponse)
      })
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
  }, [studentId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/students">
        ← Volver al listado
      </Link>

      {invalidMessage && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          {invalidMessage}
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
          Cargando legajo…
        </div>
      )}

      {!loading && detail && (
        <>
          <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div className="flex flex-wrap items-start justify-between gap-4">
              <div>
                <p className="font-mono text-xs text-slate-500">{detail.globalFileNumber}</p>
                <h1 className="mt-1 text-3xl font-semibold text-slate-900">
                  {detail.person.lastName}, {detail.person.firstName}
                </h1>
              </div>
              <span className="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                {detail.approvedSubjectsCount} materia(s) aprobada(s)
              </span>
            </div>

            <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
              <div>
                <dt className="text-slate-500">Documento</dt>
                <dd className="font-medium">{detail.person.identificationNumber ?? '—'}</dd>
              </div>
              <div>
                <dt className="text-slate-500">CUIL</dt>
                <dd className="font-medium">{detail.person.cuil ?? '—'}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Email</dt>
                <dd className="font-medium">{detail.person.email ?? '—'}</dd>
              </div>
              <div>
                <dt className="text-slate-500">Teléfono</dt>
                <dd className="font-medium">{detail.person.phone ?? '—'}</dd>
              </div>
            </dl>

            <div className="mt-6 flex flex-wrap gap-2">
              {detail.careers.length === 0 ? (
                <span className="text-sm text-slate-500">Sin carreras asociadas.</span>
              ) : (
                detail.careers.map((career) => (
                  <span
                    className="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700"
                    key={career.id}
                  >
                    {career.name ?? `Carrera ${career.id}`}
                    {career.startYear ? ` · ${career.startYear}` : ''}
                  </span>
                ))
              )}
            </div>
          </div>

          <div className="grid gap-6 lg:grid-cols-2">
            <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
              <h2 className="text-lg font-semibold text-slate-900">Historia académica</h2>
              {history.length === 0 ? (
                <p className="mt-3 text-sm text-slate-500">Sin años lectivos registrados.</p>
              ) : (
                <div className="mt-4 space-y-5">
                  {history.map((entry) => (
                    <article
                      className="rounded-lg border border-slate-200 p-4"
                      key={`${entry.schoolYear}-${entry.careerYear}`}
                    >
                      <div className="flex items-center justify-between gap-2">
                        <h3 className="font-medium text-slate-900">
                          {entry.schoolYear} · {entry.career} ({entry.careerYear})
                        </h3>
                        <span className="rounded bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                          {entry.statusLabel}
                        </span>
                      </div>
                      <ul className="mt-3 space-y-1 text-sm text-slate-600">
                        {entry.subjects.map((subject) => (
                          <li
                            className="flex justify-between gap-3"
                            key={`${subject.name}-${subject.careerYear}`}
                          >
                            <span>{subject.name}</span>
                            <span className="font-mono text-xs">
                              {subject.mark ?? subject.condition}
                            </span>
                          </li>
                        ))}
                      </ul>
                    </article>
                  ))}
                </div>
              )}
            </section>

            <section className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
              <div className="flex items-center justify-between gap-2">
                <h2 className="text-lg font-semibold text-slate-900">Analítico</h2>
                {analytical && (
                  <span className="rounded bg-emerald-50 px-2 py-0.5 text-xs text-emerald-700">
                    flavor {analytical.flavor}
                  </span>
                )}
              </div>

              {analytical && (
                <>
                  <p className="mt-2 text-sm text-slate-600">
                    {analytical.career ?? 'Sin carrera'} · promedio{' '}
                    <strong className="text-slate-900">
                      {formatAverage(analytical.result.totalAverage)}
                    </strong>
                  </p>

                  {analytical.result.years.length === 0 ? (
                    <p className="mt-3 text-sm text-slate-500">Sin materias registradas.</p>
                  ) : (
                    <div className="mt-4 overflow-x-auto">
                      <table className="min-w-full text-left text-sm">
                        <thead className="text-xs uppercase text-slate-500">
                          <tr>
                            <th className="py-2">Materia</th>
                            <th className="py-2">Nota</th>
                            <th className="py-2">Estado</th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                          {analytical.result.years.flatMap((year) =>
                            year.subjects.map((subject) => (
                              <tr key={`${year.year}-${subject.name}`}>
                                <td className="py-2">
                                  {subject.name}
                                  <span className="ml-1 text-xs text-slate-400">
                                    ({year.year})
                                  </span>
                                </td>
                                <td className="py-2 font-mono text-xs">
                                  {subject.mark ?? '—'}
                                </td>
                                <td className="py-2 text-xs text-slate-600">
                                  {subject.condition ?? (subject.approved ? 'Aprobado' : '—')}
                                </td>
                              </tr>
                            )),
                          )}
                        </tbody>
                      </table>
                    </div>
                  )}
                </>
              )}
            </section>
          </div>
        </>
      )}
    </section>
  )
}
