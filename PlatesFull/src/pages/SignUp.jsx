import { Link } from 'react-router-dom'
import { CITIES } from '../data'

export default function SignUp() {
  return (
    <div className="page page-auth page-signup">
      <div className="auth-container auth-container-wide">
        <div className="auth-card card">
          <h1 className="auth-title">Create account</h1>
          <p className="auth-subtitle">Join Platesfull to book chefs and manage enquiries.</p>
          <form className="auth-form" onSubmit={(e) => e.preventDefault()}>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="first">First name</label>
                <input id="first" type="text" className="form-input" required />
              </div>
              <div>
                <label className="form-label" htmlFor="last">Last name</label>
                <input id="last" type="text" className="form-input" required />
              </div>
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="email">Email</label>
              <input id="email" type="email" className="form-input" required />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="phone">Phone</label>
              <input id="phone" type="tel" className="form-input" />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="address">Address</label>
              <input id="address" type="text" className="form-input" />
            </div>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="city">City</label>
                <select id="city" className="form-select">
                  <option value="">Select</option>
                  {CITIES.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="form-label" htmlFor="postcode">Postal code</label>
                <input id="postcode" type="text" className="form-input" placeholder="e.g. SW1A 1AA" />
              </div>
            </div>
            <button type="submit" className="btn btn-primary btn-lg btn-block">
              Create account
            </button>
            <p className="auth-footer">
              Already have an account? <Link to="/login">Login</Link>
            </p>
          </form>
        </div>
      </div>
    </div>
  )
}
