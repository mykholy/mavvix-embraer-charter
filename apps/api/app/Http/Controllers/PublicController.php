<?php
namespace App\Http\Controllers;
use App\Models\ContentEntry;
use App\Models\SiteSetting;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
class PublicController {
 public function site(){
  return response()->json(['settings'=>SiteSetting::whereIn('key',['brand','navigation','contact','appearance'])->pluck('value','key'),'hero'=>SiteSetting::where('key','hero')->first()?->value,'chrome'=>SiteSetting::where('key','chrome')->first()?->value,'launch'=>config('charter.public_launch')]);
 }
 public function content(Request $r,string $kind,?string $slug=null){
  $sort=DB::connection()->getDriverName()==='sqlite'?"CAST(json_extract(published_payload, '$.sort_order') AS INTEGER) ASC":"CAST(JSON_UNQUOTE(JSON_EXTRACT(published_payload, '$.sort_order')) AS SIGNED) ASC";
  $q=ContentEntry::where('published_payload->kind',$kind)->whereNotNull('published_at')->orderByRaw($sort)->orderBy('id');
  if($slug)return response()->json($q->where('published_payload->slug',$slug)->firstOrFail()->publicPayload());
  $r->validate(['q'=>'nullable|string|max:100','page'=>'nullable|integer|min:1|max:1000']);
  if($r->filled('q')){$term=$r->string('q')->toString();$q->where(fn($query)=>$query->where('published_payload->title->en','like','%'.$term.'%')->orWhere('published_payload->title->ar','like','%'.$term.'%')->orWhere('published_payload->summary->en','like','%'.$term.'%')->orWhere('published_payload->summary->ar','like','%'.$term.'%'));}
  return response()->json($q->paginate(24)->through(fn(ContentEntry $entry)=>$entry->publicPayload()));
 }
 public function inquiry(Request $r){
  $d=$r->validate(['idempotency_key'=>'required|uuid','type'=>['required',Rule::in(['cargo','private','business','general'])],'name'=>'required|string|max:160','email'=>'required|email:rfc|max:254','phone'=>'required|string|max:40','company'=>'nullable|string|max:160','country'=>'nullable|string|max:120','origin'=>'nullable|string|max:160','destination'=>'nullable|string|max:160','departure_date'=>'nullable|date|after_or_equal:today','requirements'=>'required|string|max:4000','locale'=>'required|in:en,ar','consent'=>'accepted','website'=>'nullable|max:0']);
  unset($d['consent'],$d['website']);
  $inquiry=DB::transaction(function()use($d){return Inquiry::firstOrCreate(['idempotency_key'=>$d['idempotency_key']],array_merge($d,['reference'=>(string)Str::uuid(),'consented_at'=>now()]));});
  // A repeated idempotency key must never disclose another person's inquiry.
  abort_unless(hash_equals(strtolower($inquiry->email),strtolower($d['email'])),409);
  if($inquiry->wasRecentlyCreated){
   try {
    if(config('charter.inquiry_email'))Mail::raw('New charter inquiry: '.$inquiry->reference,fn($m)=>$m->to(config('charter.inquiry_email'))->subject('New charter inquiry'));
    if(config('mail.default')!=='log' && config('mail.from.address'))Mail::raw($d['locale']==='ar'?'تم استلام طلبك. رقم المرجع: '.$inquiry->reference:'Your inquiry was received. Reference: '.$inquiry->reference,fn($m)=>$m->to($inquiry->email)->subject('Charter inquiry received'));
   }catch(\Throwable $e){report($e);}
  }
  return response()->json(['reference'=>$inquiry->reference,'status'=>'received'], $inquiry->wasRecentlyCreated?201:200);
 }
}
