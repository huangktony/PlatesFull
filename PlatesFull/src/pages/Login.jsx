import { Link } from 'react-router-dom'

export default function Login() {
  return (
    <div className="page page-auth page-login">
      <div className="auth-container">
        <div className="auth-card card">
          <h1 className="auth-title">Login</h1>
          <form className="auth-form" onSubmit={(e) => e.preventDefault()}>
            <div className="form-row">
              <label className="form-label" htmlFor="login-email">Email</label>
              <input
                id="login-email"
                type="email"
                className="form-input"
                placeholder="you@example.com"
                required
              />
            </div>
            <div className="form-row">
              <label className="form-label" htmlFor="login-password">Password</label>
              <input
                id="login-password"
                type="password"
                className="form-input"
                placeholder="••••••••"
                required
              />
            </div>
            <button type="submit" className="btn btn-primary btn-lg btn-block">
              Login
            </button>
            <p className="auth-footer">
              <Link to="/#forgot">Forgot password?</Link>
            </p>
          </form>
        </div>
      </div>
    </div>
  )
}
