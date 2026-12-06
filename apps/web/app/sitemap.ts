import type { MetadataRoute } from 'next';
import {entries} from '../lib/api';
export const dynamic='force-dynamic';
export default async function sitemap():Promise<MetadataRoute.Sitemap>{if(process.env.PUBLIC_LAUNCH!=='true')return [];const base=process.env.PUBLIC_SITE_URL||'http://localhost:3000';const routes=['','/services','/aircraft','/quote','/about','/contact','/tools','/industries','/insights','/faq','/coverage','/how-charter-works'];for(const [kind,path] of [['service','services'],['aircraft','aircraft'],['article','insights'],['industry','industries']])for(const e of await entries(kind))routes.push('/'+path+'/'+e.slug);return ['en','ar'].flatMap(l=>routes.map(p=>({url:base+'/'+l+p,alternates:{languages:{en:base+'/en'+p,ar:base+'/ar'+p}}})))}
