import { useState } from 'react'
import { useTranslation } from 'react-i18next'
import { Route, Routes } from 'react-router-dom'
import './App.css'

function DevPage() {
  const { t, i18n } = useTranslation()
  const [state, setState] = useState('success')
  return <main className="foundation-page">
    <header className="foundation-header">
      <img src="/logo-full-size.avif" alt={t('appName')} />
      <button className="foundation-button" onClick={() => i18n.changeLanguage(i18n.language === 'en' ? 'id' : 'en')}>{t('language')}</button>
    </header>
    <section className="foundation-card" aria-live="polite">
      <p className="foundation-label">Foundation preview</p>
      <h1>{t('appName')}</h1>
      <div className="foundation-actions">
        {['loading', 'empty', 'error', 'success'].map((next) => <button key={next} className="foundation-button" onClick={() => setState(next)}>{t(next)}</button>)}
      </div>
      <p className={`foundation-state ${state}`}>{t(state)}</p>
    </section>
  </main>
}

export default function App() {
  return <Routes>
    <Route path="/dev" element={<DevPage />} />
    <Route path="*" element={<DevPage />} />
  </Routes>
}
