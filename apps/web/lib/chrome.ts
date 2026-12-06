import type {Locale,MenuLink} from './api';
const labels:Record<string,[string,string]>={home:['Home','الرئيسية'],services:['Services','الخدمات'],aircraft:['Aircraft','الطائرات'],about:['About','عن الشركة'],industries:['Industries','القطاعات'],insights:['Insights','رؤى الطيران'],coverage:['Global inquiries','الأسواق الدولية'],'how-charter-works':['How it works','آلية العمل'],contact:['Contact','التواصل'],faq:['FAQ','الأسئلة الشائعة'],privacy:['Privacy','الخصوصية'],tools:['Planning tools','أدوات التخطيط'],quote:['Request a quote','طلب عرض سعر']};
export const headerRoutes=['home','services','aircraft','about','insights','contact'];
export const footerRoutes=['services','aircraft','about','industries','insights','coverage','how-charter-works','tools','contact','faq','privacy'];
export function menuLinks(config:MenuLink[]|undefined,defaults:string[],locale:Locale,legacy:Record<string,string>={}){
 const rows=Array.isArray(config)?config:defaults.map(route=>({route,enabled:true} as MenuLink));
 const seen=new Set<string>();
 return rows.filter(row=>row&&row.enabled!==false&&Object.hasOwn(labels,row.route)&&!seen.has(row.route)&&seen.add(row.route)).map(row=>({route:row.route,href:'/'+locale+(row.route==='home'?'':'/'+row.route),label:(locale==='ar'?row.label_ar:row.label_en)||legacy[row.route+(locale==='ar'?'_ar':'')]||labels[row.route][locale==='ar'?1:0]}));
}
export function socialUrl(raw:string|undefined,hosts:string[]){if(!raw)return undefined;try{const u=new URL(raw);return u.protocol==='https:'&&!u.username&&!u.password&&hosts.some(h=>u.hostname===h||u.hostname.endsWith('.'+h))?u.href:undefined}catch{return undefined}}
