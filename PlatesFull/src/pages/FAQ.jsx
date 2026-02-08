import { useState } from 'react'
import { FAQ_ITEMS } from '../data'

export default function FAQ() {
  const [openIndex, setOpenIndex] = useState(null)

  return (
    <div className="page page-faq">
      <header className="page-header">
        <div className="container">
          <h1 className="page-title">FAQ</h1>
          <p className="page-subtitle">
            Common questions about booking a personal chef with Platesfull.
          </p>
        </div>
      </header>

      <section className="section">
        <div className="container container-narrow">
          <div className="faq-list">
            {FAQ_ITEMS.map((item, i) => (
              <div
                key={i}
                className={`faq-item card ${openIndex === i ? 'open' : ''}`}
              >
                <button
                  type="button"
                  className="faq-question"
                  onClick={() => setOpenIndex(openIndex === i ? null : i)}
                  aria-expanded={openIndex === i}
                >
                  <span>{item.q}</span>
                  <span className="faq-icon" aria-hidden>+</span>
                </button>
                <div className="faq-answer">
                  <p>{item.a}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>
    </div>
  )
}
