'use client';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { useState } from 'react';
import { Menu,X,ArrowUpRight,Globe2 } from 'lucide-react';
import type { Locale } from '../lib/api';
export function Header({locale,brand,logo,contact,nav}:{locale:Locale;brand:string;logo:string;contact:Record<string,string>;nav:Record<string,string>}) {
 const ar=locale==='ar', [open,setOpen]=useState(false),path=usePathname();
 const links=[['',ar?nav.home_ar||'الرئيسية':nav.home||'Home'],['/services',ar?nav.services_ar||'الخدمات':nav.services||'Services'],['/aircraft',ar?nav.aircraft_ar||'الطائرات':nav.aircraft||'Aircraft'],['/about',ar?nav.about_ar||'عن الشركة':nav.about||'About'],['/insights',ar?nav.insights_ar||'رؤى الطيران':nav.insights||'Insights'],['/contact',ar?nav.contact_ar||'التواصل':nav.contact||'Contact']];
 const other=ar?'en':'ar';
 return <header><div className="topbar"><div className="wrap topinner"><span>{ar?'استفسارات طيران دولية • مصر':'International aviation inquiries • Egypt'}</span><div>{contact.email&&<a href={'mailto:'+contact.email}>{contact.email}</a>} <Link href={path.replace(/^\/(en|ar)(?=\/|$)/,'/'+other)}><Globe2 size={14}/>{ar?'English':'العربية'}</Link></div></div></div>
 <div className="wrap navbar"><Link href={'/'+locale} className="brand"><img src={logo} alt={brand} width="48" height="48"/><span>{brand}<small>{ar?'حلول الطيران الدولي':'INTERNATIONAL AVIATION'}</small></span></Link>
 <button className="menu" aria-label={ar?'القائمة':'Menu'} aria-expanded={open} onClick={()=>setOpen(!open)}>{open?<X/>:<Menu/>}</button>
 <nav className={open?'nav open':'nav'} aria-label={ar?'القائمة الرئيسية':'Main navigation'}>{links.map(([href,title])=><Link onClick={()=>setOpen(false)} key={href} href={'/'+locale+href} aria-current={path==='/'+locale+href?'page':undefined}>{title}</Link>)}<Link onClick={()=>setOpen(false)} className="button gold" href={'/'+locale+'/quote'}>{ar?'طلب عرض سعر':'Request a quote'}<ArrowUpRight size={17}/></Link></nav></div></header>
}
