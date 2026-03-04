import { useState, useEffect, useRef, useMemo } from 'react'
import { Link } from 'react-router-dom'
import { CHEFS, CITIES, CUISINES } from '../data'
import { fetchChefs, getChefImageUrl } from '../lib/chefs'
import { isSupabaseConfigured } from '../lib/supabase'
import { Cuisines } from '../lib/cuisines'

import { DollarSignIcon } from 'lucide-react'

const SERVICE_TYPES = ['Party', 'Weekly Meal Prep', 'Private Dinner', 'Event']

/* ── tiny multi-select dropdown ─────────────────────────── */
function MultiSelect({ label, options, selected, onChange, placeholder }) {
  const [open, setOpen] = useState(false)
  const ref = useRef(null)

  useEffect(() => {
    function handleClick(e) {
      if (ref.current && !ref.current.contains(e.target)) setOpen(false)
    }
    document.addEventListener('mousedown', handleClick)
    return () => document.removeEventListener('mousedown', handleClick)
  }, [])

  const toggle = (val) => {
    onChange(
      selected.includes(val)
        ? selected.filter((v) => v !== val)
        : [...selected, val],
    )
  }

  return (
    <div className="form-row" ref={ref}>
      <label className="form-label">{label}</label>
      <button
        type="button"
        className="ms-trigger"
        onClick={() => setOpen((o) => !o)}
      >
        {selected.length === 0 ? (
          <span className="ms-placeholder">{placeholder}</span>
        ) : (
          <span className="ms-summary">{selected.length} selected</span>
        )}
        <span className={`ms-arrow ${open ? 'ms-arrow-up' : ''}`}>&#9662;</span>
      </button>

      {selected.length > 0 && (
        <div className="ms-chips">
          {selected.map((val) => (
            <span key={val} className="ms-chip">
              {val}
              <button
                type="button"
                className="ms-chip-x"
                onClick={() => toggle(val)}
                aria-label={`Remove ${val}`}
              >
                &times;
              </button>
            </span>
          ))}
        </div>
      )}

      {open && (
        <div className="ms-dropdown">
          {options.map((opt) => (
            <label key={opt} className="ms-option">
              <input
                type="checkbox"
                checked={selected.includes(opt)}
                onChange={() => toggle(opt)}
              />
              <span>{opt}</span>
            </label>
          ))}
        </div>
      )}
    </div>
  )
}

/* ── main page ──────────────────────────────────────────── */
export default function OurChefs() {
  const [selectedCities, setSelectedCities] = useState([])
  const [selectedCuisines, setSelectedCuisines] = useState([])
  const [budgetMin, setBudgetMin] = useState(0)
  const [budgetMax, setBudgetMax] = useState(1000)
  const [service, setService] = useState('')
  const [chefs, setChefs] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [cuisineMap, setCuisineMap] = useState({})

  useEffect(() => {
    if (isSupabaseConfigured()) {
      setLoading(true)
      setError(null)
      fetchChefs()
        .then(({ chefs: list, error: err }) => {
          setError(err?.message ?? null)
          setChefs(err ? [] : (list?.length ? list : CHEFS))
          for (let chef of (list || [])) {
            if (chef.cuisines) {
              Cuisines.getAll().then((allCuisines) => {
                const chefCuisineNames = chef.cuisines
                  .map((id) => allCuisines.find((c) => c.cuisinesID == parseInt(id)))
                  .filter(Boolean)
                  .map((c) => c.cuisinesName)
                setCuisineMap((prev) => ({ ...prev, [chef.id]: chefCuisineNames }))
              })
            }
          }
        })
        .finally(() => setLoading(false))
    } else {
      setChefs(CHEFS)
      setLoading(false)
    }
  }, [])

  /* derive unique city names from loaded chefs */
  const availableCities = useMemo(() => {
    const set = new Set()
    chefs.forEach((c) => {
      if (c.cityNames?.length) c.cityNames.forEach((n) => set.add(n))
      else if (c.location) c.location.split(', ').forEach((n) => set.add(n))
    })
    const fromData = [...set].sort()
    return fromData.length ? fromData : CITIES
  }, [chefs])

  /* derive unique cuisine names from resolved cuisine map */
  const availableCuisines = useMemo(() => {
    const set = new Set()
    Object.values(cuisineMap).forEach((names) =>
      names.forEach((n) => set.add(n)),
    )
    const fromMap = [...set].sort()
    return fromMap.length ? fromMap : CUISINES
  }, [cuisineMap])

  /* filtering logic */
  const filteredChefs = useMemo(() => {
    return chefs.filter((chef) => {
      // City multi-select
      if (selectedCities.length > 0) {
        const chefCities = chef.cityNames?.length
          ? chef.cityNames
          : chef.location
            ? chef.location.split(', ')
            : []
        if (!chefCities.some((c) => selectedCities.includes(c))) return false
      }

      // Cuisine multi-select
      if (selectedCuisines.length > 0) {
        const chefCuisines = cuisineMap[chef.id] || []
        if (!chefCuisines.some((c) => selectedCuisines.includes(c))) return false
      }

      // Budget range (skip chefs with 0/null minPrice — always show them)
      const min = chef.minPrice ?? 0
      if (min > 0 && (min < budgetMin || min > budgetMax)) return false

      // Service type (filter only when chef has serviceTypes data)
      if (service && chef.serviceTypes) {
        if (!chef.serviceTypes.includes(service)) return false
      }

      return true
    })
  }, [chefs, selectedCities, selectedCuisines, budgetMin, budgetMax, service, cuisineMap])

  const activeFilterCount =
    selectedCities.length +
    selectedCuisines.length +
    (budgetMin > 0 || budgetMax < 1000 ? 1 : 0) +
    (service ? 1 : 0)

  const clearFilters = () => {
    setSelectedCities([])
    setSelectedCuisines([])
    setBudgetMin(0)
    setBudgetMax(1000)
    setService('')
  }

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
            <div className="filter-bar-header">
              <h2 className="filter-bar-title">Filters</h2>
              {activeFilterCount > 0 && (
                <button type="button" className="filter-clear-btn" onClick={clearFilters}>
                  Clear all ({activeFilterCount})
                </button>
              )}
            </div>

            <div className="filter-grid">
              <MultiSelect
                label="Cuisine"
                options={availableCuisines}
                selected={selectedCuisines}
                onChange={setSelectedCuisines}
                placeholder="All cuisines"
              />

              <MultiSelect
                label="City"
                options={availableCities}
                selected={selectedCities}
                onChange={setSelectedCities}
                placeholder="All cities"
              />

              <div className="form-row">
                <label className="form-label">
                  Price range: ${budgetMin} – ${budgetMax}
                </label>
                <div className="range-group">
                  <div className="range-row">
                    <span className="range-label">Min</span>
                    <input
                      type="range"
                      min="0"
                      max="1000"
                      step="10"
                      value={budgetMin}
                      onChange={(e) => {
                        const v = Number(e.target.value)
                        setBudgetMin(Math.min(v, budgetMax))
                      }}
                      className="range-slider"
                    />
                    <span className="range-value">${budgetMin}</span>
                  </div>
                  <div className="range-row">
                    <span className="range-label">Max</span>
                    <input
                      type="range"
                      min="0"
                      max="1000"
                      step="10"
                      value={budgetMax}
                      onChange={(e) => {
                        const v = Number(e.target.value)
                        setBudgetMax(Math.max(v, budgetMin))
                      }}
                      className="range-slider"
                    />
                    <span className="range-value">${budgetMax}</span>
                  </div>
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
          {!loading && !error && (
            <p className="results-count">
              Showing {filteredChefs.length} chef{filteredChefs.length !== 1 ? 's' : ''}
            </p>
          )}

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
                          {cuisineMap[chef.id]?.map((c) => (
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
