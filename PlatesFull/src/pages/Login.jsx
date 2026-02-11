import { useState } from 'react'
import { Link } from 'react-router-dom'
import './Login.css'

export default function Login() {
  const [email, setEmail] = useState('') // Initialize email state
  const [password, setPassword] = useState('') // Initialize password state
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState(false)
  const [error, setError] = useState('') // State for error messages
  const handleSubmit = (e) => { // Handle form submission so we don't do everything in line
    e.preventDefault()
    setError('') // Clear previous errors before validation
    setSuccess(false)

    if (!email || !password) { // Basic validation to check if fields are filled
      setError('Please fill in all fields.')
      return
    }

    if (!email.includes('@')) { // Simple email format check
      setError('Please enter a valid email.')
      return
    }

    if (password.length < 6) { // Check for minimum password length
      setError('Password must be at least 6 characters.')
      return
    }

    setLoading(true)
    setTimeout(() => {
      setLoading(false)
      setSuccess(true)
      console.log('Logged in:', email)
    }, 1500)
    // Supabase auth call will go here later
  }
  return (
    <div className="login-page">
      <div className="login-left">
        <h2 className="login-brand">PlatesFull</h2>
      </div>
      <div className="login-right">
        <div className="login-card">
          <h1 className="login-title">Welcome back</h1>
          <p className="login-subtitle">Log in to your account</p>

          {success && (
            <p style={{ color: 'green', textAlign: 'center' }}>Login successful!</p>
          )}

          <form className="login-form" onSubmit={handleSubmit} noValidate>
            {error && <p className="login-error">{error}</p>}

            <div className="login-field">
              <label htmlFor="login-email">Email</label>
              <input
                id="login-email"
                name="email"
                type="email"
                placeholder="you@example.com"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>

            <div className="login-field">
              <label htmlFor="login-password">Password</label>
              <input
                id="login-password"
                name="password"
                type="password"
                placeholder="••••••••"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>

            <button type="submit" className="login-btn" disabled={loading}>
              {loading ? 'Logging in...' : 'Login'}
            </button>

            <p className="login-footer">
              <Link to="/#forgot">Forgot password?</Link>
            </p>
            <p className="login-footer">
              Don't have an account? <Link to="/signup">Sign up</Link>
            </p>
          </form>
        </div>
      </div>
    </div>
  )
}
