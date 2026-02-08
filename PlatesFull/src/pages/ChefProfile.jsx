import { useParams, Link } from 'react-router-dom'
import { CHEFS } from '../data'

export default function ChefProfile() {
  const { id } = useParams()
  const chef = CHEFS.find((c) => c.id === id)

  if (!chef) {
    return (
      <div className="container section">
        <p>Chef not found.</p>
        <Link to="/chefs">Back to chefs</Link>
      </div>
    )
  }

  return (
    <div className="page page-chef-profile">
      <header className="chef-hero">
        <div className="chef-hero-bg" style={{ backgroundImage: `url(${chef.image})` }} aria-hidden />
        <div className="chef-hero-overlay" />
        <div className="container chef-hero-inner">
          <h1 className="chef-hero-name">{chef.name}</h1>
          <p className="chef-hero-headline">{chef.headline}</p>
          <p className="chef-hero-location">{chef.location}</p>
          <div className="chef-hero-tags">
            {chef.cuisines.map((c) => (
              <span key={c} className="chef-tag">{c}</span>
            ))}
          </div>
          <p className="chef-hero-price">From £{chef.minPrice} per booking</p>
          <Link to={`/enquiry?chef=${chef.id}`} className="btn btn-primary btn-lg">
            Book Now
          </Link>
        </div>
      </header>

      <div className="container">
        <section className="section profile-section">
          <h2 className="section-title">About the Chef</h2>
          <p className="profile-bio">{chef.bio}</p>
        </section>

        <section className="section profile-section">
          <h2 className="section-title">Sample Menus</h2>
          <ul className="menu-list">
            {chef.sampleMenus.map((m) => (
              <li key={m}>{m}</li>
            ))}
          </ul>
        </section>

        <section className="section profile-section">
          <h2 className="section-title">Photo Gallery</h2>
          <div className="gallery-grid">
            {chef.gallery.map((src, i) => (
              <div key={i} className="gallery-item">
                <img src={src} alt="" />
              </div>
            ))}
          </div>
        </section>

        <section className="section profile-section">
          <h2 className="section-title">Reviews</h2>
          <div className="reviews-list">
            {chef.reviews.map((r, i) => (
              <div key={i} className="review-card card">
                <p className="review-stars">{'★'.repeat(r.rating)}</p>
                <p className="review-text">"{r.text}"</p>
                <footer className="review-meta">{r.author} · {r.date}</footer>
              </div>
            ))}
          </div>
        </section>

        <section className="section profile-section availability-preview">
          <h2 className="section-title">Availability</h2>
          <p className="page-subtitle">
            Calendar view and exact slots are shown when you send an enquiry. We’ll match you with this chef based on your date.
          </p>
          <Link to={`/enquiry?chef=${chef.id}`} className="btn btn-primary btn-lg">
            Send Enquiry
          </Link>
        </section>
      </div>
    </div>
  )
}
