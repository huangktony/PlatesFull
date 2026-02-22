import { useState } from 'react'
import { Link } from 'react-router-dom'
import { CHEFS } from '../data'
import { fetchChefs, getChefImageUrl } from '../lib/chefs'
import { isSupabaseConfigured } from '../lib/supabase'
import { Cuisines } from '../lib/cuisines'

const SEARCH_OPTIONS = ['Party', 'Weekly Meal Prep', 'Private Dinner', 'Event']
const VALUE_PROPS = [
  {
    title: 'Verified Chefs',
    description: 'Every chef is vetted, insured, and reviewed by real customers so you can book with confidence.',
    icon: '✓',
  },
  {
    title: 'Flexible Pricing',
    description: 'Choose from one-off dinners, weekly meal prep, or full event catering — no hidden fees.',
    icon: '£',
  },
  {
    title: 'Personalized Experiences',
    description: 'Menus tailored to your taste, dietary needs, and occasion. Your kitchen, your rules.',
    icon: '♥',
  },
  {
    title: 'We Handle the Cleanup',
    description: 'Your chef leaves your kitchen spotless. You just enjoy the meal.',
    icon: '◆',
  },
]
const TESTIMONIALS = [
  { quote: 'Finally, restaurant-quality food at home without the stress. Our chef was brilliant.', author: 'Sarah M.', location: 'Austin, TX', stars: 5 },
  { quote: 'Weekly meal prep has changed our lives. So easy to book and the food is incredible.', author: 'David K.', location: 'Cedar Park, TX', stars: 5 },
  { quote: 'The best anniversary dinner we could have asked for. Professional and delicious.', author: 'Emma L.', location: 'Georgetown, TX', stars: 5 },
]

export default function Home() {
  const [search, setSearch] = useState({ what: '', location: '' })
  const [featuredChefs, setFeaturedChefs] = useState(CHEFS.slice(0, FEATURED_LIMIT))
  const [cuisines, setCuisines] = useState({});
  useEffect(() => {
    if (isSupabaseConfigured()) {
      fetchChefs().then(({ chefs }) => {
        if (chefs?.length) setFeaturedChefs(chefs.slice(0, FEATURED_LIMIT))
        for (let chef of list) {
            if (chef.cuisines) {
              Cuisines.getAll().then((allCuisines) => {
                const chefCuisineNames = chef.cuisines
                  .map((id) => allCuisines.find((c) => c.cuisinesID == parseInt(id)))
                  .filter(Boolean)
                  .map((c) => c.cuisinesName);
                setCuisines(prev => ({ ...prev, [chef.id]: chefCuisineNames }));
              });
            }
          }
        }) 
    }
  }, [])

  return (
    <>
      <section className="hero hero-home">
        <div className="hero-bg" style={{ backgroundImage: 'url(https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=1200&h=800&fit=crop)' }} aria-hidden />
        <div className="hero-overlay" />
        <div className="container hero-inner">
          <h1 className="hero-title">Your Chef, Your Kitchen, Your Rules.</h1>
          <p className="hero-tagline">
            Hire a personal chef for events, parties, and any occasion!
          </p>
          <div className="hero-ctas">
            <Link to="/enquiry" className="btn btn-primary btn-lg">
              Book Now
            </Link>
            <Link to="/chefs" className="btn btn-primary btn-lg">
              Find My Local Chef
            </Link>
          </div>
        </div>
      </section>

      <section className="section search-section">
        <div className="container">
          <div className="search-card card">
            <h2 className="search-card-title">What are you looking for?</h2>
            <form
              className="search-form"
              onSubmit={(e) => e.preventDefault()}
            >
              <div className="search-form-row">
                <label className="form-label">Experience type</label>
                <select
                  className="form-select"
                  value={search.what}
                  onChange={(e) => setSearch((s) => ({ ...s, what: e.target.value }))}
                >
                  <option value="">Select...</option>
                  {SEARCH_OPTIONS.map((opt) => (
                    <option key={opt} value={opt}>{opt}</option>
                  ))}
                </select>
              </div>
              <div className="search-form-row">
                <label className="form-label">Location (city or postcode)</label>
                <input
                  type="text"
                  className="form-input"
                  placeholder="e.g. Austin/78705"
                  value={search.location}
                  onChange={(e) => setSearch((s) => ({ ...s, location: e.target.value }))}
                />
              </div>
              <Link to="/chefs" className="btn btn-primary btn-lg btn-block">
                Search
              </Link>
            </form>
          </div>
        </div>
      </section>

      <section className="section section-alt">
        <div className="container">
          <h2 className="section-title">Featured Chefs</h2>
          <p className="section-subtitle">
            Hand-picked professionals ready to bring restaurant-quality food to your home.
          </p>
          <div className="chef-grid">
            {featuredChefs.map((chef) => (
              <article key={chef.id} className="chef-card card">
                <Link to={`/chefs/${chef.id}`} className="chef-card-link">
                  <div className="chef-card-image-wrap">
                    <img
                      src={getChefImageUrl(chef.image) || 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=600&fit=crop'}
                      alt=""
                      className="chef-card-image"
                    />
                  </div>
                  <div className="chef-card-body">
                    <h3 className="chef-card-name">{chef.name}</h3>
                    <p className="chef-card-tagline">{chef.headline}</p>
                    <div className="chef-card-cuisines">
                     {cuisines[chef.id]?.map((c) => (
                            <span key={c} className="chef-tag">{c}</span>
                          ))}
                    </div>
                    <p className="chef-card-location">{chef.location}</p>
                    <p className="chef-card-min">From {chef.currency || '£'}{chef.minPrice}</p>
                    <span className="chef-card-cta">View Profile</span>
                  </div>
                </Link>
              </article>
            ))}
          </div>
          <div className="section-cta">
            <Link to="/chefs" className="btn btn-secondary">View all chefs</Link>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <h2 className="section-title">Why Platesfull?</h2>
          <div className="value-grid">
            {VALUE_PROPS.map((vp) => (
              <div key={vp.title} className="value-card card">
                <span className="value-icon" aria-hidden>{vp.icon}</span>
                <h3 className="value-title">{vp.title}</h3>
                <p className="value-desc">{vp.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="section section-alt trust-section">
        <div className="container">
          <h2 className="section-title">What our customers say</h2>
          <div className="testimonial-grid">
            {TESTIMONIALS.map((t, i) => (
              <blockquote key={i} className="testimonial-card card">
                <p className="testimonial-stars" aria-hidden>{'★'.repeat(t.stars)}</p>
                <p className="testimonial-quote">"{t.quote}"</p>
                <footer>
                  <cite>{t.author}</cite>, {t.location}
                </footer>
              </blockquote>
            ))}
          </div>
        </div>
      </section>
    </>
  )
}
