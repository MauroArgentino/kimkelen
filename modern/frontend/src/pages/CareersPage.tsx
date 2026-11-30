import { useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { Link, useSearchParams } from 'react-router-dom'

import { errorMessage, listCareers } from '../api'
import type { CareerPlanSummary } from '../types'

export function CareersPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const query = searchParams.get('query') ?? ''

  const [draft, setDraft] = useState(query)
  const [careers, setCareers] = useState<CareerPlanSummary[]>([])
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    setLoading(true)
    setError(null)

    listCareers({ query }, controller.signal)
      .then((response) => setCareers(response.data))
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
  }, [query])

  function submitSearch(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const params = new URLSearchParams()
    const trimmed = draft.trim()
    if ('' !== trimmed) {
      params.set('query', trimmed)
    }
    setSearchParams(params)
  }

  return (
    <section className="space-y-6">
      <div className="flex flex-wrap items-end justify-between gap-3">
        <div>
          <h1 className="text-3xl font-semibold text-slate-900">Planes de estudio</h1>
          <p className="mt-1 text-sm text-slate-600">
            Carreras, planes vigentes y su estructura de materias por año.
          </p>
        </div>
        <Link className="text-sm text-emerald-700 hover:underline" to="/students">
          Ir a alumnos
        </Link>
      </div>

      <form onSubmit={submitSearch} className="flex flex-wrap gap-2">
        <label className="sr-only" htmlFor="career-query">
          Buscar planes de estudio
        </label>
        <input
          id="career-query"
          className="min-w-64 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
          placeholder="Nombre de la carrera o del plan"
          value={draft}
          onChange={(event) => setDraft(event.target.value)}
        />
        <button
          className="rounded-lg bg-slate-900 px-5 py-2 text-sm font-medium text-white hover:bg-slate-800"
          type="submit"
        >
          Buscar
        </button>
      </form>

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
          Cargando planes de estudio.
        </div>
      )}

      {!loading && !error && (
        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <table className="min-w-full divide-y divide-slate-200 text-sm">
            <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
              <tr>
                <th className="px-4 py-3">Carrera</th>
                <th className="px-4 py-3">Plan</th>
                <th className="px-4 py-3">Años</th>
                <th className="px-4 py-3">Materias</th>
                <th className="px-4 py-3">Alumnos</th>
                <th className="px-4 py-3">Orientaciones</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {0 === careers.length ? (
                <tr>
                  <td className="px-4 py-8 text-center text-slate-500" colSpan={6}>
                    No se encontraron planes de estudio.
                  </td>
                </tr>
              ) : (
                careers.map((career) => (
                  <tr className="hover:bg-slate-50" key={career.id}>
                    <td className="px-4 py-3">
                      <Link
                        className="font-medium text-emerald-700 hover:underline"
                        to={`/careers/${career.id}`}
                      >
                        {career.careerName}
                      </Link>
                    </td>
                    <td className="px-4 py-3 text-slate-600">{career.planName}</td>
                    <td className="px-4 py-3">{career.quantityYears}</td>
                    <td className="px-4 py-3">{career.subjectsCount}</td>
                    <td className="px-4 py-3">{career.studentsCount}</td>
                    <td className="px-4 py-3 text-slate-600">
                      {0 === career.orientations.length ? '—' : career.orientations.join(', ')}
                    </td>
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
