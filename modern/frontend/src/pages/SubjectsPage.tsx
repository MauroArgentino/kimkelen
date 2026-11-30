import { useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { Link, useSearchParams } from 'react-router-dom'

import { errorMessage, listSubjects } from '../api'
import type { SubjectSummary } from '../types'

export function SubjectsPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const query = searchParams.get('query') ?? ''

  const [draft, setDraft] = useState(query)
  const [subjects, setSubjects] = useState<SubjectSummary[]>([])
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    setLoading(true)
    setError(null)

    listSubjects({ query }, controller.signal)
      .then((response) => setSubjects(response.data))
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
          <h1 className="text-3xl font-semibold text-slate-900">Materias</h1>
          <p className="mt-1 text-sm text-slate-600">
            Catálogo de materias y en qué planes de estudio se dictan.
          </p>
        </div>
        <Link className="text-sm text-emerald-700 hover:underline" to="/careers">
          Ir a planes de estudio
        </Link>
      </div>

      <form onSubmit={submitSearch} className="flex flex-wrap gap-2">
        <label className="sr-only" htmlFor="subject-query">
          Buscar materias
        </label>
        <input
          id="subject-query"
          className="min-w-64 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
          placeholder="Nombre o nombre de fantasía"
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
          Cargando materias.
        </div>
      )}

      {!loading && !error && (
        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <table className="min-w-full divide-y divide-slate-200 text-sm">
            <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
              <tr>
                <th className="px-4 py-3">Nombre</th>
                <th className="px-4 py-3">Nombre de fantasía</th>
                <th className="px-4 py-3">Planes de estudio</th>
                <th className="px-4 py-3">Cursos</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {0 === subjects.length ? (
                <tr>
                  <td className="px-4 py-8 text-center text-slate-500" colSpan={4}>
                    No se encontraron materias.
                  </td>
                </tr>
              ) : (
                subjects.map((subject) => (
                  <tr className="hover:bg-slate-50" key={subject.id}>
                    <td className="px-4 py-3">
                      <Link
                        className="font-medium text-emerald-700 hover:underline"
                        to={`/subjects/${subject.id}`}
                      >
                        {subject.name}
                      </Link>
                    </td>
                    <td className="px-4 py-3 text-slate-600">{subject.fantasyName}</td>
                    <td className="px-4 py-3">{subject.plansCount}</td>
                    <td className="px-4 py-3">{subject.coursesCount}</td>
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
