import { Link } from 'react-router-dom'

const NAV_LINKS = [
  { label: 'Home', to: '/' },
  { label: 'Our Chefs', to: '/chefs' },
  { label: 'Our Menus', to: '/menus' },
  { label: 'Book Now', to: '/book-now' },
]

const SOCIAL_LINKS = [
  { label: 'Facebook', href: 'https://www.facebook.com/profile.php?id=61561139441687', icon: 'FB' },
  { label: 'Instagram', href: 'https://www.instagram.com/the.platesfull/', icon: 'IG' },
  { label: 'LinkedIn', href: 'https://www.linkedin.com/company/platesfull/', icon: 'LI' },
]

const SUPPORTED_CITIES = "Austin, Cedar Park, Dripping Springs, Elgin, Georgetown, Leander, Liberty Hill, Pflugerville, Round Rock, Dallas, Houston, San Antonio, San Diego, New York"

export default function Footer() {
  return (
    <footer className="site-footer">
      <div className="container">
        <div className="site-footer-grid">
          <div className="site-footer-brand">
            <Link to="/" className="logo-text-footer">
              Platesfull
            </Link>
            <p className="site-footer-tagline">Connecting chefs &amp; home cooks to consumers.</p>
            <div className="site-footer-contact">
              <a href="mailto:info@platesfull.com">info@platesfull.com</a>
              <a href="sms:+15122560732">+1 (512) 256-0732</a>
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
            <Link to="/chef-signup">Become a Chef</Link>
            <a href="https://uat3.platesfull.com/privacy">Privacy Policy</a>
            <a href="https://uat3.platesfull.com/terms">Terms of Use</a>
            <a href="https://uat3.platesfull.com/our-story">Our Story</a>
            <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank" rel="noopener noreferrer">Gift Card</a>
          </div>
          <div className="site-footer-cities">
            <p className="site-footer-heading">We're In</p>
            <p className="site-footer-cities-list">{SUPPORTED_CITIES}</p>
            <div className="site-footer-social" aria-label="Social links">
              {SOCIAL_LINKS.map((s) => (
                <a key={s.label} href={s.href} target="_blank" rel="noopener noreferrer" aria-label={s.label}>
                  {s.icon}
                </a>
              ))}
            </div>
          </div>
        </div>
        <p className="site-footer-copy">
          © {new Date().getFullYear()} Platesfull.com. All rights reserved.
        </p>
      </div>
    </footer>
  )
}
