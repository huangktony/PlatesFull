import { useParams, Link } from 'react-router-dom'
import { useState, useEffect } from 'react'
import { CHEFS } from '../data'
import { fetchChefById, getChefImageUrl } from '../lib/chefs'
import { isSupabaseConfigured } from '../lib/supabase'

export default function ChefProfile() {
  const { id } = useParams()
  const [chef, setChef] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)

  useEffect(() => {
    if (isSupabaseConfigured()) {
      setLoading(true)
      setError(null)
      fetchChefById(id)
        .then(({ chef: c, error: err }) => {
          setChef(c ?? null)
          setError(err?.message ?? null)
        })
        .finally(() => setLoading(false))
    } else {
      setChef(CHEFS.find((c) => c.id === id) ?? null)
      setLoading(false)
    }
  }, [id])

  if (loading) {
    return (
      <div className="container section">
        <p>Loading chef…</p>
      </div>
    )
  }

  if (error) {
    return (
      <div className="container section">
        <p>Could not load chef: {error}</p>
        <Link to="/chefs">Back to chefs</Link>
      </div>
    )
  }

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
        <div
            className="chef-hero-bg"
            style={{
              backgroundImage: `url(${getChefImageUrl(chef.image) || 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=1200&h=800&fit=crop'})`,
            }}
            aria-hidden
          />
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
          <p className="chef-hero-price">From {chef.currency || '£'}{chef.minPrice} per booking</p>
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

        {chef.sampleMenus?.length > 0 && (
          <section className="section profile-section">
            <h2 className="section-title">Sample Menus</h2>
            <ul className="menu-list">
              {chef.sampleMenus.map((m) => (
                <li key={m}>{m}</li>
              ))}
            </ul>
          </section>
        )}

        {chef.gallery?.length > 0 && (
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
        )}

        {chef.reviews?.length > 0 && (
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
        )}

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
