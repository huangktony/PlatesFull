import { Link } from 'react-router-dom'
import { useState } from 'react'
import { useAuth } from '../context/AuthContext'
import { signOut } from '../lib/auth'

const NAV_LINKS = [
  { label: 'Home', to: '/' },
  { label: 'Our Chefs', to: '/chefs' },
  { label: 'Our Menus', to: '/menus' },
  { label: 'Book Now', to: '/book-now' },
  { label: 'FAQ', to: '/faq' },
]

export default function Header() {
  const [menuOpen, setMenuOpen] = useState(false)
  const { user, profile } = useAuth()


  return (
    <header className="site-header">
      <div className="site-header-inner">
        <Link to="/" className="logo">
          <span className="logo-text">Platesfull</span>
        </Link>
        <nav className={`nav ${menuOpen ? 'nav-open' : ''}`}>
          {NAV_LINKS.map((link) => (
            <Link
              key={link.label}
              to={link.to}
              className="nav-link"
              onClick={() => setMenuOpen(false)}
            >
              {link.label}
            </Link>
          ))}
          <div className="nav-mobile-actions">
            {user ? (
              <>
                <Link to="/profile" className="nav-link" onClick={() => setMenuOpen(false)}>
                  Welcome, {profile?.first_name || user.email}
                </Link>
                <button className="btn btn-primary btn-sm" onClick={async () => { await signOut(); setMenuOpen(false); window.location.href = '/' }}>
                  Logout
                </button>
              </>
            ) : (
              <>
                <Link to="/login" className="nav-link" onClick={() => setMenuOpen(false)}>
                  Login
                </Link>
                <Link to="/signup" className="btn btn-primary btn-sm" onClick={() => setMenuOpen(false)}>
                  Sign Up
                </Link>
              </>
            )}
          </div>
        </nav>
        <div className="header-actions">
          {user ? (
            <>
              <Link to="/profile" className="nav-link">
                Welcome, {profile?.first_name || user.email}
              </Link>
              <button className="btn btn-primary btn-sm" onClick={async () => { await signOut(); window.location.href = '/' }}>
                Logout
              </button>
            </>
          ) : (
            <>
              <Link to="/login" className="nav-link">
                Login
              </Link>
              <Link to="/signup" className="btn btn-primary btn-sm">
                Sign Up
              </Link>
            </>
          )}
        </div>
        <button
          type="button"
          className="header-menu-btn"
          aria-label="Toggle menu"
          aria-expanded={menuOpen}
          onClick={() => setMenuOpen((o) => !o)}
        >
          <span className="header-menu-icon" />
        </button>
      </div>

    </header>
  )
}
