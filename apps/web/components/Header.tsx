'use client';
import Link from 'next/link';
import {usePathname} from 'next/navigation';
import {useState} from 'react';
import {Menu,X,ArrowUpRight,Globe2} from 'lucide-react';
import type {Locale,Chrome} from '../lib/api';
import {menuLinks,headerRoutes} from '../lib/chrome';
export function Header({locale,brand,logo,contact,nav,chrome={}}:{locale:Locale;brand:string;logo:string;contact:Record<string,string>;nav:Record<string,string>;chrome?:Chrome}){
 const ar=locale==='ar',[open,setOpen]=useState(false),path=usePathname(),other=ar?'en':'ar';
 const t=(en:string,a:string)=>ar?a:en;
 const langPath=path.replace(/^\/(en|ar)(?=\/|$)/,'/'+other);
 const links=menuLinks(chrome.header_links,headerRoutes,locale,nav);
 const switchLanguage=<Link className="language-link" href={langPath} onClick={()=>setOpen(false)}><Globe2 size={16}/>{ar?'English':'العربية'}</Link>;
 return <header className={chrome.sticky_header===false?'nonsticky':''} onKeyDown={e=>{if(e.key==='Escape')setOpen(false)}}>
 {chrome.topbar!==false&&<div className="topbar"><div className="wrap topinner"><span>{(ar?chrome.topbar_ar:chrome.topbar_en)||t('International aviation inquiries • Egypt','استفسارات طيران دولية • مصر')}</span><div>{contact.email&&<a href={'mailto:'+contact.email}>{contact.email}</a>}{switchLanguage}</div></div></div>}
 <div className="wrap navbar"><Link href={'/'+locale} className="brand"><img src={logo} alt={brand} width="48" height="48"/><span>{brand}<small>{(ar?chrome.brand_subtitle_ar:chrome.brand_subtitle_en)||t('INTERNATIONAL AVIATION','حلول الطيران الدولي')}</small></span></Link>
 <button className="menu" aria-label={t('Menu','القائمة')} aria-expanded={open} aria-controls="main-navigation" onClick={()=>setOpen(!open)}>{open?<X/>:<Menu/>}</button>
 <nav id="main-navigation" className={open?'nav open':'nav'} aria-label={t('Main navigation','القائمة الرئيسية')}>{links.map(link=><Link onClick={()=>setOpen(false)} key={link.route} href={link.href} aria-current={path===link.href?'page':undefined}>{link.label}</Link>)}{chrome.topbar===false&&switchLanguage}{chrome.header_quote!==false&&<Link onClick={()=>setOpen(false)} className="button gold" href={'/'+locale+'/quote'}>{(ar?chrome.quote_ar:chrome.quote_en)||t('Request a quote','طلب عرض سعر')}<ArrowUpRight size={17}/></Link>}</nav></div></header>
}
