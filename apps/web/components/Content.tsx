import Link from 'next/link';
import {safeRich} from '../lib/safe-rich';
import { ArrowUpRight,Plane,Package,Globe2,ShieldCheck,BriefcaseBusiness } from 'lucide-react';
import { local,media,entryImage,isIllustrativeImage,entries,type Entry,type Locale } from '../lib/api';
export function EntryCards({items,locale,route}:{items:Entry[];locale:Locale;route:string}){
 const ar=locale==='ar';
 return <div className={'cards cards-'+route}>{items.map((item,i)=>{
 const image=entryImage(item),aircraft=item.kind==='aircraft',article=item.kind==='article';
 const Icon=aircraft?Plane:article?Globe2:/private|business|executive|corporate/.test(item.slug)?BriefcaseBusiness:/international|travel|global/.test(item.slug)?Globe2:/responsib|safety|privacy/.test(item.slug)?ShieldCheck:Package;
 return <article className={'entry entry-'+item.kind+(image?' has-photo':' no-photo')} key={item.id}>
 {image?<div className="entry-media"><img className="entry-photo" src={image} alt={isIllustrativeImage(image)?(ar?'مشهد توضيحي للطيران':'Illustrative aviation scene'):local(item.title,locale)} loading="lazy"/>{isIllustrativeImage(image)&&<span className="photo-disclosure">{ar?'صورة توضيحية':'Illustrative image'}</span>}</div>:aircraft?<div className={'aircraft-art art'+(i%3)} aria-hidden="true"><span className="aircraft-art-label">{ar?'فئة طائرة':'AIRCRAFT CATEGORY'}</span><Plane size={64} strokeWidth={1.05}/><span className="aircraft-art-index">{String(i+1).padStart(2,'0')}</span></div>:null}
 <div className="entrybody">
 {!image&&!aircraft&&<div className="entry-icon" aria-hidden="true"><Icon size={24} strokeWidth={1.5}/></div>}
 <span className="eyebrow">{article?(ar?'رؤى الطيران':'AVIATION INSIGHTS'):aircraft?(ar?'مرجع للاستفسار':'INQUIRY REFERENCE'):(ar?'استكشف':'EXPLORE')}</span>
 <h3><Link className="entry-title" href={'/'+locale+'/'+route+'/'+item.slug}>{local(item.title,locale)}</Link></h3><p>{local(item.summary,locale)}</p>
 <Link className="entry-more" href={'/'+locale+'/'+route+'/'+item.slug} aria-label={(ar?'المزيد عن ':'Discover more about ')+local(item.title,locale)}>{ar?'المزيد':'Discover more'}<ArrowUpRight size={17}/></Link></div></article>
 })}</div>
}
export async function Sections({item,locale}:{item:Entry;locale:Locale}){
 const blocks=await Promise.all((item.sections||[]).filter(s=>s.enabled!==false).map(async(s,i)=>{
 const kind:Record<string,string>={services:'service',aircraft:'aircraft',industries:'industry',articles:'article',faq:'faq'};
 const items=kind[s.type]?await entries(kind[s.type]):[];
 const home=item.kind==='page'&&item.slug==='home';
 const limit:Record<string,number>={services:6,aircraft:3,industries:4,articles:3,faq:6};
 const visibleItems=home?items.slice(0,limit[s.type]||items.length):items;
 const directory=s.type==='articles'?'insights':s.type;
 const title=local(s.title,locale),body=local(s.body,locale),rich=safeRich(local(s.rich_body,locale)),image=entryImage(s);
 const theme=s.theme==='dark'?'dark':s.theme==='soft'?'soft':'';
 const vis=s.visibility==='mobile'?' mobile-only':s.visibility==='desktop'?' desktop-only':'';
 return <div key={i} className={('block-'+s.type+vis).trim()}>
 {s.type==='quick'?<div className="wrap quick"><div><span className="eyebrow">{locale==='ar'?'ابدأ استفسارك':'START AN INQUIRY'}</span><h3>{title}</h3>{body&&<p>{body}</p>}</div><Link href={'/'+locale+'/quote?type=cargo'}>{locale==='ar'?'الشحن الجوي':'Air cargo'}<ArrowUpRight/></Link><Link href={'/'+locale+'/quote?type=private'}>{locale==='ar'?'الطيران الخاص':'Private aviation'}<ArrowUpRight/></Link></div>:s.type==='process'?<Process locale={locale} title={title} body={body}/>:s.type==='coverage'?<Coverage locale={locale} title={title} body={body}/>:s.type==='responsibility'?<Responsibility locale={locale} title={title} body={body}/>:<section className={'section '+theme}><div className={'wrap '+(s.width==='wide'||kind[s.type]?'':'narrow')}>
 {title&&<div className="sectionhead"><div>{kind[s.type]&&<span className="eyebrow section-kicker">{locale==='ar'?'اكتشف المزيد':'EXPLORE THE DIRECTORY'}</span>}<h2>{title}</h2></div>{home&&kind[s.type]&&<Link className="textlink directory-link" href={'/'+locale+'/'+directory}>{locale==='ar'?'عرض الكل':'View all'}<ArrowUpRight size={18}/></Link>}</div>}{image&&<img className="sectionimage" src={image} alt={title||local(item.title,locale)}/>}
 {rich?<div className="rich-prose" dangerouslySetInnerHTML={{__html:rich}}/>:body&&<p className="prose">{body}</p>}
 {s.type==='faq'?visibleItems.map(x=><details key={x.id}><summary>{local(x.title,locale)}</summary><p>{local(x.summary,locale)}</p></details>):kind[s.type]?<EntryCards items={visibleItems} locale={locale} route={directory}/>:null}
 {s.type==='cta'&&<Link className={'button '+(theme==='dark'?'gold':'primary')} href={'/'+locale+'/quote'}>{local(s.cta,locale)||(locale==='ar'?'اطلب عرض سعر':'Request a quote')}</Link>}</div></section>}</div>;
 }));
 return <>{blocks}</>;
}
export function Process({locale,title,body}:{locale:Locale;title?:string;body?:string}){const ar=locale==='ar';return <section className="section soft"><div className="wrap"><span className="eyebrow">{ar?'آلية العمل':'HOW IT WORKS'}</span><h2>{title||(ar?'من الاستفسار إلى مراجعة الخيارات':'From inquiry to assessed options')}</h2><div className="process">{(ar?['أرسل متطلباتك','راجع تفاصيل الطلب','تقييم الخيارات المتاحة','استلم عرضاً بعد المراجعة']:['Submit requirements','Review inquiry details','Assess available options','Receive a tailored quotation']).map((s,i)=><div key={s}><span>0{i+1}</span><h3>{s}</h3></div>)}</div><p className="muted">{body||(ar?'تخضع الترتيبات النهائية للموافقات المطلوبة.':'Final arrangements remain subject to the required approvals.')}</p></div></section>}
export async function Coverage({locale,title,body}:{locale:Locale;title?:string;body?:string}){const ar=locale==='ar';const regions=await entries('region');return <section className="section dark"><div className="wrap editorial"><div><span className="eyebrow">{ar?'الأسواق المستهدفة':'INTERNATIONAL INQUIRIES'}</span><h2>{title||(ar?'استفسارات عبر الحدود':'Beyond borders.')}</h2><p>{body||(ar?'نرحب بالاستفسارات من الأسواق الدولية. لا يمثل ذلك تأكيداً لتغطية تشغيلية أو توافر الطائرات.':'International inquiries are welcomed. This does not represent confirmed operating coverage or aircraft availability.')}</p><div className="regions">{regions.map(x=><span key={x.id}>{local(x.title,locale)}</span>)}</div></div><div className="globeart" aria-hidden="true"><Globe2 size={200} strokeWidth={0.6}/><span className="orbit"/></div></div></section>}
export function Responsibility({locale,title,body}:{locale:Locale;title?:string;body?:string}){return <section className="section"><div className="wrap notice"><ShieldCheck size={34}/><div><h3>{title||(locale==='ar'?'المسؤولية التشغيلية':'Operational responsibility')}</h3><p>{body||(locale==='ar'?'يتم تقييم كل استفسار وفق توافر الطائرات واللوائح والموافقات المعمول بها.':'Each inquiry is assessed against aircraft availability, applicable regulations and approvals.')}</p></div></div></section>}
