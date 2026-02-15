import { Link } from 'react-router-dom'
import { useState } from 'react'

const NAV_LINKS = [
  { label: 'Home', to: '/' },
  { label: 'Our Chefs', to: '/chefs' },
  { label: 'Our Menus', to: '/menus' },
  { label: 'Pricing', to: '/pricing' },
  { label: 'Enquiry', to: '/enquiry' },
  { label: 'FAQ', to: '/faq' },
]

export default function Header() {
  const [menuOpen, setMenuOpen] = useState(false)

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
            <Link to="/login" className="nav-link" onClick={() => setMenuOpen(false)}>
              Login
            </Link>
            <Link to="/signup" className="btn btn-primary btn-sm" onClick={() => setMenuOpen(false)}>
              Sign Up
            </Link>
          </div>
        </nav>
        <div className="header-actions">
          <Link to="/login" className="nav-link">
            Login
          </Link>
          <Link to="/signup" className="btn btn-primary btn-sm">
            Sign Up
          </Link>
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
