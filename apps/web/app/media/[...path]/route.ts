import { apiUrl } from '../../../lib/api';
export async function GET(_:Request,{params}:{params:Promise<{path:string[]}>}){
 const {path}=await params;
 if(path[0]!=='content'||path.some(x=>!/^[-a-zA-Z0-9_.]+$/.test(x)||x==='..'||x==='.'))return new Response(null,{status:404});
 const r=await fetch(apiUrl()+'/storage/'+path.map(encodeURIComponent).join('/'),{cache:'no-store'});
 const type=r.headers.get('content-type')||'';
 if(!r.ok||!['image/jpeg','image/png','image/webp','image/avif'].includes(type.split(';')[0]))return new Response(null,{status:404});
 return new Response(r.body,{headers:{'Content-Type':type,'X-Content-Type-Options':'nosniff','Cache-Control':'public, max-age=60'}});
}
