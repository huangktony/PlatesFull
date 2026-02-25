import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import './Login.css'
import { login } from '../lib/auth'

export default function Login() {
  const navigate = useNavigate()
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState('')

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')

    if (!email || !password) {
      setError('Please fill in all fields.')
      return
    }

    if (!email.includes('@')) {
      setError('Please enter a valid email.')
      return
    }

    if (password.length < 6) {
      setError('Password must be at least 6 characters.')
      return
    }

    setLoading(true)

    console.log('Attempting login with:', email)
    const result = await login(email, password)
    console.log('Supabase response:', result)

    if (result.error) {
      console.log('Login error:', result.error)
      setError(result.error.message)
      setLoading(false)
      return
    }

    console.log('Login success:', result.data)
    navigate('/')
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

          <form className="login-form" onSubmit={handleSubmit} noValidate>
            {error && <p className="login-error">{error}</p>}

            <div className="login-field">
              <label htmlFor="login-email">Email</label>
              <input
                id="login-email"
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