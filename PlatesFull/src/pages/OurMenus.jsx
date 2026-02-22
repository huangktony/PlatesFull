import { Link } from 'react-router-dom'
import { MENU_EXPERIENCES } from '../data'

export default function OurMenus() {
  return (
    <div className="page page-menus">
      <header className="page-header hero-menus">
        <img
          src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200&h=600&fit=crop"
          alt=""
          className="absolute inset-0 w-full h-full object-cover"
          fetchPriority="high"
        />
        <div className="hero-menus-overlay" />
        <div className="container hero-menus-inner">
          <h1 className="page-title">Explore Our Chef Experiences</h1>
          <p className="page-subtitle">
            From weekly meal prep to full event catering — find the experience that fits.
          </p>
        </div>
      </header>

      <section className="section">
        <div className="container">
          <div className="menu-experience-grid">
            {MENU_EXPERIENCES.map((exp) => (
              <article key={exp.id} className="menu-experience-card card">
                <Link to={`/menus/${exp.id}`} className="menu-experience-link">
                  <div className="menu-experience-image-wrap">
                    <img src={exp.image} alt="" loading="lazy" decoding="async" />
                  </div>
                  <div className="menu-experience-body">
                    <h3 className="menu-experience-title">{exp.title}</h3>
                    <p className="menu-experience-desc">{exp.description}</p>
                    <p className="menu-experience-price">From £{exp.startingPrice}</p>
                    <span className="menu-experience-cta">View Details</span>
                  </div>
                </Link>
              </article>
            ))}
          </div>
        </div>
      </section>
    </div>
  )
}
