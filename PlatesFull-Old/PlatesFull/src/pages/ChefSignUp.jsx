import { Link } from 'react-router-dom'
import { CITIES, CUISINES } from '../data'

export default function ChefSignUp() {
  return (
    <div className="page page-auth page-chef-signup">
      <div className="auth-container auth-container-wide">
        <div className="auth-card card">
          <h1 className="auth-title">Join Our Chef Network</h1>
          <p className="auth-subtitle">
            Apply to become a Platesfull chef. We’ll review your application and get in touch.
          </p>
          <form className="auth-form" onSubmit={(e) => e.preventDefault()}>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="cfirst">First name</label>
                <input id="cfirst" type="text" className="form-input" required />
              </div>
              <div>
                <label className="form-label" htmlFor="clast">Last name</label>
                <input id="clast" type="text" className="form-input" required />
              </div>
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="cemail">Email</label>
              <input id="cemail" type="email" className="form-input" required />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="cphone">Phone</label>
              <input id="cphone" type="tel" className="form-input" required />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="ccity">City</label>
              <select id="ccity" className="form-select" required>
                <option value="">Select</option>
                {CITIES.map((c) => (
                  <option key={c} value={c}>{c}</option>
                ))}
              </select>
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="experience">Years of experience</label>
              <input
                id="experience"
                type="number"
                min={1}
                max={50}
                className="form-input"
                placeholder="e.g. 10"
                required
              />
            </div>
            <div className="form-row">
              <label className="form-label">Cuisine specialties</label>
              <div className="form-chips">
                {CUISINES.map((c) => (
                  <label key={c} className="form-option form-option-chip">
                    <input type="checkbox" name="cuisines" value={c} />
                    <span>{c}</span>
                  </label>
                ))}
              </div>
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="bio">Short bio</label>
              <textarea
                id="bio"
                className="form-textarea"
                placeholder="Tell us about your background, style, and what you love to cook."
                rows={4}
                required
              />
            </div>
            <button type="submit" className="btn btn-primary btn-lg btn-block">
              Submit application
            </button>
            <p className="auth-footer">
              Want to book a chef instead? <Link to="/">Back to home</Link>
            </p>
          </form>
        </div>
      </div>
    </div>
  )
}
