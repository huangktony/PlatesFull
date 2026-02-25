import { useState, useEffect } from 'react'
import { useAuth } from '../context/AuthContext'
import { getProfile, updateProfile } from '../lib/profile'

export default function UserProfile() {
  const { user } = useAuth()
  const [profile, setProfile] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [editing, setEditing] = useState(false)
  const [saving, setSaving] = useState(false)
  const [form, setForm] = useState({})

  useEffect(() => {
    if (!user) return

    async function fetchProfile() {
      const { data, error: profileError } = await getProfile(user.id)

      if (profileError) {
        setError(profileError.message)
      } else {
        setProfile(data)
      }

      setLoading(false)
    }

    fetchProfile()
  }, [user])

  function startEditing() {
    setForm({
      first_name: profile?.first_name || '',
      last_name: profile?.last_name || '',
      phone_number: profile?.phone_number || '',
      address_line_1: profile?.address_line_1 || '',
      address_line_2: profile?.address_line_2 || '',
      city: profile?.city || '',
      state: profile?.state || '',
      postal_code: profile?.postal_code || '',
      country: profile?.country || '',
    })
    setEditing(true)
  }

  function cancelEditing() {
    setEditing(false)
    setError('')
  }

  async function handleSave(e) {
    e.preventDefault()
    setSaving(true)
    setError('')

    console.log('Saving with user id:', user.id)
    console.log('Form data:', form)
    const { data, error: saveError } = await updateProfile(user.id, form)
    console.log('Save response data:', data)
    console.log('Save response error:', saveError)

    if (saveError) {
      setError(saveError.message)
      setSaving(false)
      return
    }

    setProfile(data)
    setEditing(false)
    setSaving(false)
  }

  function updateField(field, value) {
    setForm((prev) => ({ ...prev, [field]: value }))
  }

  if (!user) return <p>Please log in to view your profile.</p>
  if (loading) return <p>Loading profile...</p>

  return (
    <div className="page">
      <div className="container">
        <h1 className="page-title">My Profile</h1>

        {error && <p style={{ color: 'red' }}>{error}</p>}

        {!editing ? (
          <div>
            <p><strong>Name:</strong> {profile?.first_name} {profile?.last_name}</p>
            <p><strong>Email:</strong> {user.email}</p>
            <p><strong>Phone:</strong> {profile?.phone_number || 'Not set'}</p>
            <p><strong>Address:</strong> {profile?.address_line_1 || 'Not set'}</p>
            {profile?.address_line_2 && <p><strong>Address 2:</strong> {profile.address_line_2}</p>}
            <p><strong>City:</strong> {profile?.city || 'Not set'}</p>
            <p><strong>State:</strong> {profile?.state || 'Not set'}</p>
            <p><strong>Postal Code:</strong> {profile?.postal_code || 'Not set'}</p>
            <p><strong>Country:</strong> {profile?.country || 'Not set'}</p>
            <button className="btn btn-primary" onClick={startEditing} style={{ marginTop: '1rem' }}>
              Edit Profile
            </button>
          </div>
        ) : (
          <form onSubmit={handleSave}>
            <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
              <div>
                <label><strong>First Name</strong></label>
                <input className="form-input" value={form.first_name} onChange={(e) => updateField('first_name', e.target.value)} />
              </div>
              <div>
                <label><strong>Last Name</strong></label>
                <input className="form-input" value={form.last_name} onChange={(e) => updateField('last_name', e.target.value)} />
              </div>
              <div>
                <label><strong>Phone</strong></label>
                <input className="form-input" value={form.phone_number} onChange={(e) => updateField('phone_number', e.target.value)} />
              </div>
              <div>
                <label><strong>Address</strong></label>
                <input className="form-input" value={form.address_line_1} onChange={(e) => updateField('address_line_1', e.target.value)} />
              </div>
              <div>
                <label><strong>Address 2</strong></label>
                <input className="form-input" value={form.address_line_2} onChange={(e) => updateField('address_line_2', e.target.value)} />
              </div>
              <div>
                <label><strong>City</strong></label>
                <input className="form-input" value={form.city} onChange={(e) => updateField('city', e.target.value)} />
              </div>
              <div>
                <label><strong>State</strong></label>
                <input className="form-input" value={form.state} onChange={(e) => updateField('state', e.target.value)} />
              </div>
              <div>
                <label><strong>Postal Code</strong></label>
                <input className="form-input" value={form.postal_code} onChange={(e) => updateField('postal_code', e.target.value)} />
              </div>
              <div>
                <label><strong>Country</strong></label>
                <input className="form-input" value={form.country} onChange={(e) => updateField('country', e.target.value)} />
              </div>
              <div style={{ display: 'flex', gap: '1rem', marginTop: '0.5rem' }}>
                <button type="submit" className="btn btn-primary" disabled={saving}>
                  {saving ? 'Saving...' : 'Save'}
                </button>
                <button type="button" className="btn" onClick={cancelEditing} disabled={saving}>
                  Cancel
                </button>
              </div>
            </div>
          </form>
        )}
      </div>
    </div>
  )
}