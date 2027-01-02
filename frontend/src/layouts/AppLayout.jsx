import { Link, Outlet } from 'react-router-dom'
import { FiGrid, FiLogOut, FiUser } from 'react-icons/fi'
import { useAuth } from '../auth/AuthContext'

export default function AppLayout() {
  const { user, logout } = useAuth()
  return <div className="app-shell"><aside className="app-sidebar"><img src="/logo-full-size.avif" alt="Stash" /><nav><Link to="/app">Dashboard</Link><Link to="/app/items">Items</Link><Link to="/app/scan">Scan</Link>{(user?.role === 'ADMIN' || user?.role === 'SUPER_ADMIN') && <><Link to="/app/approvals">Approvals</Link><Link to="/app/qr-batches">QR batches</Link><Link to="/app/users">Users</Link><Link to="/app/audit-logs">Audit logs</Link>{user?.role === 'SUPER_ADMIN' && <><Link to="/app/divisions">Divisions</Link><Link to="/app/categories">Categories</Link></>}</>}</nav><button className="app-logout" onClick={logout}><FiLogOut aria-hidden="true" /> Sign out</button></aside><main className="app-main"><header className="app-header"><span><FiGrid aria-hidden="true" /> Stash</span><span><FiUser aria-hidden="true" /> {user?.name}</span></header><Outlet /></main></div>
}
