import { useState, useCallback } from 'react'
import Calendar from 'react-calendar'
import 'react-calendar/dist/Calendar.css'
import QUOTE_STEPS, { buildEmptyResults } from '../quoteFormConfig'

/* ------------------------------------------------------------------ */
/*  Renders a single field based on its config dictionary              */
/* ------------------------------------------------------------------ */
function FormField({ field, value, onChange }) {
  const id = `quote-field-${field.name}`

  switch (field.type) {
    case 'select':
      return (
        <div className="form-row">
          {field.label && <label htmlFor={id} className="form-label">{field.label}</label>}
          <select
            id={id}
            className="form-select"
            value={value}
            onChange={(e) => onChange(field.name, e.target.value)}
            required={field.required}
          >
            <option value="">{field.placeholder || 'Select…'}</option>
            {field.options.map((opt) => (
              <option key={opt} value={opt}>{opt}</option>
            ))}
          </select>
        </div>
      )

    case 'textarea':
      return (
        <div className="form-row">
          {field.label && <label htmlFor={id} className="form-label">{field.label}</label>}
          <textarea
            id={id}
            className="form-textarea"
            rows={4}
            placeholder={field.placeholder}
            value={value}
            onChange={(e) => onChange(field.name, e.target.value)}
            required={field.required}
          />
        </div>
      )

    case 'calendar':
      return (
        <div className="form-row" style={{ display: 'flex', flexDirection: 'column', alignItems: 'center' }}>
          {field.label && <label className="form-label">{field.label}</label>}
          <Calendar
            onChange={(date) => onChange(field.name, date.toISOString().split('T')[0])}
            value={value ? new Date(value) : null}
            minDate={new Date()}
            className="quote-calendar"
          />
        </div>
      )

    case 'input':
    default:
      return (
        <div className="form-row">
          {field.label && <label htmlFor={id} className="form-label">{field.label}</label>}
          <input
            id={id}
            type={field.inputType || 'text'}
            className="form-input"
            placeholder={field.placeholder}
            value={value}
            onChange={(e) => onChange(field.name, e.target.value)}
            required={field.required}
            min={field.min}
            max={field.max}
          />
        </div>
      )
  }
}

/* ------------------------------------------------------------------ */
/*  Main GetQuote Page Component                                       */
/* ------------------------------------------------------------------ */
export default function GetQuote() {
  const [currentStep, setCurrentStep] = useState(0)
  const [results, setResults] = useState(() => buildEmptyResults())
  const [submitted, setSubmitted] = useState(false)

  const totalSteps = QUOTE_STEPS.length
  const stepConfig = QUOTE_STEPS[currentStep]

  const handleChange = useCallback((name, value) => {
    setResults((prev) => ({ ...prev, [name]: value }))
  }, [])

  /* ---- Validation for current step ---- */
  const isStepValid = () => {
    if (!stepConfig || !stepConfig.required) return true
    if (stepConfig.type === 'group') {
      return stepConfig.fields
        .filter((f) => f.required)
        .every((f) => results[f.name]?.toString().trim())
    }
    return !!results[stepConfig.name]?.toString().trim()
  }

  const handleSubmit = (e) => {
    e.preventDefault()
    if (currentStep < totalSteps - 1) {
      setCurrentStep((s) => s + 1)
      return
    }
    // Final submission
    console.log('Quote form results:', results)
    setSubmitted(true)
  }

  if (submitted) {
    return (
      <div className="page page-enquiry">
        <div className="container section">
          <div className="success-card card" style={{ maxWidth: 480, margin: '0 auto', padding: 'var(--space-2xl)', textAlign: 'center' }}>
            <h2 className="section-title">Thank you!</h2>
            <p className="page-subtitle">
              We've received your quote request. A member of our team will be in touch within 24 hours.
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
          <h1 className="page-title">Get a Quote</h1>
          <p className="page-subtitle">
            Tell us about your event and we'll send you a personalized quote.
          </p>
          <div className="progress-steps">
            {QUOTE_STEPS.map((step, i) => (
              <div
                key={step.name || i}
                className={`progress-step ${i <= currentStep ? 'active' : ''}`}
              >
                <span className="progress-step-num">{i + 1}</span>
                <span className="progress-step-label">{step.title}</span>
              </div>
            ))}
          </div>
        </div>
      </header>

      <section className="section">
        <div className="container">
          <form onSubmit={handleSubmit} className="enquiry-form card">
            {/* Step title and description */}
            <h2 className="form-step-title">{stepConfig.title}</h2>
            {stepConfig.description && (
              <p className="form-step-desc">{stepConfig.description}</p>
            )}

            {/* Render fields */}
            {stepConfig.type === 'group' ? (
              stepConfig.fields.map((f) => (
                <FormField
                  key={f.name}
                  field={f}
                  value={results[f.name]}
                  onChange={handleChange}
                />
              ))
            ) : (
              <FormField
                field={stepConfig}
                value={results[stepConfig.name]}
                onChange={handleChange}
              />
            )}

            {/* Navigation */}
            <div className="form-actions enquiry-actions">
              {currentStep > 0 && (
                <button
                  type="button"
                  className="btn btn-secondary"
                  onClick={() => setCurrentStep((s) => s - 1)}
                >
                  Back
                </button>
              )}
              <button
                type="submit"
                className="btn btn-primary btn-lg"
                disabled={!isStepValid()}
              >
                {currentStep < totalSteps - 1 ? 'Continue' : 'Submit Quote Request'}
              </button>
            </div>
          </form>
        </div>
      </section>
    </div>
  )
}
