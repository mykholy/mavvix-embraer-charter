import type { MetadataRoute } from 'next';
export default function robots():MetadataRoute.Robots{return {rules:{userAgent:'*',allow:process.env.PUBLIC_LAUNCH==='true'?'/':undefined,disallow:process.env.PUBLIC_LAUNCH==='true'?['/api/']:['/']},sitemap:process.env.PUBLIC_LAUNCH==='true'?(process.env.PUBLIC_SITE_URL||'http://localhost:3000')+'/sitemap.xml':undefined}}
