import { useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { Link, useSearchParams } from 'react-router-dom'

import { errorMessage, listStudents } from '../api'
import type { CareerSummary, PaginatedStudents } from '../types'

function careerNames(careers: CareerSummary[]): string {
  if (0 === careers.length) {
    return '—'
  }

  return careers.map((career) => career.name ?? `Carrera ${career.id}`).join(', ')
}

export function StudentsPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const query = searchParams.get('query') ?? ''
  const page = Math.max(1, Number.parseInt(searchParams.get('page') ?? '1', 10) || 1)

  const [draft, setDraft] = useState(query)
  const [result, setResult] = useState<PaginatedStudents | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    setLoading(true)
    setError(null)

    listStudents({ query, page, limit: 20 }, controller.signal)
      .then(setResult)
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
  }, [query, page])

  function submitSearch(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    const params = new URLSearchParams()
    const trimmed = draft.trim()
    if ('' !== trimmed) {
      params.set('query', trimmed)
    }
    setSearchParams(params)
  }

  function goToPage(next: number) {
    const params = new URLSearchParams(searchParams)
    if (next > 1) {
      params.set('page', String(next))
    } else {
      params.delete('page')
    }
    setSearchParams(params)
  }

  return (
    <section className="space-y-6">
      <div>
        <h1 className="text-3xl font-semibold text-slate-900">Alumnos</h1>
        <p className="mt-1 text-sm text-slate-600">
          Listado moderno sobre la misma API que usa el sistema legacy.
        </p>
      </div>

      <form onSubmit={submitSearch} className="flex flex-wrap gap-2">
        <label className="sr-only" htmlFor="student-query">
          Buscar alumnos
        </label>
        <input
          id="student-query"
          className="min-w-64 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
          placeholder="Apellido, nombre, legajo o documento"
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
          Cargando alumnos…
        </div>
      )}

      {!loading && result && (
        <>
          <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <table className="min-w-full divide-y divide-slate-200 text-sm">
              <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
                <tr>
                  <th className="px-4 py-3">Legajo</th>
                  <th className="px-4 py-3">Alumno</th>
                  <th className="px-4 py-3">Documento</th>
                  <th className="px-4 py-3">Carreras</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {0 === result.data.length ? (
                  <tr>
                    <td className="px-4 py-8 text-center text-slate-500" colSpan={4}>
                      No se encontraron alumnos.
                    </td>
                  </tr>
                ) : (
                  result.data.map((student) => (
                    <tr className="hover:bg-slate-50" key={student.id}>
                      <td className="px-4 py-3 font-mono text-xs text-slate-600">
                        <Link
                          className="text-emerald-700 hover:underline"
                          to={`/students/${student.id}`}
                        >
                          {student.globalFileNumber}
                        </Link>
                      </td>
                      <td className="px-4 py-3">
                        <Link
                          className="font-medium text-slate-900 hover:underline"
                          to={`/students/${student.id}`}
                        >
                          {student.person.lastName}, {student.person.firstName}
                        </Link>
                      </td>
                      <td className="px-4 py-3 text-slate-600">
                        {student.person.identificationNumber ?? '—'}
                      </td>
                      <td className="px-4 py-3 text-slate-600">
                        {careerNames(student.careers)}
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>

          <div className="flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
            <span>
              {result.total} registro(s) · página {result.pages > 0 ? result.page : 0} de{' '}
              {result.pages}
            </span>
            <div className="flex gap-2">
              <button
                className="rounded-lg border border-slate-300 bg-white px-3 py-1.5 disabled:opacity-40"
                disabled={page <= 1}
                onClick={() => goToPage(page - 1)}
                type="button"
              >
                Anterior
              </button>
              <button
                className="rounded-lg border border-slate-300 bg-white px-3 py-1.5 disabled:opacity-40"
                disabled={page >= result.pages}
                onClick={() => goToPage(page + 1)}
                type="button"
              >
                Siguiente
              </button>
            </div>
          </div>
        </>
      )}
    </section>
  )
}

/** Remonta el listado cuando cambia la búsqueda para sincronizar el input. */
export function StudentsRoute() {
  const [searchParams] = useSearchParams()

  return <StudentsPage key={searchParams.get('query') ?? ''} />
}
