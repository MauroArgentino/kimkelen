import { useEffect, useState } from 'react'
import type { ReactNode } from 'react'
import { Link, NavLink } from 'react-router-dom'
import { errorMessage, getMenu } from '../api'
import type { MenuItem } from '../types'

interface LayoutProps {
  children: ReactNode
}

const tabClass = ({ isActive }: { isActive: boolean }): string =>
  isActive ? 'border-emerald-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800'

export function Layout({ children }: LayoutProps) {
  const [items, setItems] = useState<MenuItem[]>([])
  const [menuError, setMenuError] = useState<string | null>(null)

  useEffect(() => {
    const controller = new AbortController()

    getMenu(controller.signal)
      .then((response) => setItems(response.items.filter((item) => item.url !== '/app')))
      .catch((reason: unknown) => {
        if (!controller.signal.aborted) {
          setMenuError(errorMessage(reason))
        }
      })

    return () => controller.abort()
  }, [])

  return (
    <div className="min-h-screen bg-slate-50">
      <header className="bg-slate-900 text-white">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
          <Link to="/students" className="text-xl font-semibold tracking-wide">
            Kimkëlen
            <span className="ml-2 rounded bg-emerald-500/20 px-2 py-0.5 text-xs font-medium text-emerald-300">
              SPA
            </span>
          </Link>

          <nav aria-label="Menú principal" className="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
            {items.map((item) => (
              <a
                className="text-slate-200 hover:text-white"
                href={item.url}
                key={`${item.section}-${item.title}`}
                rel={item.target ? 'noopener' : undefined}
                target={item.target ?? undefined}
                title={item.section ?? undefined}
              >
                {item.section && (
                  <span className="hidden text-slate-400 lg:inline">{item.section} · </span>
                )}
                {item.title}
              </a>
            ))}
            {menuError && <span className="text-xs text-amber-300">Menú no disponible</span>}
          </nav>
        </div>
      </header>

      <nav
        aria-label="Secciones modernas"
        className="border-b border-slate-200 bg-white"
      >
        <div className="mx-auto flex max-w-6xl gap-6 px-4 text-sm">
          <NavLink className={tabClass} to="/students">
            Alumnos
          </NavLink>
          <NavLink className={tabClass} to="/school-years">
            Años lectivos
          </NavLink>
          <NavLink className={tabClass} to="/careers">
            Planes de estudio
          </NavLink>
          <NavLink className={tabClass} to="/subjects">
            Materias
          </NavLink>
          <NavLink className={tabClass} to="/classrooms">
            Aulas
          </NavLink>
          {items.some((item) => item.url === '/users') && (
            <NavLink className={tabClass} to="/users">
              Usuarios
            </NavLink>
          )}
        </div>
      </nav>

      <main className="mx-auto max-w-6xl px-4 py-8">{children}</main>

      <footer className="border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        CeSPI - UNLP · Migración progresiva Symfony 7.4
      </footer>
    </div>
  )
}
