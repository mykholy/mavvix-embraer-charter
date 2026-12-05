'use client';
import Link from 'next/link';
import {ArrowUpRight,ChevronLeft,ChevronRight,Pause,Play} from 'lucide-react';
import {useEffect,useState,type CSSProperties} from 'react';
export type Slide={title:string;summary:string;eyebrow:string;image:string;mobileImage?:string;credit:string;mirror:boolean;overlay:number;primaryLabel:string;primaryHref:string;secondaryLabel:string;secondaryHref:string};
export function HeroSlider({slides,locale,autoplay,interval}:{slides:Slide[];locale:'en'|'ar';autoplay:boolean;interval:number}){
 const [index,setIndex]=useState(0),[paused,setPaused]=useState(!autoplay),[hover,setHover]=useState(false),[focused,setFocused]=useState(false),[reduced,setReduced]=useState(false);
 const ar=locale==='ar',t=(en:string,a:string)=>ar?a:en,slide=slides[index]||slides[0],many=slides.length>1;
 useEffect(()=>{const m=window.matchMedia('(prefers-reduced-motion: reduce)');const sync=()=>setReduced(m.matches);sync();m.addEventListener('change',sync);return()=>m.removeEventListener('change',sync)},[]);
 useEffect(()=>{if(!many||paused||hover||focused||reduced)return;const timer=window.setInterval(()=>setIndex(i=>(i+1)%slides.length),interval*1000);return()=>window.clearInterval(timer)},[many,paused,hover,focused,reduced,slides.length,interval]);
 const change=(n:number)=>{setPaused(true);setIndex((n+slides.length)%slides.length)};
 return <section className="hero managed-hero" aria-roledescription={t('carousel','عرض شرائح')} aria-label={t('Charter highlights','أبرز خدمات التأجير')} onMouseEnter={()=>setHover(true)} onMouseLeave={()=>setHover(false)} onFocusCapture={()=>setFocused(true)} onBlurCapture={e=>{if(!e.currentTarget.contains(e.relatedTarget as Node|null))setFocused(false)}} style={{'--hero-overlay':slide.overlay/100} as CSSProperties}>
 <div className={'hero-visual'+(slide.mirror?' conceptual':'')} aria-hidden="true"><picture>{slide.mobileImage&&<source media="(max-width: 580px)" srcSet={slide.mobileImage}/>}<img key={slide.image} src={slide.image} alt="" fetchPriority={index===0?'high':'auto'} width={1200} height={614}/></picture></div>
 <div className="hero-shade" aria-hidden="true"/>
 <div className="wrap herogrid"><div><span className="eyebrow goldtext">{slide.eyebrow}</span><h1>{slide.title}<span>.</span></h1><p>{slide.summary}</p><div className="actions"><Link className="button gold" href={slide.primaryHref}>{slide.primaryLabel}<ArrowUpRight/></Link><Link className="button ghost" href={slide.secondaryHref}>{slide.secondaryLabel}</Link></div></div><div className="heronote"><span>{t('INTERNATIONAL','دولي')}</span><div className="hairline"/><p>{t('Aircraft charter, tailored to your requirements.','حلول تأجير الطائرات وفق متطلباتك.')}</p></div></div>
 {slide.credit&&<small className="hero-credit">{slide.credit}</small>}
 {many&&<div className="hero-controls" aria-label={t('Slide controls','التحكم في الشرائح')}>
 <button type="button" onClick={()=>change(index-1)} aria-label={t('Previous slide','الشريحة السابقة')}>{ar?<ChevronRight size={20}/>:<ChevronLeft size={20}/>}</button>
 <div className="hero-dots">{slides.map((s,i)=><button type="button" key={i} className={index===i?'selected':''} aria-label={t('Go to slide ','انتقل إلى الشريحة ')+(i+1)} aria-current={index===i?'true':undefined} onClick={()=>change(i)}/>)}</div>
 <button type="button" onClick={()=>change(index+1)} aria-label={t('Next slide','الشريحة التالية')}>{ar?<ChevronLeft size={20}/>:<ChevronRight size={20}/>}</button>
 {autoplay&&!reduced&&<button type="button" onClick={()=>setPaused(p=>!p)} aria-label={paused?t('Play slideshow','تشغيل الشرائح'):t('Pause slideshow','إيقاف الشرائح')}>{paused?<Play size={18}/>:<Pause size={18}/>}</button>}
 <span className="hero-count" aria-live={paused?'polite':'off'}>{String(index+1).padStart(2,'0')} / {String(slides.length).padStart(2,'0')}</span></div>}
 </section>
}
