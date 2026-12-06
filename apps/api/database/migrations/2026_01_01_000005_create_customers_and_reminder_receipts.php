<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration{
 public function up():void{
  Schema::create('customers',function(Blueprint $t){$t->id();$t->string('email',254);$t->string('email_key',64)->unique();$t->string('name',160);$t->string('phone',40);$t->string('company',160)->nullable();$t->string('country',120)->nullable();$t->string('locale',2)->default('en');$t->text('notes')->nullable();$t->timestamps();});
  Schema::table('inquiries',fn(Blueprint $t)=>$t->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete());
  Schema::create('followup_receipts',function(Blueprint $t){$t->id();$t->string('receipt_key',64)->unique();$t->foreignId('inquiry_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->timestamps();});
  DB::table('inquiries')->orderBy('id')->chunkById(200,function($rows){foreach($rows as $row){
   $key=hash('sha256',mb_strtolower(trim($row->email)));
   DB::table('customers')->insertOrIgnore(['email_key'=>$key,'email'=>$row->email,'name'=>$row->name,'phone'=>$row->phone,'company'=>$row->company,'country'=>$row->country,'locale'=>$row->locale,'created_at'=>now(),'updated_at'=>now()]);
   DB::table('inquiries')->where('id',$row->id)->update(['customer_id'=>DB::table('customers')->where('email_key',$key)->value('id')]);
  }});
 }
 public function down():void{
  Schema::dropIfExists('followup_receipts');
  Schema::table('inquiries',fn(Blueprint $t)=>$t->dropConstrainedForeignId('customer_id'));
  Schema::dropIfExists('customers');
 }
};