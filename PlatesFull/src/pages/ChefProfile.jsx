import { useParams, Link } from 'react-router-dom'
import { useState, useEffect } from 'react'
import { CHEFS } from '../data'
import { fetchChefById, getChefImageUrl } from '../lib/chefs'
import { isSupabaseConfigured } from '../lib/supabase'
import { Cuisines } from '../lib/cuisines'
import { City } from '../lib/city'
import { DollarSignIcon, LocationEditIcon } from 'lucide-react'
import BookNowModal from '../components/BookNowModal'

export default function ChefProfile() {
  const { id } = useParams()
  const [chef, setChef] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [cuisines, setCuisines] = useState([])
  const [locations, setLocations] = useState([])
  const [showBooking, setShowBooking] = useState(false)

  useEffect(() => {
    if (isSupabaseConfigured()) {
      setLoading(true)
      setError(null)
      fetchChefById(id)
        .then(({ chef: c, error: err }) => {
          setChef(c ?? null)
          setError(err?.message ?? null)
          console.log(`Fetched chef ${id}:`, { chef: c, error: err });

          if (c?.cuisines) {
            Cuisines.getAll().then((allCuisines) => {
              const chefCuisineNames = c.cuisines
                .map((id) => allCuisines.find((c) => c.cuisinesID == parseInt(id)))
                .filter(Boolean)
                .map((c) => c.cuisinesName);
              console.log("Cuisine Names" + chefCuisineNames);
              setCuisines(chefCuisineNames);
            });
          }

          console.log("Chef city IDs:", c?.cityIds);
          if (c?.cityIds) {
            console.log(c.cityIds)
            City.getAll().then((allCities) => {
              const chefCityNames = c.cityIds
                .map((id) => allCities.find((c) => c.cityID == parseInt(id)))
                .filter(Boolean)
                .map((c) => c.cityName);
              setLocations(chefCityNames);
            });
          }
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
          {/* <p className="chef-hero-headline">{chef.headline}</p> */}
          <p className="chef-hero-location">{chef.location}</p>
          <div className="chef-hero-tags">
            {cuisines.map((c) => (
              <span key={c} className="chef-tag">{c}</span>
            ))}
          </div>
          <span className="chef-hero-price flex gap-2">Minimum <DollarSignIcon className="chef-hero-price-icon" /> <div>{chef.minPrice}</div> per booking</span>
          <button className="btn btn-primary btn-lg" onClick={() => setShowBooking(true)}>
            Book Now
          </button>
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

        <section className="section profile-section">
          {locations.length > 0 && (
            <>
              <h2 className="section-title">Available Locations</h2>
              <div className="flex flex-wrap gap-2 text-sm text-gray-600">
                {locations.map((c) => (
                  <span key={c} className="flex items-center gap-1 bg-stone-100 px-3 py-1 rounded-full border border-stone-200">
                    <LocationEditIcon size={14} />
                    <span>{c}</span>
                  </span>
                ))}
              </div>
            </>
          )}
        </section>

        <section className="section profile-section availability-preview">
          <h2 className="section-title">Availability</h2>
          <p className="page-subtitle">
            Calendar view and exact slots are shown when you book. We’ll match you with this chef based on your date.
          </p>
          <button className="btn btn-primary btn-lg" onClick={() => setShowBooking(true)}>
            Book Now
          </button>
        </section>
      </div>
      <BookNowModal
        isOpen={showBooking}
        onClose={() => setShowBooking(false)}
        chef={chef}
      />
    </div>
  )
}
