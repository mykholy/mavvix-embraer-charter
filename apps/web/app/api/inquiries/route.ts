import { apiUrl,internalHeaders } from '../../../lib/api';
export async function POST(req:Request){
 const origin=req.headers.get('origin');
 if(origin&&origin!==new URL(req.url).origin&&origin!==process.env.PUBLIC_SITE_URL)return Response.json({message:'Invalid origin'},{status:403});
 if(!req.headers.get('content-type')?.toLowerCase().startsWith('application/json'))return Response.json({message:'Unsupported content type'},{status:415});
 const length=Number(req.headers.get('content-length')||0);if(length>16000)return Response.json({message:'Request too large'},{status:413});
 const body=await req.text();
 if(body.length>16000)return Response.json({message:'Request too large'},{status:413});
 try{
 const r=await fetch(apiUrl()+'/api/v1/inquiries',{method:'POST',headers:{...internalHeaders(),'Content-Type':'application/json',Accept:'application/json'},body,cache:'no-store',signal:AbortSignal.timeout(15000)});
 const headers=new Headers({'Content-Type':'application/json','Cache-Control':'no-store'});
 const retry=r.headers.get('retry-after');if(retry)headers.set('Retry-After',retry);
 return new Response(await r.text(),{status:r.status,headers});
 }catch{return Response.json({message:'Service unavailable'},{status:503});}
}
