export function LoadingState() { return <p className="auth-state">Loading…</p> }
export function ErrorState({ message }) { return <p className="auth-state auth-error" role="alert">{message}</p> }
