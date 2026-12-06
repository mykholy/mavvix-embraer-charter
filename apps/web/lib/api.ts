import {cache} from 'react';
export type Locale='en'|'ar';
export type Localized=Partial<Record<Locale,string>>;
export type Entry={id:number;kind:string;slug:string;title:Localized;summary:Localized;sections?:{type:string;title:Localized;body:Localized;rich_body?:Localized;cta?:Localized;image?:string;library_image?:string;theme?:string;enabled?:boolean;width?:string;visibility?:string}[];seo?:Partial<Record<Locale,{title?:string;description?:string}>>;image?:string;library_image?:string;featured:boolean};
export type HeroSlideConfig={enabled?:boolean;use_home?:boolean;title_en?:string;title_ar?:string;summary_en?:string;summary_ar?:string;eyebrow_en?:string;eyebrow_ar?:string;image?:string;library_image?:string;mobile_image?:string;library_mobile_image?:string;illustrative?:boolean;overlay?:number;primary_en?:string;primary_ar?:string;primary_route?:string;secondary_en?:string;secondary_ar?:string;secondary_route?:string};
export type MenuLink={route:string;label_en?:string;label_ar?:string;enabled?:boolean};
export type Chrome={planning_tools?:boolean;topbar?:boolean;sticky_header?:boolean;header_quote?:boolean;floating_contact?:boolean;footer_quote?:boolean;topbar_en?:string;topbar_ar?:string;brand_subtitle_en?:string;brand_subtitle_ar?:string;quote_en?:string;quote_ar?:string;footer_title_en?:string;footer_title_ar?:string;contact_title_en?:string;contact_title_ar?:string;header_links?:MenuLink[];footer_links?:MenuLink[];facebook_url?:string;instagram_url?:string;linkedin_url?:string};
export type Site={chrome?:Chrome|null;settings:Record<string,Record<string,string>>;hero?:{autoplay?:boolean;interval?:number;slides?:HeroSlideConfig[]}|null;launch:boolean};
export const apiUrl=()=> (process.env.API_URL||'http://127.0.0.1:8000').replace(/\/$/,'');
export const local=(v:Localized|undefined,l:Locale)=>v?.[l]||'';
export function internalHeaders():Record<string,string>{const token=process.env.CHARTER_INTERNAL_API_TOKEN;return token?{'X-Charter-Internal-Token':token}:{};}
export const get=cache(async <T,>(path:string):Promise<T|null>=>{const res=await fetch(apiUrl()+'/api/v1'+path,{headers:internalHeaders(),cache:'no-store',signal:AbortSignal.timeout(10000)});if(res.status===404)return null;if(!res.ok)throw new Error('Content service unavailable');return res.json();});
export type EntryPage={data:Entry[];current_page:number;last_page:number;total:number};
export async function entryPage(kind:string,q='',page=1){const params=new URLSearchParams({page:String(page)});if(q)params.set('q',q.slice(0,100));return (await get<EntryPage>('/content/'+kind+'?'+params))||{data:[],current_page:1,last_page:1,total:0};}
export async function entries(kind:string,q=''){return (await entryPage(kind,q)).data;}
export async function entry(kind:string,slug:string){return get<Entry>('/content/'+kind+'/'+encodeURIComponent(slug));}
export async function site(){const s=await get<Site>('/site');if(!s)throw new Error('Site configuration unavailable');return s;}
export function entryImage(item:{image?:string;library_image?:string}){return media(item.library_image)||media(item.image);}
export function media(path?:string){if(!path)return undefined;if(path==='content/library/mavvix-cargo-hero.avif')return '/brand/cargo-hero.avif';if(path==='content/library/mavvix-private-jet.avif')return '/brand/private-jet.avif';if(path.startsWith('/brand/'))return path;if(!/^[a-zA-Z0-9_./-]+$/.test(path)||path.includes('..')||path.startsWith('/'))return undefined;return '/media/'+path;}

export function isIllustrativeImage(path?:string){return path==='/brand/cargo-hero.avif'||path==='/brand/private-jet.avif'||/^\/media\/content\/library\/mavvix-concept-[a-z0-9-]+\.webp$/.test(path||'');}
