import { useState } from 'react'
import { Link } from 'react-router-dom'
import { CITIES } from '../data'

const SERVICE_TYPES = [
  'Private Dinner',
  'Weekly Meal Prep',
  'Event Catering',
  'Holiday Dining',
]
const FREQUENCIES = ['One-time', 'Weekly', 'Monthly']

function estimatePrice(guests, service, frequency) {
  let base = 80
  if (service === 'Event Catering') base = 200
  else if (service === 'Holiday Dining') base = 150
  else if (service === 'Private Dinner') base = 120
  const perGuest = base * 0.15
  let total = base + guests * perGuest
  if (frequency === 'Weekly') total *= 0.85
  if (frequency === 'Monthly') total *= 3.2
  const low = Math.round(total * 0.9)
  const high = Math.round(total * 1.15)
  return { low, high }
}

export default function Pricing() {
  const [guests, setGuests] = useState(4)
  const [service, setService] = useState('Private Dinner')
  const [city, setCity] = useState('')
  const [postcode, setPostcode] = useState('')
  const [frequency, setFrequency] = useState('One-time')
  const [submitted, setSubmitted] = useState(false)

  const { low, high } = estimatePrice(guests, service, frequency)

  const handleSubmit = (e) => {
    e.preventDefault()
    setSubmitted(true)
  }

  return (
    <div className="page page-pricing">
      <header className="page-header">
        <div className="container">
          <h1 className="page-title">Pricing</h1>
          <p className="page-subtitle">
            Get an estimate based on your party size, service type, and location.
          </p>
        </div>
      </header>

      <section className="section">
        <div className="container">
          <div className="pricing-layout">
            <div className="pricing-form-wrap card">
              <h2 className="section-title">Price estimator</h2>
              <form onSubmit={handleSubmit} className="pricing-form">
                <div className="form-row">
                  <label className="form-label">Number of guests</label>
                  <div className="stepper">
                    <button
                      type="button"
                      className="stepper-btn"
                      onClick={() => setGuests((g) => Math.max(1, g - 1))}
                      aria-label="Decrease"
                    >
                      −
                    </button>
                    <span className="stepper-value">{guests}</span>
                    <button
                      type="button"
                      className="stepper-btn"
                      onClick={() => setGuests((g) => Math.min(50, g + 1))}
                      aria-label="Increase"
                    >
                      +
                    </button>
                  </div>
                </div>
                <div className="form-row">
                  <label className="form-label">Service type</label>
                  <select
                    className="form-select"
                    value={service}
                    onChange={(e) => setService(e.target.value)}
                  >
                    {SERVICE_TYPES.map((s) => (
                      <option key={s} value={s}>{s}</option>
                    ))}
                  </select>
                </div>
                <div className="form-row">
                  <label className="form-label">City</label>
                  <select
                    className="form-select"
                    value={city}
                    onChange={(e) => setCity(e.target.value)}
                  >
                    <option value="">Select city</option>
                    {CITIES.map((c) => (
                      <option key={c} value={c}>{c}</option>
                    ))}
                  </select>
                </div>
                <div className="form-row">
                  <label className="form-label">Postal code</label>
                  <input
                    type="text"
                    className="form-input"
                    placeholder="e.g. SW1A 1AA"
                    value={postcode}
                    onChange={(e) => setPostcode(e.target.value)}
                  />
                </div>
                <div className="form-row">
                  <label className="form-label">Frequency</label>
                  <select
                    className="form-select"
                    value={frequency}
                    onChange={(e) => setFrequency(e.target.value)}
                  >
                    {FREQUENCIES.map((f) => (
                      <option key={f} value={f}>{f}</option>
                    ))}
                  </select>
                </div>
                <button type="submit" className="btn btn-primary btn-lg btn-block">
                  Get Price Estimate
                </button>
              </form>
            </div>
            <div className="pricing-result card">
              <h3 className="pricing-result-title">Your estimate</h3>
              {submitted ? (
                <>
                  <p className="pricing-result-range">
                    £{low} – £{high}
                  </p>
                  <p className="pricing-result-note">
                    Estimated range for {service.toLowerCase()} for {guests} guests. Final quote may vary by chef and menu.
                  </p>
                  <p className="pricing-result-included">
                    <strong>What's included:</strong> Chef time, menu design, shopping (ingredients can be itemised), cooking and serving, and cleanup.
                  </p>
                  <Link to="/book-now" className="btn btn-primary btn-lg btn-block">
                    Book Now
                  </Link>
                </>
              ) : (
                <p className="pricing-result-placeholder">
                  Fill in the form and click “Get Price Estimate” to see your range.
                </p>
              )}
            </div>
          </div>
        </div>
      </section>
    </div>
  )
}
