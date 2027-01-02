import { useState } from 'react'
import { Link, Navigate, useLocation, useNavigate } from 'react-router-dom'
import { useTranslation } from 'react-i18next'
import { useAuth } from '../auth/AuthContext'
import { ErrorState } from '../components/ui/States'

export default function LoginPage() {
  const { t } = useTranslation(); const { user, login } = useAuth(); const navigate = useNavigate(); const location = useLocation()
  const [email, setEmail] = useState(''); const [password, setPassword] = useState(''); const [error, setError] = useState(''); const [submitting, setSubmitting] = useState(false)
  if (user) return <Navigate to={location.state?.from?.pathname || '/app'} replace />
  async function submit(event) { event.preventDefault(); setSubmitting(true); setError(''); try { await login(email, password); navigate(location.state?.from?.pathname || '/app', { replace: true }) } catch (err) { setError(err.message); setSubmitting(false) } }
  return <main className="auth-page"><section className="auth-card"><Link to="/"><img className="auth-logo" src="/logo-full-size.avif" alt="Stash" /></Link><p className="auth-eyebrow">{t('signIn')}</p><h1>{t('welcomeBack')}</h1>{error && <ErrorState message={error} />}<form onSubmit={submit}><label>{t('email')}<input type="email" value={email} onChange={(event) => setEmail(event.target.value)} required autoComplete="email" /></label><label>{t('password')}<input type="password" value={password} onChange={(event) => setPassword(event.target.value)} required autoComplete="current-password" /></label><button className="auth-submit" disabled={submitting}>{submitting ? t('loading') : t('signIn')}</button></form></section></main>
}
