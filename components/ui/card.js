export function Card({ children }) {
    return <div className="card">{children}</div>;
}
export function CardContent({ children }) {
    return <div className="card-content">{children}</div>;
}
export function CardHeader({ children }) {
    return <div className="card-header">{children}</div>;
}
export function CardTitle({ children }) {
    return <h3 className="card-title">{children}</h3>;
}
export function CardDescription({ children }) {
    return <p className="card-description">{children}</p>;
}
