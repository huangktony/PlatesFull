/**
 * PlatesFull PHP API Client
 *
 * Fetches data from the legacy PHP JSON endpoints.
 * In development, Vite proxy forwards /api/* to the PHP server.
 * In production, same-origin requests hit the PHP backend directly.
 */

const API_BASE = '/api/v1'

/**
 * Generic fetch wrapper with credentials (for PHP sessions / cookies).
 */
async function apiFetch(endpoint, options = {}) {
  const url = `${API_BASE}${endpoint}`
  const res = await fetch(url, {
    credentials: 'include', // send session cookies
    headers: {
      'Content-Type': 'application/json',
      ...options.headers,
    },
    ...options,
  })

  if (!res.ok) {
    const body = await res.json().catch(() => ({}))
    throw new Error(body.error || `API error ${res.status}`)
  }

  return res.json()
}

/**
 * GET /api/v1/homepage/data.php
 * Returns combined homepage data.
 */
export async function fetchHomepageData() {
  return apiFetch('/homepage/data.php')
}

/**
 * POST /api/v1/homepage/enquiry.php
 * Submit a "Get a Free Quote" form.
 */
export async function submitEnquiry(formData, csrfToken) {
  return apiFetch('/homepage/enquiry.php', {
    method: 'POST',
    headers: {
      'X-CSRF-Token': csrfToken,
    },
    body: JSON.stringify({
      ...formData,
      csrf_token: csrfToken,
    }),
  })
}

/**
 * GET /api/v1/auth/session.php
 * Returns the current PHP session state.
 */
export async function fetchSession() {
  return apiFetch('/auth/session.php')
}
