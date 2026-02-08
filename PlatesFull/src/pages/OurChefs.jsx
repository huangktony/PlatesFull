import { useState } from 'react'
import { Link } from 'react-router-dom'
import { CHEFS, CITIES, CUISINES } from '../data'

const SERVICE_TYPES = ['Party', 'Weekly Meal Prep', 'Private Dinner', 'Event']

export default function OurChefs() {
  const [city, setCity] = useState('')
  const [cuisine, setCuisine] = useState('')
  const [budgetMin, setBudgetMin] = useState(50)
  const [budgetMax, setBudgetMax] = useState(200)
  const [service, setService] = useState('')

  const filteredChefs = CHEFS.filter((chef) => {
    if (city && chef.location !== city) return false
    if (cuisine && !chef.cuisines.includes(cuisine)) return false
    if (chef.minPrice < budgetMin || chef.minPrice > budgetMax) return false
    return true
  })

  return (
    <div className="page page-chefs">
      <header className="page-header">
        <div className="container">
          <h1 className="page-title">Our Chefs</h1>
          <p className="page-subtitle">
            Browse verified personal chefs. Filter by location, cuisine, and budget.
          </p>
        </div>
      </header>

      <section className="section filter-section">
        <div className="container">
          <div className="filter-bar card">
            <div className="filter-grid">
              <div className="form-row">
                <label className="form-label">City</label>
                <select
                  className="form-select"
                  value={city}
                  onChange={(e) => setCity(e.target.value)}
                >
                  <option value="">All cities</option>
                  {CITIES.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div className="form-row">
                <label className="form-label">Cuisine</label>
                <select
                  className="form-select"
                  value={cuisine}
                  onChange={(e) => setCuisine(e.target.value)}
                >
                  <option value="">All cuisines</option>
                  {CUISINES.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div className="form-row">
                <label className="form-label">Budget range (£{budgetMin} – £{budgetMax})</label>
                <div className="range-inputs">
                  <input
                    type="range"
                    min="50"
                    max="300"
                    step="10"
                    value={budgetMin}
                    onChange={(e) => setBudgetMin(Number(e.target.value))}
                    className="range-slider"
                  />
                  <input
                    type="range"
                    min="50"
                    max="300"
                    step="10"
                    value={budgetMax}
                    onChange={(e) => setBudgetMax(Number(e.target.value))}
                    className="range-slider"
                  />
                </div>
              </div>
              <div className="form-row">
                <label className="form-label">Service type</label>
                <select
                  className="form-select"
                  value={service}
                  onChange={(e) => setService(e.target.value)}
                >
                  <option value="">Any</option>
                  {SERVICE_TYPES.map((s) => (
                    <option key={s} value={s}>{s}</option>
                  ))}
                </select>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="chef-grid">
            {filteredChefs.map((chef) => (
              <article key={chef.id} className="chef-card card">
                <Link to={`/chefs/${chef.id}`} className="chef-card-link">
                  <div className="chef-card-image-wrap">
                    <img src={chef.image} alt="" className="chef-card-image" />
                    <span className="chef-card-badge">{chef.experience}</span>
                  </div>
                  <div className="chef-card-body">
                    <h3 className="chef-card-name">{chef.name}</h3>
                    <p className="chef-card-tagline">{chef.headline}</p>
                    <div className="chef-card-cuisines">
                      {chef.cuisines.map((c) => (
                        <span key={c} className="chef-tag">{c}</span>
                      ))}
                    </div>
                    <p className="chef-card-min">From £{chef.minPrice}</p>
                    <span className="chef-card-cta">View Full Profile</span>
                  </div>
                </Link>
              </article>
            ))}
          </div>
          {filteredChefs.length === 0 && (
            <p className="no-results">No chefs match your filters. Try adjusting your criteria.</p>
          )}
        </div>
      </section>
    </div>
  )
}
