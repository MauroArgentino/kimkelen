import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'

import { errorMessage, getUser } from '../api'
import type { UserDetail } from '../types'

const flag = (value: boolean, yes = 'Sí', no = 'No'): string => (value ? yes : no)

export function UserDetailPage() {
  const { id } = useParams()
  const userId = Number(id)
  const validId = Number.isInteger(userId) && userId > 0

  const [detail, setDetail] = useState<UserDetail | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!validId) {
      return
    }

    const controller = new AbortController()
    setLoading(true)
    setError(null)

    getUser(userId, controller.signal)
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
  }, [userId, validId])

  return (
    <section className="space-y-6">
      <Link className="text-sm text-emerald-700 hover:underline" to="/users">
        ← Volver a usuarios
      </Link>

      {!validId && (
        <div
          className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
          role="alert"
        >
          El usuario solicitado no es válido.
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
          Cargando usuario.
        </div>
      )}

      {!loading && detail && (
        <div className="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
          <p className="text-xs uppercase tracking-wide text-slate-500">Usuario</p>
          <h1 className="mt-1 text-3xl font-semibold text-slate-900">{detail.username}</h1>

          <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2">
            <div>
              <dt className="text-slate-500">Activo</dt>
              <dd className="font-medium">{flag(detail.isActive)}</dd>
            </div>
            <div>
              <dt className="text-slate-500">Super administrador</dt>
              <dd className="font-medium">{flag(detail.isSuperAdmin)}</dd>
            </div>
            <div>
              <dt className="text-slate-500">Roles</dt>
              <dd className="font-medium">{detail.roles.join(', ')}</dd>
            </div>
            <div>
              <dt className="text-slate-500">Debe cambiar la contraseña</dt>
              <dd className="font-medium">{flag(detail.mustChangePassword)}</dd>
            </div>
          </dl>

          <p className="mt-6 text-sm text-slate-500">
            Los grupos y permisos de sfGuard no se importaron a esta base; este detalle
            muestra solo los datos del usuario.
          </p>
        </div>
      )}
    </section>
  )
}
