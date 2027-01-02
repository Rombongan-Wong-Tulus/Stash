import { lazy, Suspense } from 'react'
import { FiArrowRight } from 'react-icons/fi'
import { useTranslation } from 'react-i18next'
import { Link, Route, Routes } from 'react-router-dom'
import ProtectedRoute from './components/auth/ProtectedRoute'
import AppLayout from './layouts/AppLayout'
import AppHomePage from './pages/AppHomePage'
import ItemsPage from './pages/ItemsPage'
import ItemDetailPage from './pages/ItemDetailPage'
import PublicQrPage from './pages/PublicQrPage'
import ApprovalsPage from './pages/ApprovalsPage'
import QrBatchesPage from './pages/QrBatchesPage'
import UsersPage from './pages/UsersPage'
import DivisionsPage from './pages/DivisionsPage'
import CategoriesPage from './pages/CategoriesPage'
import AuditLogsPage from './pages/AuditLogsPage'
const ScanPage = lazy(() => import('./pages/ScanPage'))
import LoginPage from './pages/LoginPage'
import './App.css'

function LanguageButton() { const { i18n, t } = useTranslation(); return <button className="landing-language" onClick={() => i18n.changeLanguage(i18n.language === 'en' ? 'id' : 'en')} type="button">{t('language')}</button> }
function Landing() { const { t } = useTranslation(); return <main className="landing-page"><nav className="landing-nav" aria-label={t('navigation')}><Link className="landing-brand" to="/" aria-label={t('home')}><img src="/logo-full-size.avif" alt="Stash" /></Link><div className="landing-nav-actions"><LanguageButton /><Link className="landing-sign-in" to="/login">{t('signIn')}</Link></div></nav><section className="landing-hero"><div className="landing-copy"><p className="landing-eyebrow">{t('eyebrow')}</p><h1>{t('heroTitle')} <em>{t('heroAccent')}</em></h1><p className="landing-description">{t('heroDescription')}</p><Link className="landing-cta" to="/login">{t('signIn')} <FiArrowRight aria-hidden="true" /></Link></div><div className="qr-visual" aria-label={t('qrVisual')} role="img"><div className="qr-sticker"><span>STASH</span><strong>SCAN</strong></div><div className="laptop-screen" /></div></section><section className="how-section" aria-labelledby="how-title"><p className="landing-eyebrow">{t('howEyebrow')}</p><h2 id="how-title">{t('howTitle')}</h2><div className="how-grid">{['stick', 'scan', 'report'].map((key, index) => <article className="how-card" key={key}><span className="how-number">0{index + 1}</span><h3>{t(`${key}Title`)}</h3><p>{t(`${key}Description`)}</p></article>)}</div></section><footer className="landing-footer">{t('footer')}</footer></main> }
function App() { return <Suspense fallback={<p style={{ padding: 24 }}>Loading…</p>}><Routes><Route path="/" element={<Landing />} /><Route path="/login" element={<LoginPage />} /><Route path="/q/:token" element={<PublicQrPage />} /><Route path="/app" element={<ProtectedRoute><AppLayout /></ProtectedRoute>}><Route index element={<AppHomePage />} /><Route path="scan" element={<ScanPage />} /><Route path="approvals" element={<ApprovalsPage />} /><Route path="qr-batches" element={<QrBatchesPage />} /><Route path="users" element={<UsersPage />} /><Route path="divisions" element={<DivisionsPage />} /><Route path="categories" element={<CategoriesPage />} /><Route path="audit-logs" element={<AuditLogsPage />} /><Route path="items" element={<ItemsPage />} /><Route path="items/:id" element={<ItemDetailPage />} /></Route><Route path="*" element={<Landing />} /></Routes></Suspense> }
export default App
