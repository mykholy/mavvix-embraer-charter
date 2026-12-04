'use client';
export default function ErrorPage({reset}:{reset:()=>void}){return <div className="wrap section"><h1>Service unavailable</h1><p>تعذر تحميل الصفحة. Please try again.</p><button onClick={reset} className="button primary">Retry / إعادة المحاولة</button></div>}
