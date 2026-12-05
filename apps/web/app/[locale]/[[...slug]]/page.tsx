import Link from 'next/link';
import { notFound } from 'next/navigation';
import { ArrowUpRight,ArrowDownRight } from 'lucide-react';
import type { Metadata } from 'next';
import { entries,entry,entryPage,site,local,media,entryImage,type Locale } from '../../../lib/api';
import { EntryCards,Sections,Process,Coverage,Responsibility } from '../../../components/Content';
import { InquiryForm } from '../../../components/InquiryForm';
import { HeroSlider,type Slide } from '../../../components/HeroSlider';
type Props={params:Promise<{locale:string;slug?:string[]}>;searchParams:Promise<Record<string,string|undefined>>};
const lists:Record<string,string>={services:'service',aircraft:'aircraft',industries:'industry',insights:'article',faq:'faq'};
const base=()=>process.env.PUBLIC_SITE_URL||'http://localhost:3000';
export async function generateMetadata({params}:Props):Promise<Metadata>{const {locale,slug=[]}=await params;const l=locale==='ar'?'ar':'en',p=slug[0]||'home',item=slug[1]&&lists[p]?await entry(lists[p],slug[1]):await entry('page',p);const title=item?.seo?.[l]?.title||local(item?.title,l)||p;const description=item?.seo?.[l]?.description||local(item?.summary,l)||undefined;const suffix=slug.length?'/'+slug.join('/'):'';
const config=await site();const brand=config.settings.brand||{};const favicon=media(brand.favicon)||'/brand/favicon.svg';
return {title:title+' | '+(brand.name||'Embraer Charter'),icons:{icon:favicon},description,alternates:{canonical:base()+'/'+l+suffix,languages:{en:base()+'/en'+suffix,ar:base()+'/ar'+suffix}},robots:{index:process.env.PUBLIC_LAUNCH==='true',follow:process.env.PUBLIC_LAUNCH==='true'},openGraph:{title,description,locale:l==='ar'?'ar_EG':'en_US',type:'website'}}}
export default async function Page({params,searchParams}:Props){const {locale,slug=[]}=await params;if(locale!=='en'&&locale!=='ar')notFound();const l=locale as Locale,ar=l==='ar',t=(en:string,a:string)=>ar?a:en,query=await searchParams,p=slug[0]||'home';
 const quote='/'+l+'/quote';
 if(slug.length>2)notFound();
 if(p==='home'&&slug.length===0){
 const [home,config]=await Promise.all([entry('page','home'),site()]);if(!home)notFound();
 const hero=config.hero;
 const route=(key:string|undefined,fallback:string)=>({quote:quote,cargo:quote+'?type=cargo',private:quote+'?type=private',aircraft:'/'+l+'/aircraft',services:'/'+l+'/services',contact:'/'+l+'/contact'} as Record<string,string>)[key||'']||fallback;
 const read=(en?:string,a?:string)=>ar?a:en;
 const settings=(hero?.slides||[]).filter(s=>s.enabled!==false).slice(0,8);
 const slides:Slide[]=(settings.length?settings:[{use_home:true}]).map(s=>{
 const useHome=s.use_home===true;
 const own=entryImage(s)||(useHome?entryImage(home):undefined);
 const image=own||(useHome?'/brand/cargo-hero.avif':'/brand/flight-lines.svg');
 const title=(useHome?local(home.title,l):read(s.title_en,s.title_ar))||local(home.title,l);
 const summary=(useHome?local(home.summary,l):read(s.summary_en,s.summary_ar))||local(home.summary,l);
 return {title,summary,eyebrow:read(s.eyebrow_en,s.eyebrow_ar)||t('CARGO CHARTER / EXECUTIVE AVIATION','الشحن الجوي / طيران رجال الأعمال'),image,mobileImage:media(s.library_mobile_image)||media(s.mobile_image),credit:!own&&useHome?t('AI-generated illustration · Not an actual company aircraft','صورة توضيحية مولدة بالذكاء الاصطناعي · ليست طائرة مملوكة للشركة'):!own||s.illustrative!==false?t('Illustrative visual · Not an actual company aircraft','صورة توضيحية · ليست طائرة مملوكة للشركة'):'',mirror:!own&&useHome,overlay:Math.min(95,Math.max(65,Number(s.overlay)||85)),primaryLabel:read(s.primary_en,s.primary_ar)||t('Request a charter quote','اطلب عرض تأجير'),primaryHref:route(s.primary_route,quote),secondaryLabel:read(s.secondary_en,s.secondary_ar)||t('Explore aircraft types','استكشف أنواع الطائرات'),secondaryHref:route(s.secondary_route,'/'+l+'/aircraft')};
 });
 return <><HeroSlider key={l} slides={slides} locale={l} autoplay={hero?.autoplay===true} interval={Math.min(20,Math.max(5,Number(hero?.interval)||7))}/><Sections item={home} locale={l}/></>}


 if(p==='quote'&&slug.length===1)return <><div className="pagehero"><div className="wrap"><span className="eyebrow">{t('CHARTER INQUIRY','استفسار التأجير')}</span><h1>{t('Request a quote','طلب عرض سعر')}</h1><p>{t('Share your requirements for review. No reservation is created by this form.','شارك متطلباتك للمراجعة. لا ينشئ هذا النموذج حجزاً مؤكداً.')}</p></div></div><section className="section"><div className="wrap narrow"><InquiryForm locale={l} initialType={query.type} aircraft={query.aircraft}/></div></section></>;
 if(lists[p]&&slug.length===1){const pageNumber=Math.min(1000,Math.max(1,Number.parseInt(String(query.page||'1'),10)||1));const search=String(query.q||'').slice(0,100);const result=await entryPage(lists[p],search,pageNumber);const items=result.data;const pageLink=(n:number)=>'?'+new URLSearchParams({q:search,page:String(n)}).toString();const title=({services:t('Charter services','خدمات التأجير'),aircraft:t('Aircraft directory','دليل الطائرات'),industries:t('Industries','القطاعات'),insights:t('Aviation insights','رؤى الطيران'),faq:t('Frequently asked questions','الأسئلة الشائعة')} as Record<string,string>)[p];return <><div className="pagehero"><div className="wrap"><span className="eyebrow">{t('EXPLORE','استكشف')}</span><h1>{title}</h1></div></div><section className="section"><div className="wrap"><form className="search" method="get"><label>{t('Search','بحث')}<input name="q" defaultValue={search} maxLength={100}/></label><button className="button primary">{t('Search','بحث')}</button></form>{items.length?p==='faq'?items.map(x=><details key={x.id}><summary>{local(x.title,l)}</summary><p>{local(x.summary,l)}</p></details>):<EntryCards items={items} locale={l} route={p}/>:<p>{t('No published entries found.','لا توجد نتائج منشورة.')}</p>}{result.last_page>1&&<nav className="pagination" aria-label={t('Pagination','صفحات النتائج')}>{pageNumber>1&&<Link className="button outline" href={pageLink(pageNumber-1)}>{t('Previous','السابق')}</Link>}<span>{result.current_page} / {result.last_page}</span>{pageNumber<result.last_page&&<Link className="button outline" href={pageLink(pageNumber+1)}>{t('Next','التالي')}</Link>}</nav>}</div></section></>}
 const item=slug.length===2&&lists[p]?await entry(lists[p],slug[1]):slug.length===1?await entry('page',p):null;if(!item)notFound();return <><div className="pagehero"><div className="wrap"><Link className="eyebrow" href={'/'+l+(slug.length===2?'/'+p:'')}>{t('BACK / EXPLORE','العودة / استكشف')}</Link><h1>{local(item.title,l)}</h1><p>{local(item.summary,l)}</p></div></div>{entryImage(item)&&<div className="wrap imagebanner"><img src={entryImage(item)} alt={local(item.title,l)}/></div>}<Sections item={item} locale={l}/>{p==='contact'||item.kind==='aircraft'||item.kind==='service'?<section className="section"><div className="wrap narrow"><InquiryForm locale={l} initialType={['private-jet','private-jets'].includes(item.slug)?'private':item.slug==='business-aviation'?'business':['heavy-cargo','specialized-cargo','il-76','hercules'].includes(item.slug)?'cargo':'general'} aircraft={item.kind==='aircraft'?local(item.title,l):undefined}/></div></section>:null}<Responsibility locale={l}/></>
}
