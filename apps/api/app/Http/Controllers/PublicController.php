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
  return response()->json(['settings'=>SiteSetting::whereIn('key',['brand','navigation','contact','appearance'])->pluck('value','key'),'launch'=>config('charter.public_launch')]);
 }
 public function content(Request $r,string $kind,?string $slug=null){
  $q=ContentEntry::where('kind',$kind)->where('status','published')->orderBy('sort_order')->orderBy('id');
  if($slug)return response()->json($q->where('slug',$slug)->firstOrFail());
  if($r->filled('q')){$term=mb_substr((string)$r->input('q'),0,100);$q->where(fn($query)=>$query->where('title->en','like','%'.$term.'%')->orWhere('title->ar','like','%'.$term.'%')->orWhere('summary->en','like','%'.$term.'%')->orWhere('summary->ar','like','%'.$term.'%'));}
  return response()->json($q->paginate(24));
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
