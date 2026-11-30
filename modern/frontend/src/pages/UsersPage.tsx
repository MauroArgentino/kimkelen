import { useEffect, useState } from 'react'
import type { FormEvent } from 'react'
import { Link, useSearchParams } from 'react-router-dom'

import { errorMessage, listUsers } from '../api'
import type { UserSummary } from '../types'

export function UsersPage() {
  const [searchParams, setSearchParams] = useSearchParams()
  const query = searchParams.get('query') ?? ''

  const [draft, setDraft] = useState(query)
  const [users, setUsers] = useState<UserSummary[]>([])
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const controller = new AbortController()
    setLoading(true)
    setError(null)

    listUsers({ query }, controller.signal)
      .then((response) => setUsers(response.data))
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
        <h1 className="text-3xl font-semibold text-slate-900">Usuarios</h1>
        <p className="mt-1 text-sm text-slate-600">
          Cuentas de acceso y roles. El alta y la edición todavía no están portadas.
        </p>
      </div>

      <form onSubmit={submitSearch} className="flex flex-wrap gap-2">
        <label className="sr-only" htmlFor="user-query">
          Buscar usuarios
        </label>
        <input
          id="user-query"
          className="min-w-64 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
          placeholder="Nombre de usuario"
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
          Cargando usuarios.
        </div>
      )}

      {!loading && !error && (
        <div className="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
          <table className="min-w-full divide-y divide-slate-200 text-sm">
            <thead className="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600">
              <tr>
                <th className="px-4 py-3">Usuario</th>
                <th className="px-4 py-3">Activo</th>
                <th className="px-4 py-3">Super administrador</th>
                <th className="px-4 py-3">Roles</th>
                <th className="px-4 py-3">Cambio de contraseña</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {0 === users.length ? (
                <tr>
                  <td className="px-4 py-8 text-center text-slate-500" colSpan={5}>
                    No se encontraron usuarios.
                  </td>
                </tr>
              ) : (
                users.map((user) => (
                  <tr className="hover:bg-slate-50" key={user.id}>
                    <td className="px-4 py-3">
                      <Link
                        className="font-medium text-emerald-700 hover:underline"
                        to={`/users/${user.id}`}
                      >
                        {user.username}
                      </Link>
                    </td>
                    <td className="px-4 py-3">{user.isActive ? 'Sí' : 'No'}</td>
                    <td className="px-4 py-3">{user.isSuperAdmin ? 'Sí' : 'No'}</td>
                    <td className="px-4 py-3 text-slate-600">{user.roles.join(', ')}</td>
                    <td className="px-4 py-3">{user.mustChangePassword ? 'Pendiente' : 'No'}</td>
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
