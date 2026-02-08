import { Link } from 'react-router-dom'

const NAV_LINKS = [
  { label: 'Home', to: '/' },
  { label: 'Our Chefs', to: '/chefs' },
  { label: 'Our Menus', to: '/menus' },
  { label: 'Pricing', to: '/pricing' },
  { label: 'Enquiry', to: '/enquiry' },
]

const SUPPORTED_CITIES =
  'London, Manchester, Birmingham, Leeds, Bristol, Edinburgh, Glasgow, Liverpool, Sheffield, Newcastle'

export default function Footer() {
  return (
    <footer className="site-footer">
      <div className="container">
        <div className="site-footer-grid">
          <div className="site-footer-brand">
            <Link to="/" className="logo-text-footer">
              Platesfull
            </Link>
            <p className="site-footer-tagline">Your chef, your kitchen, your rules.</p>
            <div className="site-footer-contact">
              <a href="mailto:hello@platesfull.com">hello@platesfull.com</a>
              <a href="tel:+4402012345678">+44 (0)20 1234 5678</a>
            </div>
          </div>
          <div className="site-footer-links">
            <p className="site-footer-heading">Explore</p>
            {NAV_LINKS.map((link) => (
              <Link key={link.to} to={link.to}>
                {link.label}
              </Link>
            ))}
          </div>
          <div className="site-footer-links">
            <p className="site-footer-heading">Support</p>
            <Link to="/faq">FAQ</Link>
            <Link to="/chef-signup">Become a chef</Link>
            <a href="/#privacy">Privacy Policy</a>
            <a href="/#terms">Terms of Use</a>
          </div>
          <div className="site-footer-cities">
            <p className="site-footer-heading">We're in</p>
            <p className="site-footer-cities-list">{SUPPORTED_CITIES}</p>
            <div className="site-footer-social" aria-label="Social links">
              <a href="#" aria-label="Instagram">IG</a>
              <a href="#" aria-label="Facebook">FB</a>
              <a href="#" aria-label="Twitter">TW</a>
            </div>
          </div>
        </div>
        <p className="site-footer-copy">
          © {new Date().getFullYear()} Platesfull. All rights reserved.
        </p>
      </div>
    </footer>
  )
}
