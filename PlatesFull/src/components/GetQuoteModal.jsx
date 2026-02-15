import { useState, useCallback, useEffect } from 'react'
import Calendar from 'react-calendar'
import 'react-calendar/dist/Calendar.css'
import QUOTE_STEPS, { buildEmptyResults } from '../quoteFormConfig'
import './GetQuoteModal.css'

/* ------------------------------------------------------------------ */
/*  Renders a single field based on its config dictionary              */
/* ------------------------------------------------------------------ */
function FormField({ field, value, onChange }) {
  const id = `quote-field-${field.name}`

  switch (field.type) {
    case 'select':
      return (
        <div className="quote-field">
          {field.label && <label htmlFor={id} className="quote-label">{field.label}</label>}
          <select
            id={id}
            className="form-select quote-select"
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
        <div className="quote-field">
          {field.label && <label htmlFor={id} className="quote-label">{field.label}</label>}
          <textarea
            id={id}
            className="form-input quote-textarea"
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
        <div className="quote-field quote-field-center">
          {field.label && <label className="quote-label">{field.label}</label>}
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
        <div className="quote-field">
          {field.label && <label htmlFor={id} className="quote-label">{field.label}</label>}
          <input
            id={id}
            type={field.inputType || 'text'}
            className="form-input quote-input"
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
/*  Main modal component                                               */
/* ------------------------------------------------------------------ */
export default function GetQuoteModal({ isOpen, onClose }) {
  const [currentStep, setCurrentStep] = useState(0)
  const [results, setResults] = useState(() => buildEmptyResults())
  const [submitted, setSubmitted] = useState(false)

  const totalSteps = QUOTE_STEPS.length
  const stepConfig = QUOTE_STEPS[currentStep]

  // Reset when opening
  useEffect(() => {
    if (isOpen) {
      setCurrentStep(0)
      setResults(buildEmptyResults())
      setSubmitted(false)
    }
  }, [isOpen])

  // Close on Escape
  useEffect(() => {
    function handleKey(e) {
      if (e.key === 'Escape') onClose()
    }
    if (isOpen) window.addEventListener('keydown', handleKey)
    return () => window.removeEventListener('keydown', handleKey)
  }, [isOpen, onClose])

  const handleChange = useCallback((name, value) => {
    setResults((prev) => ({ ...prev, [name]: value }))
  }, [])

  /* ---- Validation for current step ---- */
  const isStepValid = () => {
    if (!stepConfig.required) return true
    if (stepConfig.type === 'group') {
      return stepConfig.fields
        .filter((f) => f.required)
        .every((f) => results[f.name]?.trim())
    }
    return !!results[stepConfig.name]?.toString().trim()
  }

  const handleNext = () => {
    if (currentStep < totalSteps - 1) setCurrentStep((s) => s + 1)
  }

  const handleBack = () => {
    if (currentStep > 0) setCurrentStep((s) => s - 1)
  }

  const handleSubmit = () => {
    // Log / persist the results however you like
    console.log('Quote form results:', results)
    setSubmitted(true)
  }

  if (!isOpen) return null

  return (
    <div className="quote-overlay" onClick={onClose}>
      <div className="quote-modal" onClick={(e) => e.stopPropagation()} role="dialog" aria-modal="true">
        {/* Close button */}
        <button type="button" className="quote-close-btn" onClick={onClose} aria-label="Close">
          &times;
        </button>

        {submitted ? (
          /* ---- Success screen ---- */
          <div className="quote-success">
            <span className="quote-success-icon">&#10003;</span>
            <h2>Thank you!</h2>
            <p>We've received your quote request. A member of our team will be in touch within 24 hours.</p>
            <button type="button" className="btn btn-primary" onClick={onClose}>
              Close
            </button>
          </div>
        ) : (
          <>
            {/* ---- Progress bar ---- */}
            <div className="quote-progress">
              <div className="quote-progress-bar" style={{ width: `${((currentStep + 1) / totalSteps) * 100}%` }} />
            </div>
            <p className="quote-step-indicator">Step {currentStep + 1} of {totalSteps}</p>

            {/* ---- Step content ---- */}
            <h2 className="quote-step-title">{stepConfig.title}</h2>
            <p className="quote-step-desc">{stepConfig.description}</p>

            <div className="quote-body">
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
            </div>

            {/* ---- Navigation ---- */}
            <div className="quote-nav">
              <button
                type="button"
                className="btn btn-outline quote-nav-btn"
                onClick={handleBack}
                disabled={currentStep === 0}
              >
                Back
              </button>

              {currentStep < totalSteps - 1 ? (
                <button
                  type="button"
                  className="btn btn-primary quote-nav-btn"
                  onClick={handleNext}
                  disabled={!isStepValid()}
                >
                  Next
                </button>
              ) : (
                <button
                  type="button"
                  className="btn btn-primary quote-nav-btn"
                  onClick={handleSubmit}
                  disabled={!isStepValid()}
                >
                  Submit
                </button>
              )}
            </div>

            {/* ---- Step dots ---- */}
            <div className="quote-dots">
              {QUOTE_STEPS.map((_, i) => (
                <span
                  key={i}
                  className={`quote-dot ${i === currentStep ? 'active' : ''} ${i < currentStep ? 'done' : ''}`}
                />
              ))}
            </div>
          </>
        )}
      </div>
    </div>
  )
}
