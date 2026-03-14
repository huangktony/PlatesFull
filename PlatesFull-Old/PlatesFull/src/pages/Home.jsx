import { useState, useEffect, useRef } from 'react'
import { Link } from 'react-router-dom'
import useHomepageData from '../hooks/useHomepageData'
import { submitEnquiry } from '../lib/api'

/* ───── City rotator ───── */
const CITIES = [
  'Austin', 'Cedar Park', 'Georgetown', 'Leander', 'Round Rock',
  'Pflugerville', 'San Antonio', 'Dallas', 'Houston', 'San Diego',
  'New York', 'Miami',
]

function useCityRotator(intervalMs = 2000) {
  const [idx, setIdx] = useState(0)
  const [fading, setFading] = useState(false)
  useEffect(() => {
    const timer = setInterval(() => {
      setFading(true)
      setTimeout(() => {
        setIdx(i => (i + 1) % CITIES.length)
        setFading(false)
      }, 200)
    }, intervalMs)
    return () => clearInterval(timer)
  }, [intervalMs])
  return { city: CITIES[idx], fading }
}

/* ───── Star renderer ───── */
function Stars({ count }) {
  return (
    <span className="stars" aria-label={`${count} stars`}>
      {Array.from({ length: Math.round(count) }, (_, i) => (
        <span key={i} style={{ color: 'var(--color-accent)' }}>★</span>
      ))}
    </span>
  )
}

/* ───── Loading skeleton ───── */
function HomeSkeleton() {
  return (
    <div className="home-skeleton" style={{ padding: '4rem 1rem', textAlign: 'center' }}>
      <div style={{
        width: '60%', height: '2rem', margin: '0 auto 1rem',
        background: 'linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%)',
        backgroundSize: '200% 100%', animation: 'shimmer 1.5s infinite', borderRadius: '8px'
      }} />
      <div style={{
        width: '40%', height: '1.25rem', margin: '0 auto 2rem',
        background: 'linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%)',
        backgroundSize: '200% 100%', animation: 'shimmer 1.5s infinite', borderRadius: '8px'
      }} />
      <div style={{ display: 'flex', gap: '1rem', justifyContent: 'center', flexWrap: 'wrap' }}>
        {[1, 2, 3].map(i => (
          <div key={i} style={{
            width: '280px', height: '360px', borderRadius: '16px',
            background: 'linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%)',
            backgroundSize: '200% 100%', animation: 'shimmer 1.5s infinite'
          }} />
        ))}
      </div>
      <style>{`@keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }`}</style>
    </div>
  )
}

/* ───── FAQ Accordion Item ───── */
function FaqItem({ faq, isOpen, toggle }) {
  return (
    <div className="faq-item" style={{ borderBottom: '1px solid var(--color-border)' }}>
      <button
        onClick={toggle}
        className="faq-button"
        style={{
          width: '100%', textAlign: 'left', padding: '1.25rem 0',
          background: 'none', border: 'none', cursor: 'pointer',
          display: 'flex', justifyContent: 'space-between', alignItems: 'center',
          fontSize: '1rem', fontWeight: 600, color: 'var(--color-text)',
          fontFamily: 'inherit',
        }}
      >
        <span>{faq.question}</span>
        <span style={{
          transform: isOpen ? 'rotate(180deg)' : 'rotate(0)',
          transition: 'transform 0.3s ease', fontSize: '0.75rem', color: 'var(--color-text-muted)'
        }}>▼</span>
      </button>
      <div style={{
        maxHeight: isOpen ? '500px' : '0', overflow: 'hidden',
        transition: 'max-height 0.4s ease, opacity 0.3s ease',
        opacity: isOpen ? 1 : 0,
      }}>
        <p style={{
          padding: '0 0 1.25rem', margin: 0,
          color: 'var(--color-text-muted)', lineHeight: 1.6, fontSize: '0.95rem'
        }}>
          {faq.answer}
        </p>
      </div>
    </div>
  )
}

/* ═══════════════════════════════════════════════════════════════════════════
   HOME PAGE COMPONENT
   ═══════════════════════════════════════════════════════════════════════════ */
export default function Home() {
  const { data, loading, error, isLive } = useHomepageData()
  const { city: rotatingCity, fading: cityFading } = useCityRotator()
  const [openFaq, setOpenFaq] = useState(null)

  // ─── Scroll-in animation observer ───
  const sectionRefs = useRef([])
  useEffect(() => {
    const observer = new IntersectionObserver(
      entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-visible')
            observer.unobserve(entry.target)
          }
        })
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    )
    sectionRefs.current.forEach(el => {
      if (el) observer.observe(el)
    })
    return () => observer.disconnect()
  }, [loading])

  if (loading) return <HomeSkeleton />

  const {
    chefs = [], stats = [], faqs = [], howItWorks = [],
    services = [], partyHelpers = [], experiences = [], cities = [],
    domain = '',
  } = data || {}

  const addRef = (i) => (el) => { sectionRefs.current[i] = el }

  return (
    <>
      {/* Dev mode banner when API is unavailable */}
      {!isLive && (
        <div style={{
          background: 'linear-gradient(90deg, #fbbf24, #f59e0b)', color: '#1a1a1a',
          padding: '8px 16px', textAlign: 'center', fontSize: '0.8rem', fontWeight: 600,
        }}>
          ⚡ Dev Mode — Showing fallback data. Connect to PHP API for live content.
        </div>
      )}
      {/* ─── HERO ─── */}
      <section className="hero hero-home">
        <div className="hero-bg" style={{
          backgroundImage: 'url(https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=1600&h=900&fit=crop)'
        }} aria-hidden />
        <div className="hero-overlay" />
        <div className="container hero-inner">
          <h1 className="hero-title">
            Book a Private Chef.<br />
            Host Like a Pro.
          </h1>
          <div className="hero-availability" style={{
            display: 'inline-flex', alignItems: 'center', gap: '10px',
            padding: '6px 16px', borderRadius: '999px',
            background: 'rgba(255,255,255,0.15)', backdropFilter: 'blur(8px)',
            margin: '0 auto 1rem', fontSize: '0.9rem', color: '#fff',
          }}>
            <span style={{ opacity: 0.8 }}>Now Serving</span>
            <span style={{
              fontWeight: 800, color: '#F6BE2D', minWidth: '120px',
              transition: 'opacity 0.2s ease, transform 0.2s ease',
              opacity: cityFading ? 0 : 1,
              transform: cityFading ? 'translateY(4px)' : 'translateY(0)',
            }}>
              {rotatingCity}
            </span>
          </div>
          <p className="hero-tagline">
            Chef-curated menus, grocery shopping, cooking, serving &amp; clean-up.
            Verified chefs in your city.
          </p>
          <div className="hero-ctas">
            <Link to="/book-now" className="btn btn-primary btn-lg">
              Get a Free Quote
            </Link>
            <Link to="/chefs" className="btn btn-secondary btn-lg" style={{
              background: 'rgba(255,255,255,0.15)', color: '#fff',
              border: '2px solid rgba(255,255,255,0.3)',
            }}>
              Browse Chefs
            </Link>
          </div>
        </div>
      </section>

      {/* ─── HOW IT WORKS ─── */}
      <section className="section fade-in-section" ref={addRef(0)}>
        <div className="container">
          <h2 className="section-title">How It Works</h2>
          <p className="section-subtitle">
            Submit a free quote → choose a chef → pay → confirmed → enjoy your event.
          </p>

          <div className="how-grid" style={{
            display: 'grid',
            gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))',
            gap: '1.5rem', marginTop: '2rem',
          }}>
            {howItWorks.map((step) => (
              <div key={step.step} className="card how-card" style={{ overflow: 'hidden' }}>
                <div style={{
                  position: 'relative', height: '180px', overflow: 'hidden',
                  background: 'var(--color-border)',
                }}>
                  <img
                    src={step.image}
                    alt={step.title}
                    loading="lazy"
                    style={{
                      width: '100%', height: '100%', objectFit: 'cover',
                      transition: 'transform 0.4s ease',
                    }}
                    onMouseEnter={e => e.currentTarget.style.transform = 'scale(1.05)'}
                    onMouseLeave={e => e.currentTarget.style.transform = 'scale(1)'}
                  />
                  {step.badge && (
                    <img
                      src={step.badge}
                      alt=""
                      style={{
                        position: 'absolute', top: '10px', right: '10px',
                        width: '52px', height: '52px', objectFit: 'contain',
                      }}
                    />
                  )}
                </div>
                <div style={{ padding: '1rem 1.25rem 1.25rem' }}>
                  <div style={{
                    width: '30px', height: '30px', borderRadius: '50%',
                    background: 'rgba(196,92,62,0.1)', display: 'inline-flex',
                    alignItems: 'center', justifyContent: 'center',
                    fontWeight: 800, fontSize: '13px', marginBottom: '0.5rem',
                    color: 'var(--color-accent)',
                  }}>
                    {step.step}
                  </div>
                  <h3 style={{ fontSize: '1.05rem', fontWeight: 700, marginBottom: '0.35rem' }}>
                    {step.title}
                  </h3>
                  <p style={{ color: 'var(--color-text-muted)', fontSize: '0.9rem', margin: 0, lineHeight: 1.5 }}>
                    {step.text}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ─── FEATURED CHEFS ─── */}
      {chefs.length > 0 && (
        <section className="section section-alt fade-in-section" ref={addRef(1)}>
          <div className="container">
            <h2 className="section-title">
              Book Your Personal Chef in{' '}
              <span style={{
                color: 'var(--color-accent)',
                transition: 'opacity 0.2s ease', opacity: cityFading ? 0 : 1,
              }}>
                {rotatingCity}
              </span>
            </h2>
            <p className="section-subtitle">
              Fine Dining at Home — Your personal chef. A truly private experience.
            </p>

            <div className="chef-grid">
              {chefs.map((chef) => (
                <a
                  key={chef.uniqueId}
                  href={chef.profileUrl}
                  className="chef-card-link"
                  style={{ textDecoration: 'none', color: 'inherit' }}
                >
                  <div className="card">
                    <div className="chef-card-image-wrap">
                      <img
                        src={chef.profilePhoto}
                        alt={`Chef ${chef.lastName}`}
                        className="chef-card-image"
                        loading="lazy"
                      />
                      {chef.usp && (
                        <span className="chef-card-badge" style={{
                          background: 'rgba(0,0,0,0.75)', color: '#fff',
                          fontSize: '0.7rem', padding: '4px 10px', borderRadius: '6px',
                        }}>
                          {chef.usp}
                        </span>
                      )}
                    </div>
                    <div className="chef-card-body">
                      <h3 className="chef-card-name">{chef.lastName}</h3>
                      {chef.rating > 0 && (
                        <div style={{ marginBottom: '0.35rem' }}>
                          <Stars count={chef.rating} />
                          <span style={{ fontSize: '0.75rem', color: 'var(--color-text-muted)', marginLeft: '6px' }}>
                            ({chef.reviewCount})
                          </span>
                        </div>
                      )}
                      <p className="chef-card-location" style={{ display: 'flex', alignItems: 'center', gap: '4px' }}>
                        📍 {chef.city}
                      </p>
                      <p className="chef-card-tagline">{chef.cuisinesDisplay}</p>
                      <p className="chef-card-min">
                        Min. Order <strong>${chef.minimumSpend}+</strong>
                      </p>
                      <span className="chef-card-cta">View Profile →</span>
                    </div>
                  </div>
                </a>
              ))}
            </div>

            <div style={{ textAlign: 'center', marginTop: '2rem' }}>
              <Link to="/book-now" className="btn btn-primary btn-lg" style={{ marginRight: '0.75rem' }}>
                Get Started
              </Link>
              <Link to="/chefs" className="btn btn-secondary">
                Browse Chefs
              </Link>
            </div>
          </div>
        </section>
      )}

      {/* ─── CHEF PACKAGES / SERVICES ─── */}
      {services.length > 0 && (
        <section className="section fade-in-section" ref={addRef(2)}>
          <div className="container">
            <h2 className="section-title">Chef Packages</h2>
            <p className="section-subtitle">From casual meals to luxury dining at home</p>
            <div style={{
              display: 'grid',
              gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))',
              gap: '1.5rem', marginTop: '1.5rem',
            }}>
              {services.map((svc, i) => (
                <div key={i} className="card" style={{ overflow: 'hidden', cursor: 'pointer' }}>
                  <img
                    src={svc.image}
                    alt={svc.alt}
                    loading="lazy"
                    style={{
                      width: '100%', height: '300px', objectFit: 'cover',
                      transition: 'transform 0.4s ease',
                    }}
                    onMouseEnter={e => e.currentTarget.style.transform = 'scale(1.04)'}
                    onMouseLeave={e => e.currentTarget.style.transform = 'scale(1)'}
                  />
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ─── PARTY HELPER PACKAGES ─── */}
      {partyHelpers.length > 0 && (
        <section className="section section-alt fade-in-section" ref={addRef(3)}>
          <div className="container">
            <h2 className="section-title">Party Helper Packages</h2>
            <p className="section-subtitle">
              Party Helpers to setup, serve, and clean — so you can enjoy with your guests.
            </p>
            <div style={{
              display: 'grid',
              gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))',
              gap: '1.5rem', marginTop: '1.5rem',
            }}>
              {partyHelpers.map((pkg, i) => (
                <div key={i} className="card" style={{ padding: '1.5rem', textAlign: 'center' }}>
                  <img
                    src={pkg.image}
                    alt={pkg.title}
                    loading="lazy"
                    style={{
                      width: '100%', height: '200px', objectFit: 'cover',
                      borderRadius: 'var(--radius)', marginBottom: '1rem',
                    }}
                  />
                  <h3 style={{ fontFamily: 'var(--font-display)', fontWeight: 700, margin: '0 0 0.25rem' }}>
                    {pkg.title}
                  </h3>
                  <p style={{ color: 'var(--color-accent)', fontWeight: 700, fontSize: '1.1rem', margin: '0 0 1rem' }}>
                    {pkg.price}
                  </p>
                  <ul style={{
                    listStyle: 'none', padding: 0, margin: '0 0 1rem',
                    textAlign: 'left', fontSize: '0.9rem', color: 'var(--color-text-muted)',
                  }}>
                    {pkg.features.map((f, fi) => (
                      <li key={fi} style={{ marginBottom: '0.5rem', paddingLeft: '1.5rem', position: 'relative' }}>
                        <span style={{ position: 'absolute', left: 0 }}>✓</span> {f}
                      </li>
                    ))}
                  </ul>
                  <p style={{ fontSize: '0.8rem', color: 'var(--color-text-muted)' }}>
                    📍 Available in {pkg.availability}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ─── EXPERIENCES ─── */}
      {experiences.length > 0 && (
        <section className="section fade-in-section" ref={addRef(4)}>
          <div className="container">
            <h2 className="section-title">Turn Dinner Into an Experience</h2>
            <p className="section-subtitle">
              Connect with our party partners to elevate your chef experience
            </p>
            <div style={{
              display: 'grid',
              gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))',
              gap: '1.5rem', marginTop: '1.5rem',
            }}>
              {experiences.map((exp, i) => (
                <div key={i} className="card" style={{ overflow: 'hidden', position: 'relative' }}>
                  <img
                    src={exp.image}
                    alt={exp.title}
                    loading="lazy"
                    style={{ width: '100%', height: '240px', objectFit: 'cover' }}
                  />
                  {exp.comingSoon && (
                    <span style={{
                      position: 'absolute', top: '12px', right: '12px',
                      background: 'var(--color-accent)', color: '#fff',
                      padding: '4px 12px', borderRadius: '999px',
                      fontSize: '0.7rem', fontWeight: 700, textTransform: 'uppercase',
                    }}>
                      Coming Soon
                    </span>
                  )}
                  <div style={{ padding: '1rem 1.25rem 1.25rem' }}>
                    <h3 style={{ fontSize: '1.1rem', fontWeight: 700, margin: '0 0 0.25rem' }}>{exp.title}</h3>
                    <p style={{ fontSize: '0.85rem', color: 'var(--color-accent)', margin: '0 0 0.5rem', fontWeight: 600 }}>
                      {exp.tagline}
                    </p>
                    <p style={{ fontSize: '0.9rem', color: 'var(--color-text-muted)', margin: '0 0 0.75rem', lineHeight: 1.5 }}>
                      {exp.description}
                    </p>
                    <div style={{ fontSize: '0.85rem', color: 'var(--color-text-muted)' }}>
                      <span>Starting from: <strong>{exp.price}</strong></span>
                      <br />
                      <span>📍 {exp.availability}</span>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ─── STATS ─── */}
      {stats.length > 0 && (
        <section className="section section-alt fade-in-section" ref={addRef(5)} style={{
          background: 'var(--color-text)', color: '#fff', paddingTop: '3rem', paddingBottom: '3rem',
        }}>
          <div className="container">
            <div style={{
              display: 'grid',
              gridTemplateColumns: 'repeat(auto-fit, minmax(180px, 1fr))',
              gap: '2rem', textAlign: 'center',
            }}>
              {stats.map((stat, i) => (
                <div key={i}>
                  <h3 style={{ fontSize: '2.5rem', fontWeight: 800, margin: '0 0 0.25rem', color: 'var(--color-accent)' }}>
                    {stat.count}+
                  </h3>
                  <p style={{ margin: 0, color: 'rgba(255,255,255,0.8)', fontSize: '0.95rem' }}>
                    {stat.label}
                  </p>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* ─── WHY PLATESFULL ─── */}
      <section className="section section-why fade-in-section" ref={addRef(6)}>
        <div className="container">
          <h2 className="section-title">Why Platesfull?</h2>
          <div className="value-grid">
            {[
              { title: 'Verified Chefs', desc: 'Every chef is vetted, insured, and reviewed by real customers so you can book with confidence.', icon: '✓' },
              { title: 'Flexible Pricing', desc: 'Choose from one-off dinners, weekly meal prep, or full event catering — no hidden fees.', icon: '$' },
              { title: 'Personalized Experiences', desc: 'Menus tailored to your taste, dietary needs, and occasion. Your kitchen, your rules.', icon: '♥' },
              { title: 'We Handle the Cleanup', desc: 'Your chef leaves your kitchen spotless. You just enjoy the meal.', icon: '✦' },
            ].map((vp) => (
              <div key={vp.title} className="value-card card">
                <span className="value-icon" aria-hidden>{vp.icon}</span>
                <h3 className="value-title">{vp.title}</h3>
                <p className="value-desc">{vp.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* ─── FAQs ─── */}
      {faqs.length > 0 && (
        <section className="section section-alt fade-in-section" ref={addRef(7)}>
          <div className="container" style={{ maxWidth: '720px' }}>
            <h2 className="section-title">Frequently Asked Questions</h2>
            <p className="section-subtitle">Everything you need to know before booking your chef</p>
            <div style={{ marginTop: '1.5rem' }}>
              {faqs.map((faq, i) => (
                <FaqItem
                  key={i}
                  faq={faq}
                  isOpen={openFaq === i}
                  toggle={() => setOpenFaq(openFaq === i ? null : i)}
                />
              ))}
            </div>
            <div style={{ textAlign: 'center', marginTop: '2rem' }}>
              <p style={{ fontWeight: 600, marginBottom: '0.5rem' }}>Still have questions?</p>
              <a
                href={`${domain}/customer-enquiry`}
                className="btn btn-secondary"
              >
                Send it to us
              </a>
            </div>
          </div>
        </section>
      )}

      {/* ─── CTA BANNER ─── */}
      <section className="section fade-in-section" ref={addRef(8)} style={{
        background: 'linear-gradient(135deg, var(--color-accent) 0%, #a84a2f 100%)',
        color: '#fff', textAlign: 'center', padding: '3.5rem 1rem',
      }}>
        <div className="container">
          <h2 style={{ fontSize: 'clamp(1.5rem, 4vw, 2.25rem)', fontFamily: 'var(--font-display)', fontWeight: 700, margin: '0 0 0.5rem' }}>
            Need help choosing the right Chef?
          </h2>
          <p style={{ opacity: 0.9, marginBottom: '1.5rem', fontSize: '1.05rem' }}>
            We'll match you with the perfect chef for your occasion.
          </p>
          <Link to="/book-now" className="btn btn-lg" style={{
            background: '#fff', color: 'var(--color-accent)', fontWeight: 700,
            borderRadius: 'var(--radius)', padding: '0.9rem 2rem',
          }}>
            Get Started
          </Link>
        </div>
      </section>

      {/* ─── SECTION ANIMATIONS CSS ─── */}
      <style>{`
        .fade-in-section {
          opacity: 0;
          transform: translateY(30px);
          transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }
        .fade-in-visible {
          opacity: 1;
          transform: translateY(0);
        }
      `}</style>
    </>
  )
}
