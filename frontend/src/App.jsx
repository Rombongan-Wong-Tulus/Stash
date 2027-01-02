import { FiArrowRight } from 'react-icons/fi'
import { useTranslation } from 'react-i18next'
import { Link, Route, Routes } from 'react-router-dom'
import './App.css'

function LanguageButton() {
  const { i18n, t } = useTranslation()
  return <button className="landing-language" onClick={() => i18n.changeLanguage(i18n.language === 'en' ? 'id' : 'en')} type="button">{t('language')}</button>
}

function Landing() {
  const { t } = useTranslation()
  return <main className="landing-page">
    <nav className="landing-nav" aria-label={t('navigation')}>
      <Link className="landing-brand" to="/" aria-label={t('home')}><img src="/logo-full-size.avif" alt="Stash" /></Link>
      <div className="landing-nav-actions"><LanguageButton /><Link className="landing-sign-in" to="/login">{t('signIn')}</Link></div>
    </nav>
    <section className="landing-hero">
      <div className="landing-copy">
        <p className="landing-eyebrow">{t('eyebrow')}</p>
        <h1>{t('heroTitle')} <em>{t('heroAccent')}</em></h1>
        <p className="landing-description">{t('heroDescription')}</p>
        <Link className="landing-cta" to="/login">{t('signIn')} <FiArrowRight aria-hidden="true" /></Link>
      </div>
      <div className="qr-visual" aria-label={t('qrVisual')} role="img"><div className="qr-sticker"><span>STASH</span><strong>SCAN</strong></div><div className="laptop-screen" /></div>
    </section>
    <section className="how-section" aria-labelledby="how-title">
      <p className="landing-eyebrow">{t('howEyebrow')}</p><h2 id="how-title">{t('howTitle')}</h2>
      <div className="how-grid">{['stick', 'scan', 'report'].map((key, index) => <article className="how-card" key={key}><span className="how-number">0{index + 1}</span><h3>{t(`${key}Title`)}</h3><p>{t(`${key}Description`)}</p></article>)}</div>
    </section>
    <footer className="landing-footer">{t('footer')}</footer>
  </main>
}

function Placeholder() {
  const { t } = useTranslation()
  return <main className="landing-page"><nav className="landing-nav"><Link className="landing-brand" to="/"><img src="/logo-full-size.avif" alt="Stash" /></Link><LanguageButton /></nav><section className="landing-placeholder"><p className="landing-eyebrow">{t('comingSoon')}</p><h1>{t('signIn')}</h1><p>{t('comingSoonDescription')}</p><Link className="landing-cta" to="/">{t('backHome')}</Link></section></main>
}

export default function App() {
  return <Routes><Route path="/" element={<Landing />} /><Route path="/login" element={<Placeholder />} /><Route path="*" element={<Landing />} /></Routes>
}
