import { useParams, Link } from 'react-router-dom'
import { MENU_EXPERIENCES, MENU_DETAIL } from '../data'

export default function MenuDetail() {
  const { id } = useParams()
  const experience = MENU_EXPERIENCES.find((e) => e.id === id)
  const detail = MENU_DETAIL[id]

  if (!experience || !detail) {
    return (
      <div className="container section">
        <p>Menu not found.</p>
        <Link to="/menus">Back to menus</Link>
      </div>
    )
  }

  return (
    <div className="page page-menu-detail">
      <header className="page-header">
        <div className="container">
          <h1 className="page-title">{detail.title}</h1>
          <p className="page-subtitle">
            {experience.description}
          </p>
        </div>
      </header>

      <section className="section">
        <div className="container container-narrow">
          <h2 className="section-title">What's included</h2>
          <ul className="course-list">
            {detail.courses.map((course, i) => (
              <li key={i} className="course-item">
                <span className="course-name">{course.name}</span>
                <p className="course-desc">{course.description}</p>
              </li>
            ))}
          </ul>

          <h2 className="section-title">Example dishes</h2>
          <p className="example-dishes">{detail.exampleDishes.join(' · ')}</p>

          <h2 className="section-title">Dietary options</h2>
          <p className="dietary-options">{detail.dietaryOptions}</p>

          <div className="section-cta">
            <Link to="/book-now" className="btn btn-primary btn-lg">
              Book This Experience
            </Link>
          </div>
        </div>
      </section>
    </div>
  )
}
