import { useAuth } from '../auth/AuthContext'
export default function AppHomePage() { const { user } = useAuth(); return <section className="app-content"><p className="landing-eyebrow">Dashboard</p><h1>Welcome, {user?.name}</h1><p className="app-muted">Your division inventory workspace is ready.</p></section> }
