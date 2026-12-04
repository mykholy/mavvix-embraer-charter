import Link from 'next/link';
import { ArrowUpRight,Plane,Package,Globe2,ShieldCheck,BriefcaseBusiness } from 'lucide-react';
import { local,media,entries,type Entry,type Locale } from '../lib/api';
export function EntryCards({items,locale,route}:{items:Entry[];locale:Locale;route:string}){return <div className="cards">{items.map((item,i)=><article className="entry" key={item.id}>{item.image?<img src={media(item.image)} alt={local(item.title,locale)} loading="lazy"/>:<div className={'cardart art'+(i%3)} aria-hidden="true">{item.kind==='aircraft'?<Plane size={48}/>:i%2?<BriefcaseBusiness size={48}/>:<Package size={48}/>}</div>}<div className="entrybody"><span className="eyebrow">{String(i+1).padStart(2,'0')} / {locale==='ar'?'استكشف':'EXPLORE'}</span><h3>{local(item.title,locale)}</h3><p>{local(item.summary,locale)}</p><Link href={'/'+locale+'/'+route+'/'+item.slug}>{locale==='ar'?'المزيد':'Discover more'}<ArrowUpRight size={16}/></Link></div></article>)}</div>}
export async function Sections({item,locale}:{item:Entry;locale:Locale}){
 const blocks=await Promise.all((item.sections||[]).filter(s=>s.enabled!==false).map(async(s,i)=>{
 const kind:Record<string,string>={services:'service',aircraft:'aircraft',industries:'industry',articles:'article',faq:'faq'};
 const items=kind[s.type]?await entries(kind[s.type]):[];
 const title=local(s.title,locale),body=local(s.body,locale),image=media(s.image);
 const theme=s.theme==='dark'?'dark':s.theme==='soft'?'soft':'';
 const vis=s.visibility==='mobile'?' mobile-only':s.visibility==='desktop'?' desktop-only':'';
 return <div key={i} className={vis.trim()}>
 {s.type==='process'?<Process locale={locale}/>:s.type==='coverage'?<Coverage locale={locale}/>:s.type==='responsibility'?<Responsibility locale={locale}/>:<section className={'section '+theme}><div className={'wrap '+(s.width==='wide'||kind[s.type]?'':'narrow')}>
 {title&&<h2>{title}</h2>}{image&&<img className="sectionimage" src={image} alt={title||local(item.title,locale)}/>}
 {body&&<p className="prose">{body}</p>}
 {s.type==='faq'?items.map(x=><details key={x.id}><summary>{local(x.title,locale)}</summary><p>{local(x.summary,locale)}</p></details>):kind[s.type]?<EntryCards items={items} locale={locale} route={s.type==='articles'?'insights':s.type}/>:null}
 {s.type==='cta'&&<Link className="button primary" href={'/'+locale+'/quote'}>{locale==='ar'?'اطلب عرض سعر':'Request a quote'}</Link>}</div></section>}</div>;
 }));
 return <>{blocks}</>;
}
export function Process({locale}:{locale:Locale}){const ar=locale==='ar';return <section className="section soft"><div className="wrap"><span className="eyebrow">{ar?'آلية العمل':'HOW IT WORKS'}</span><h2>{ar?'من الاستفسار إلى مراجعة الخيارات':'From inquiry to assessed options'}</h2><div className="process">{(ar?['أرسل متطلباتك','راجع تفاصيل الطلب','تقييم الخيارات المتاحة','استلم عرضاً بعد المراجعة']:['Submit requirements','Review inquiry details','Assess available options','Receive a tailored quotation']).map((s,i)=><div key={s}><span>0{i+1}</span><h3>{s}</h3></div>)}</div><p className="muted">{ar?'تخضع الترتيبات النهائية للموافقات المطلوبة.':'Final arrangements remain subject to the required approvals.'}</p></div></section>}
export function Coverage({locale}:{locale:Locale}){const ar=locale==='ar';return <section className="section dark"><div className="wrap editorial"><div><span className="eyebrow">{ar?'الأسواق المستهدفة':'INTERNATIONAL INQUIRIES'}</span><h2>{ar?'استفسارات عبر الحدود':'Beyond borders.'}</h2><p>{ar?'نرحب بالاستفسارات من الأسواق الدولية. لا يمثل ذلك تأكيداً لتغطية تشغيلية أو توافر الطائرات.':'International inquiries are welcomed. This does not represent confirmed operating coverage or aircraft availability.'}</p><div className="regions">{(ar?['أوروبا','الشرق الأوسط','أفريقيا','آسيا والمحيط الهادئ','الأمريكتان']:['Europe','Middle East','Africa','Asia-Pacific','Americas']).map(x=><span key={x}>{x}</span>)}</div></div><div className="globeart" aria-hidden="true"><Globe2 size={200} strokeWidth={0.6}/><span className="orbit"/></div></div></section>}
export function Responsibility({locale}:{locale:Locale}){return <section className="section"><div className="wrap notice"><ShieldCheck size={34}/><div><h3>{locale==='ar'?'المسؤولية التشغيلية':'Operational responsibility'}</h3><p>{locale==='ar'?'يتم تقييم كل استفسار وفق توافر الطائرات واللوائح والموافقات المعمول بها.':'Each inquiry is assessed against aircraft availability, applicable regulations and approvals.'}</p></div></div></section>}
