import type { ReactNode } from 'react'
import { Link } from 'react-router-dom'

interface LayoutProps {
  children: ReactNode
}

export function Layout({ children }: LayoutProps) {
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
          <nav className="flex flex-wrap items-center gap-4 text-sm">
            <Link className="text-slate-200 hover:text-white" to="/students">
              Alumnos
            </Link>
            <a className="text-slate-200 hover:text-white" href="/student">
              Vista legacy
            </a>
            <a className="text-slate-200 hover:text-white" href="/api-docs">
              API
            </a>
          </nav>
        </div>
      </header>

      <main className="mx-auto max-w-6xl px-4 py-8">{children}</main>

      <footer className="border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        CeSPI - UNLP · Migración progresiva Symfony 7.4
      </footer>
    </div>
  )
}
