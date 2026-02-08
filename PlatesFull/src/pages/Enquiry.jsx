import { useState } from 'react'
import { useSearchParams } from 'react-router-dom'

const STEPS = ['Event details', 'Guests & dietary', 'Contact & notes']
const EVENT_TYPES = ['Private dinner', 'Party / event', 'Weekly meal prep', 'Other']

export default function Enquiry() {
  const [searchParams] = useSearchParams()
  const preselectedChef = searchParams.get('chef')
  const [step, setStep] = useState(1)
  const [submitted, setSubmitted] = useState(false)
  const [form, setForm] = useState({
    eventType: '',
    date: '',
    time: '',
    guests: '',
    dietary: '',
    kitchenNotes: '',
    name: '',
    email: '',
    phone: '',
    instructions: '',
  })

  const handleSubmit = (e) => {
    e.preventDefault()
    if (step < 3) {
      setStep((s) => s + 1)
      return
    }
    setSubmitted(true)
  }

  if (submitted) {
    return (
      <div className="page page-enquiry">
        <div className="container section">
          <div className="success-card card" style={{ maxWidth: 480, margin: '0 auto', padding: 'var(--space-2xl)', textAlign: 'center' }}>
            <h2 className="section-title">Enquiry sent</h2>
            <p className="page-subtitle">
              Thank you. We’ll match you with a chef and get back to you within 24 hours.
            </p>
          </div>
        </div>
      </div>
    )
  }

  return (
    <div className="page page-enquiry">
      <header className="page-header">
        <div className="container">
          <h1 className="page-title">Enquiry / Booking</h1>
          <p className="page-subtitle">
            Tell us about your occasion and we’ll find the right chef for you.
          </p>
          <div className="progress-steps">
            {STEPS.map((label, i) => (
              <div
                key={label}
                className={`progress-step ${i + 1 <= step ? 'active' : ''}`}
              >
                <span className="progress-step-num">{i + 1}</span>
                <span className="progress-step-label">{label}</span>
              </div>
            ))}
          </div>
        </div>
      </header>

      <section className="section">
        <div className="container">
          <form onSubmit={handleSubmit} className="enquiry-form card">
            {preselectedChef && (
              <p className="form-note">You’re enquiring about a specific chef. We’ll prioritise matching you with them.</p>
            )}
            {step === 1 && (
              <>
                <div className="form-row">
                  <label className="form-label">Event type</label>
                  <div className="form-options">
                    {EVENT_TYPES.map((opt) => (
                      <label key={opt} className="form-option">
                        <input
                          type="radio"
                          name="eventType"
                          value={opt}
                          checked={form.eventType === opt}
                          onChange={() => setForm((f) => ({ ...f, eventType: opt }))}
                        />
                        <span>{opt}</span>
                      </label>
                    ))}
                  </div>
                </div>
                <div className="form-row form-row-split">
                  <div>
                    <label className="form-label">Date</label>
                    <input
                      type="date"
                      className="form-input"
                      value={form.date}
                      onChange={(e) => setForm((f) => ({ ...f, date: e.target.value }))}
                    />
                  </div>
                  <div>
                    <label className="form-label">Time</label>
                    <input
                      type="time"
                      className="form-input"
                      value={form.time}
                      onChange={(e) => setForm((f) => ({ ...f, time: e.target.value }))}
                    />
                  </div>
                </div>
              </>
            )}
            {step === 2 && (
              <>
                <div className="form-row">
                  <label className="form-label">Number of guests</label>
                  <input
                    type="number"
                    min={1}
                    max={100}
                    className="form-input"
                    value={form.guests}
                    onChange={(e) => setForm((f) => ({ ...f, guests: e.target.value }))}
                  />
                </div>
                <div className="form-row">
                  <label className="form-label">Dietary restrictions</label>
                  <input
                    type="text"
                    className="form-input"
                    placeholder="e.g. Vegetarian, gluten-free, nut allergy"
                    value={form.dietary}
                    onChange={(e) => setForm((f) => ({ ...f, dietary: e.target.value }))}
                  />
                </div>
                <div className="form-row">
                  <label className="form-label">Kitchen equipment notes</label>
                  <textarea
                    className="form-textarea"
                    placeholder="Any specific equipment or setup we should know about?"
                    value={form.kitchenNotes}
                    onChange={(e) => setForm((f) => ({ ...f, kitchenNotes: e.target.value }))}
                  />
                </div>
              </>
            )}
            {step === 3 && (
              <>
                <div className="form-row">
                  <label className="form-label">Your name</label>
                  <input
                    type="text"
                    className="form-input"
                    required
                    value={form.name}
                    onChange={(e) => setForm((f) => ({ ...f, name: e.target.value }))}
                  />
                </div>
                <div className="form-row form-row-split">
                  <div>
                    <label className="form-label">Email</label>
                    <input
                      type="email"
                      className="form-input"
                      required
                      value={form.email}
                      onChange={(e) => setForm((f) => ({ ...f, email: e.target.value }))}
                    />
                  </div>
                  <div>
                    <label className="form-label">Phone</label>
                    <input
                      type="tel"
                      className="form-input"
                      value={form.phone}
                      onChange={(e) => setForm((f) => ({ ...f, phone: e.target.value }))}
                    />
                  </div>
                </div>
                <div className="form-row">
                  <label className="form-label">Special instructions</label>
                  <textarea
                    className="form-textarea"
                    placeholder="Anything else we should know?"
                    value={form.instructions}
                    onChange={(e) => setForm((f) => ({ ...f, instructions: e.target.value }))}
                  />
                </div>
              </>
            )}
            <div className="form-actions enquiry-actions">
              {step > 1 && (
                <button type="button" className="btn btn-secondary" onClick={() => setStep((s) => s - 1)}>
                  Back
                </button>
              )}
              <button type="submit" className="btn btn-primary btn-lg">
                {step < 3 ? 'Continue' : 'Submit Enquiry'}
              </button>
            </div>
          </form>
        </div>
      </section>
    </div>
  )
}
