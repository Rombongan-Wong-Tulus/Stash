import { useEffect, useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import { FiArrowLeft, FiTrash2 } from 'react-icons/fi'
import { apiFetch } from '../api/client'
import { useAuth } from '../auth/AuthContext'
import { ErrorState, LoadingState } from '../components/ui/States'

export default function ItemDetailPage() {
  const { id } = useParams(); const navigate = useNavigate(); const { user } = useAuth(); const [item, setItem] = useState(null); const [loading, setLoading] = useState(true); const [error, setError] = useState(''); const [deleting, setDeleting] = useState(false)
  const canManage = user?.role === 'ADMIN' || user?.role === 'SUPER_ADMIN'
  useEffect(() => { let active = true; apiFetch(`/items/${id}`).then((body) => active && setItem(body.data ?? body)).catch((err) => active && setError(err.message)).finally(() => active && setLoading(false)); return () => { active = false } }, [id])
  async function remove() { if (!window.confirm('Delete this item?')) return; setDeleting(true); try { await apiFetch(`/items/${id}`, { method: 'DELETE' }); navigate('/app/items') } catch (err) { setError(err.message); setDeleting(false) } }
  if (loading) return <section className="app-content"><LoadingState /></section>
  if (error) return <section className="app-content"><ErrorState message={error} /></section>
  return <section className="app-content"><Link className="back-link" to="/app/items"><FiArrowLeft aria-hidden="true" /> Items</Link><div className="detail-header"><div><p className="item-code">{item.code}</p><h1>{item.name}</h1><span className="status-badge">{item.status}</span></div>{canManage && <button className="delete-button" onClick={remove} disabled={deleting}><FiTrash2 aria-hidden="true" /> {deleting ? 'Deleting' : 'Delete'}</button>}</div><div className="detail-grid"><article className="detail-card"><h2>Details</h2><dl><dt>Category</dt><dd>{item.category?.name || item.category || '-'}</dd><dt>Division</dt><dd>{item.division?.name || item.division || '-'}</dd><dt>Quantity</dt><dd>{item.quantity}</dd><dt>Location</dt><dd>{item.location || '-'}</dd><dt>Visibility</dt><dd>{item.is_public ? 'Public' : 'Private'}</dd></dl></article><article className="detail-card"><h2>Description</h2><p>{item.description || 'No description.'}</p>{item.image_url && <img className="item-image" src={item.image_url} alt={item.name} />}</article></div></section>
}
