import { useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { Link, useSearchParams } from 'react-router-dom'

import { errorMessage, listClassrooms } from '../api'
import type { ClassroomSummary } from '../types'

export function ClassroomsPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const query = searchParams.get('query') ?? ''

  const [draft, setDraft] = useState(query)
  const [classrooms, setClassrooms] = useState<ClassroomSummary[]>([])
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    setLoading(true)
    setError(null)

    listClassrooms({ query }, controller.signal)
      .then((response) => setClassrooms(response.data))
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
      <div>
        <h1 className="text-3xl font-semibold text-slate-900">Aulas</h1>
        <p className="mt-1 text-sm text-slate-600">
          Catálogo de aulas con su capacidad. El alta y el calendario todavía no están
          portados.
        </p>
      </div>

      <form onSubmit={submitSearch} className="flex flex-wrap gap-2">
        <label className="sr-only" htmlFor="classroom-query">
          Buscar aulas
        </label>
        <input
          id="classroom-query"
          className="min-w-64 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
          placeholder="Nombre del aula"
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
          Cargando aulas.
        </div>
      )}

      {!loading && !error && (
        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <table className="min-w-full divide-y divide-slate-200 text-sm">
            <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
              <tr>
                <th className="px-4 py-3">Nombre</th>
                <th className="px-4 py-3">Capacidad</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {0 === classrooms.length ? (
                <tr>
                  <td className="px-4 py-8 text-center text-slate-500" colSpan={2}>
                    No se encontraron aulas.
                  </td>
                </tr>
              ) : (
                classrooms.map((classroom) => (
                  <tr className="hover:bg-slate-50" key={classroom.id}>
                    <td className="px-4 py-3">
                      <Link
                        className="font-medium text-emerald-700 hover:underline"
                        to={`/classrooms/${classroom.id}`}
                      >
                        {classroom.name}
                      </Link>
                    </td>
                    <td className="px-4 py-3">{classroom.seatNumber ?? '—'}</td>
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
