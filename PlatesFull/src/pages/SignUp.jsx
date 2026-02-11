import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { CITIES } from '../data'
import { signUp } from '../lib/auth'

export default function SignUp() {
  const [formData, setFormData] = useState({
    firstName: '',
    lastName: '',
    email: '',
    password: '',
    phone: '',
    address: '',
    city: '',
    postcode: '',
  })
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)
  const navigate = useNavigate()

  function updateField(field, value) {
    setFormData((prev) => ({ ...prev, [field]: value }))
  }

  async function handleSubmit(e) {
    e.preventDefault()
    setError(null)
    setLoading(true)
    const { data, error: authError } = await signUp(
      formData.email,
      formData.password,
      {
        full_name: `${formData.firstName} ${formData.lastName}`.trim(),
        first_name: formData.firstName,
        last_name: formData.lastName,
        phone: formData.phone || undefined,
        address: formData.address || undefined,
        city: formData.city || undefined,
        postcode: formData.postcode || undefined,
      }
    )
    setLoading(false)
    if (authError) {
      setError(authError.message ?? 'Sign up failed')
      return
    }
    if (data?.user) navigate('/', { replace: true })
  }

  return (
    <div className="page page-auth page-signup">
      <div className="auth-container auth-container-wide">
        <div className="auth-card card">
          <h1 className="auth-title">Create account</h1>
          <p className="auth-subtitle">Join Platesfull to book chefs and manage enquiries.</p>
          {error && (
            <div className="auth-error" role="alert">
              {error}
            </div>
          )}
          <form className="auth-form" onSubmit={handleSubmit}>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="first">First name</label>
                <input
                  id="first"
                  name="firstName"
                  type="text"
                  className="form-input"
                  value={formData.firstName}
                  onChange={(e) => updateField('firstName', e.target.value)}
                  required
                  autoComplete="given-name"
                  disabled={loading}
                />
              </div>
              <div>
                <label className="form-label" htmlFor="last">Last name</label>
                <input
                  id="last"
                  name="lastName"
                  type="text"
                  className="form-input"
                  value={formData.lastName}
                  onChange={(e) => updateField('lastName', e.target.value)}
                  required
                  autoComplete="family-name"
                  disabled={loading}
                />
              </div>
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="email">Email</label>
              <input
                id="email"
                name="email"
                type="email"
                className="form-input"
                value={formData.email}
                onChange={(e) => updateField('email', e.target.value)}
                required
                autoComplete="email"
                disabled={loading}
              />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="password">Password</label>
              <input
                id="password"
                name="password"
                type="password"
                className="form-input"
                value={formData.password}
                onChange={(e) => updateField('password', e.target.value)}
                required
                autoComplete="new-password"
                disabled={loading}
                minLength={6}
              />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="phone">Phone</label>
              <input
                id="phone"
                name="phone"
                type="tel"
                className="form-input"
                value={formData.phone}
                onChange={(e) => updateField('phone', e.target.value)}
                autoComplete="tel"
                disabled={loading}
              />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="address">Address</label>
              <input
                id="address"
                name="address"
                type="text"
                className="form-input"
                value={formData.address}
                onChange={(e) => updateField('address', e.target.value)}
                autoComplete="street-address"
                disabled={loading}
              />
            </div>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="city">City</label>
                <select
                  id="city"
                  name="city"
                  className="form-select"
                  value={formData.city}
                  onChange={(e) => updateField('city', e.target.value)}
                  disabled={loading}
                >
                  <option value="">Select</option>
                  {CITIES.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="form-label" htmlFor="postcode">Postal code</label>
                <input
                  id="postcode"
                  name="postcode"
                  type="text"
                  className="form-input"
                  placeholder="e.g. SW1A 1AA"
                  value={formData.postcode}
                  onChange={(e) => updateField('postcode', e.target.value)}
                  autoComplete="postal-code"
                  disabled={loading}
                />
              </div>
            </div>
            <button type="submit" className="btn btn-primary btn-lg btn-block" disabled={loading}>
              {loading ? 'Creating account…' : 'Create account'}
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
