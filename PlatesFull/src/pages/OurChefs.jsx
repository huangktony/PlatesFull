import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { CHEFS, CITIES, CUISINES } from '../data'
import { fetchChefs, getChefImageUrl } from '../lib/chefs'
import { isSupabaseConfigured } from '../lib/supabase'
import { Cuisines } from '../lib/cuisines'
import { DollarSignIcon } from 'lucide-react'
const SERVICE_TYPES = ['Party', 'Weekly Meal Prep', 'Private Dinner', 'Event']

export default function OurChefs() {
  const [city, setCity] = useState('')
  const [cuisine, setCuisine] = useState('')
  const [budgetMin, setBudgetMin] = useState(50)
  const [budgetMax, setBudgetMax] = useState(1000)
  const [service, setService] = useState('')
  const [chefs, setChefs] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [cuisines, setCuisines] = useState({}); 
  useEffect(() => {
    if (isSupabaseConfigured()) {
      setLoading(true)
      setError(null)
      fetchChefs()
        .then(({ chefs: list, error: err }) => {
          setError(err?.message ?? null)
          // Use Supabase chefs when we have any; if no error but empty, show static data so the page isn’t empty
          setChefs(err ? [] : (list?.length ? list : CHEFS))
          console.log("Fetched chefs:", { chefs: list, error: err });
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
        .finally(() => {setLoading(false);})
    } else {
      setChefs(CHEFS)
      setLoading(false)
    }
  }, [])

  const filteredChefs = chefs.filter((chef) => {
    if (city && chef.location !== city) return false
    if (cuisine && !cuisines[chef.id]?.includes(cuisine)) return false
    // Only filter by budget when chef has a meaningful min price (0 or null = show in any budget)
    const min = chef.minPrice ?? 0
    if (min > 0 && (min < budgetMin || min > budgetMax)) return false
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
          {error && (
            <div className="chef-load-error" role="alert">
              <strong>Could not load chefs</strong>
              <pre className="chef-load-error-detail">{error}</pre>
              <p className="chef-load-error-hint">Check the browser console (F12 → Console) for full error details.</p>
            </div>
          )}
          {loading && (
            <p className="no-results">Loading chefs…</p>
          )}
          {!loading && !error && (
            <>
              <div className="chef-grid">
                {filteredChefs.map((chef) => (
                  <article key={chef.id} className="chef-card card">
                    <Link to={`/chefs/${chef.id}`} className="chef-card-link">
                      <div className="chef-card-image-wrap">
                        <img
                          src={getChefImageUrl(chef.image) || 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=600&h=600&fit=crop'}
                          alt=""
                          className="chef-card-image"
                        />
                        {chef.experience && (
                          <span className="chef-card-badge">{chef.experience}</span>
                        )}
                      </div>
                      <div className="chef-card-body flex flex-col flex-1">
                        <h3 className="chef-card-name">{chef.name}</h3>
                        {/* <p className="chef-card-tagline">{chef.headline}</p> */}
                        <div className="chef-card-cuisines flex-1">
                          {cuisines[chef.id]?.map((c) => (
                            <span key={c} className="chef-tag">{c}</span>
                          ))}
                        </div>
                        <div className="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                          <span className="flex flex-row gap-x-2 items-center text-sm font-medium text-gray-900">
                            <DollarSignIcon className="w-4 h-4 text-gray-500" />
                            <span>{chef.minPrice} <span className="text-gray-500 font-normal">per booking</span></span>
                          </span>
                          <span className="chef-card-cta text-sm font-semibold text-accent">View Profile</span>
                        </div>
                      </div>
                    </Link>
                  </article>
                ))}
              </div>
              {filteredChefs.length === 0 && (
                <p className="no-results">No chefs match your filters. Try adjusting your criteria.</p>
              )}
            </>
          )}
        </div>
      </section>
    </div>
  )
}
