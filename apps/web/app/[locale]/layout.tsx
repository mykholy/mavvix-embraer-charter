import type { ReactNode,CSSProperties } from 'react';
import { notFound } from 'next/navigation';
import Link from 'next/link';
import {MessageCircle,ArrowUpRight} from 'lucide-react';
import { site,media,type Locale } from '../../lib/api';
import { Header } from '../../components/Header';
import {menuLinks,footerRoutes,socialUrl} from '../../lib/chrome';
import '@fontsource-variable/manrope';
import '@fontsource-variable/inter';
import '@fontsource/ibm-plex-sans-arabic/400.css';
import '@fontsource/ibm-plex-sans-arabic/600.css';
import '@fontsource/ibm-plex-sans-arabic/700.css';
import '../globals.css';
export const dynamic='force-dynamic';
export default async function Layout({children,params}:{children:ReactNode;params:Promise<{locale:string}>}){
 const {locale}=await params;if(locale!=='en'&&locale!=='ar')notFound();
 const l=locale as Locale, ar=l==='ar', data=await site(),s=data.settings||{}, brand=s.brand||{},a=s.appearance||{},contact=s.contact||{};
 const color=(k:string,f:string)=>/^#[0-9a-f]{6}$/i.test(a[k]||'')?a[k]:f;
 const style={'--navy':color('primary','#071426'),'--blue':color('secondary','#102D4B'),'--accent':color('accent','#2785C4'),'--gold':color('gold','#C8A66A'),'--paper':color('background','#F5F7FA'),'--ink':color('text','#071426')} as CSSProperties;
 const name=brand.name||'Embraer Charter',chrome=data.chrome||{};
 const social=[['Facebook',socialUrl(chrome.facebook_url,['facebook.com'])],['Instagram',socialUrl(chrome.instagram_url,['instagram.com'])],['LinkedIn',socialUrl(chrome.linkedin_url,['linkedin.com'])]] as const;
 return <html lang={l} dir={ar?'rtl':'ltr'}><body style={style}><a className="skip" href="#main">{ar?'انتقل للمحتوى':'Skip to content'}</a>
 <Header locale={l} brand={name} logo={media(brand.logo)||'/brand/logo.svg'} contact={contact} nav={s.navigation||{}} chrome={chrome}/>
 <main id="main">{children}</main>{chrome.floating_contact!==false&&<aside className="floating-contact" aria-label={ar?'التواصل السريع':'Quick contact'}>{contact.whatsapp&&/^\+[0-9]{7,15}$/.test(contact.whatsapp)?<a href={'https://wa.me/'+contact.whatsapp.slice(1)} target="_blank" rel="noopener noreferrer"><MessageCircle size={21}/><span>{ar?'واتساب':'WhatsApp'}</span></a>:<Link href={'/'+l+'/quote'}><ArrowUpRight size={21}/><span>{ar?'استفسار':'Inquire'}</span></Link>}</aside>}<footer><div className="wrap footergrid"><div><div className="wordmark">{brand.footer_logo&&media(brand.footer_logo)?<img src={media(brand.footer_logo)} alt={name} width={160}/>:name}</div><p>{(ar?brand.tagline_ar:brand.tagline_en)||(ar?'استفسارات تأجير الطائرات للأسواق الدولية.':'International aircraft charter inquiries.')}</p><small>{ar?'تخضع جميع الطلبات للتوافر والموافقات التشغيلية.':'All inquiries are subject to availability and operational approvals.'}</small></div><div><h3>{(ar?chrome.footer_title_ar:chrome.footer_title_en)||(ar?'استكشف':'Explore')}</h3>{menuLinks(chrome.footer_links,footerRoutes,l,s.navigation||{}).map(link=><Link key={link.route} href={link.href}>{link.label}</Link>)}</div><div><h3>{(ar?chrome.contact_title_ar:chrome.contact_title_en)||(ar?'استفسارات التأجير':'Charter inquiries')}</h3>{chrome.footer_quote!==false&&<Link className="button gold" href={'/'+l+'/quote'}>{(ar?chrome.quote_ar:chrome.quote_en)||(ar?'اطلب عرض سعر':'Request a quote')}</Link>}{contact.email&&<a href={'mailto:'+contact.email}>{contact.email}</a>}{contact.phone&&/^\+[0-9]{7,15}$/.test(contact.phone)&&<a dir="ltr" href={'tel:'+contact.phone}>{contact.phone}</a>}{contact.whatsapp&&/^\+[0-9]{7,15}$/.test(contact.whatsapp)&&<a href={'https://wa.me/'+contact.whatsapp.slice(1)} rel="noopener noreferrer" target="_blank">WhatsApp</a>}{(ar?contact.address_ar:contact.address_en)&&<p>{ar?contact.address_ar:contact.address_en}</p>}<div className="footer-social">{social.map(([label,url])=>url&&<a key={label} href={url} target="_blank" rel="noopener noreferrer">{label}</a>)}</div></div></div><div className="wrap footnote">© {new Date().getFullYear()} {name}. <span>Developed by Mavvix Software</span></div></footer></body></html>
}
