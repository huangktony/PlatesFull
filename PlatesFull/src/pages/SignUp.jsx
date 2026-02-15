import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { CITIES, US_STATES, COUNTRIES } from '../data'
import { signUp } from '../lib/auth'

const DEFAULT_COUNTRY = 'United States Of America'

export default function SignUp() {
  const [formData, setFormData] = useState({
    firstName: '',
    lastName: '',
    email: '',
    phoneCountryCode: '+1',
    phoneNumber: '',
    addressLine1: '',
    addressLine2: '',
    city: '',
    postalCode: '',
    state: '',
    country: DEFAULT_COUNTRY,
    password: '',
    confirmPassword: '',
    acceptedTerms: false,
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

    // Validation
    if (!formData.firstName?.trim()) {
      setError('First Name is required.')
      setLoading(false)
      return
    }
    if (!formData.lastName?.trim()) {
      setError('Last Name is required.')
      setLoading(false)
      return
    }
    if (!formData.email?.trim()) {
      setError('Email Address is required.')
      setLoading(false)
      return
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
      setError('Please enter a valid email address.')
      setLoading(false)
      return
    }
    if (!formData.phoneNumber?.trim()) {
      setError('Phone No is required.')
      setLoading(false)
      return
    }
    if (!formData.addressLine1?.trim()) {
      setError('Address Line 1 is required.')
      setLoading(false)
      return
    }
    if (!formData.city) {
      setError('Please select a City.')
      setLoading(false)
      return
    }
    if (!formData.postalCode?.trim()) {
      setError('Postal Code is required.')
      setLoading(false)
      return
    }
    if (!formData.state) {
      setError('Please select a State.')
      setLoading(false)
      return
    }
    if (!formData.country) {
      setError('Please select a Country.')
      setLoading(false)
      return
    }
    if (!formData.password) {
      setError('Password is required.')
      setLoading(false)
      return
    }
    if (formData.password.length < 6) {
      setError('Password must be at least 6 characters.')
      setLoading(false)
      return
    }
    if (formData.password !== formData.confirmPassword) {
      setError('Re-type Password must match Password.')
      setLoading(false)
      return
    }
    if (!formData.acceptedTerms) {
      setError('You must be at least 21 and accept the Terms & Conditions.')
      setLoading(false)
      return
    }

    const { data, error: authError } = await signUp(
      formData.email.trim(),
      formData.password,
      {
        full_name: `${formData.firstName} ${formData.lastName}`.trim(),
        first_name: formData.firstName.trim(),
        last_name: formData.lastName.trim(),
        phone_country_code: formData.phoneCountryCode,
        phone_number: formData.phoneNumber.trim(),
        address_line_1: formData.addressLine1.trim(),
        address_line_2: formData.addressLine2?.trim() || null,
        city: formData.city,
        postal_code: formData.postalCode.trim(),
        state: formData.state,
        country: formData.country,
        accepted_terms_at: formData.acceptedTerms ? new Date().toISOString() : null,
      }
    )

    if (authError) {
      setError(authError.message ?? 'Sign up failed')
      setLoading(false)
      return
    }

    if (data?.user) {
      navigate('/', { replace: true })
    }

    setLoading(false)
  }

  return (
    <div className="page page-auth page-signup">
      <div className="auth-container auth-container-wide">
        <div className="auth-card card">
          <h1 className="auth-title">Create New Account</h1>
          <p className="auth-subtitle">Please enter below details to register. * All fields are mandatory.</p>

          {error && (
            <div className="auth-error" role="alert">
              {error}
            </div>
          )}

          <form className="auth-form" onSubmit={handleSubmit} noValidate>
            <div className="form-row form-row-split">
              <div>
                <label className="form-label" htmlFor="first">First Name *</label>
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
                <label className="form-label" htmlFor="last">Last Name *</label>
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
              <label className="form-label" htmlFor="email">Email Address *</label>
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

            <div className="form-row form-row-phone">
              <label className="form-label" htmlFor="phone">Phone No *</label>
              <div className="form-phone-wrap">
                <input
                  aria-label="Country code"
                  type="text"
                  className="form-input form-input-phone-prefix"
                  value={formData.phoneCountryCode}
                  onChange={(e) => updateField('phoneCountryCode', e.target.value)}
                  disabled={loading}
                />
                <input
                  id="phone"
                  name="phone"
                  type="tel"
                  className="form-input form-input-phone"
                  placeholder="Phone number"
                  value={formData.phoneNumber}
                  onChange={(e) => updateField('phoneNumber', e.target.value)}
                  required
                  autoComplete="tel-national"
                  disabled={loading}
                />
              </div>
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="address1">Address Line 1 *</label>
              <input
                id="address1"
                name="addressLine1"
                type="text"
                className="form-input"
                placeholder="Ex: Apartment Name & Unit No"
                value={formData.addressLine1}
                onChange={(e) => updateField('addressLine1', e.target.value)}
                required
                autoComplete="address-line1"
                disabled={loading}
              />
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="address2">Address Line 2</label>
              <input
                id="address2"
                name="addressLine2"
                type="text"
                className="form-input"
                value={formData.addressLine2}
                onChange={(e) => updateField('addressLine2', e.target.value)}
                autoComplete="address-line2"
                disabled={loading}
              />
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="city">City *</label>
              <select
                id="city"
                name="city"
                className="form-select"
                value={formData.city}
                onChange={(e) => updateField('city', e.target.value)}
                required
                disabled={loading}
              >
                <option value="">Select City</option>
                {CITIES.map((c) => (
                  <option key={c} value={c}>{c}</option>
                ))}
              </select>
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="postalCode">Postal Code *</label>
              <input
                id="postalCode"
                name="postalCode"
                type="text"
                className="form-input"
                placeholder="e.g. 78701"
                value={formData.postalCode}
                onChange={(e) => updateField('postalCode', e.target.value)}
                required
                autoComplete="postal-code"
                disabled={loading}
              />
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="state">State *</label>
              <select
                id="state"
                name="state"
                className="form-select"
                value={formData.state}
                onChange={(e) => updateField('state', e.target.value)}
                required
                disabled={loading}
              >
                <option value="">Select</option>
                {US_STATES.map((s) => (
                  <option key={s} value={s}>{s}</option>
                ))}
              </select>
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="country">Country *</label>
              <select
                id="country"
                name="country"
                className="form-select"
                value={formData.country}
                onChange={(e) => updateField('country', e.target.value)}
                required
                disabled={loading}
              >
                {COUNTRIES.map((c) => (
                  <option key={c} value={c}>{c}</option>
                ))}
              </select>
            </div>

            <div className="form-row">
              <label className="form-label" htmlFor="password">Password *</label>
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
              <label className="form-label" htmlFor="confirmPassword">Re-type Password *</label>
              <input
                id="confirmPassword"
                name="confirmPassword"
                type="password"
                className="form-input"
                value={formData.confirmPassword}
                onChange={(e) => updateField('confirmPassword', e.target.value)}
                required
                autoComplete="new-password"
                disabled={loading}
                minLength={6}
              />
            </div>

            <div className="form-row form-row-checkbox">
              <label className="form-option">
                <input
                  type="checkbox"
                  name="acceptedTerms"
                  checked={formData.acceptedTerms}
                  onChange={(e) => updateField('acceptedTerms', e.target.checked)}
                  disabled={loading}
                />
                <span>
                  I am at least 21 years old and accept the online{' '}
                  <a href="/terms" target="_blank" rel="noopener noreferrer">Terms &amp; Conditions</a>.
                </span>
              </label>
            </div>

            <div className="form-row form-row-recaptcha">
              <div className="recaptcha-placeholder" aria-hidden>
                recaptcha placeholder
              </div>
            </div>

            <button type="submit" className="btn btn-primary btn-lg btn-block" disabled={loading}>
              {loading ? 'Signing up…' : 'Sign Up'}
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
