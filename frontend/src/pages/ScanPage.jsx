import { useEffect, useRef, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { FiCamera, FiLink } from 'react-icons/fi'
import { Html5Qrcode } from 'html5-qrcode'
import { apiFetch } from '../api/client'
import { ErrorState, LoadingState } from '../components/ui/States'

function tokenFromInput(value) { try { const url = new URL(value); const match = url.pathname.match(/\/q\/([^/]+)/); return match?.[1] || '' } catch { return value.trim().replace(/^\/+/, '').replace(/^q\//, '') } }
export default function ScanPage() {
  const navigate = useNavigate(); const scanner = useRef(null); const [manual, setManual] = useState(''); const [loading, setLoading] = useState(false); const [error, setError] = useState(''); const [result, setResult] = useState(null)
  useEffect(() => { const qr = new Html5Qrcode('qr-reader'); scanner.current = qr; qr.start({ facingMode: 'environment' }, { fps: 10, qrbox: 220 }, (text) => lookup(text), () => {}).catch(() => setError('Camera unavailable. Enter the QR token manually.')); return () => { if (qr.isScanning) qr.stop().catch(() => {}) } }, [])
  async function lookup(value) { const token = tokenFromInput(value); if (!token) return setError('Enter a valid QR token or URL.'); setLoading(true); setError(''); try { const body = await apiFetch(`/q/${encodeURIComponent(token)}`); setResult(body); if (body.id) navigate(`/q/${token}`) } catch (err) { setError(err.message) } finally { setLoading(false) } }
  return <section className="app-content scan-page"><p className="landing-eyebrow">Scan</p><h1>Scan a QR code</h1><div className="scanner-card"><div id="qr-reader" /><p className="app-muted"><FiCamera aria-hidden="true" /> Point your camera at a Stash label.</p></div><form className="manual-scan" onSubmit={(event) => { event.preventDefault(); lookup(manual) }}><label><FiLink aria-hidden="true" /> Enter token or URL<input value={manual} onChange={(event) => setManual(event.target.value)} placeholder="/q/token" /></label><button className="auth-submit" disabled={loading}>{loading ? 'Loading' : 'Open QR'}</button></form>{loading && <LoadingState />}{error && <ErrorState message={error} />}{result && !result.id && <p className="auth-state">{result.message}</p>}</section>
}
