<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
Artisan::command('charter:admin {email}',function(){
 $email=$this->argument('email'); if(!filter_var($email,FILTER_VALIDATE_EMAIL)||User::where('email',$email)->exists()){$this->error('Invalid or existing email');return 1;}
 $password=$this->secret('Password (minimum 16 characters)'); if(strlen((string)$password)<16){$this->error('Password too short');return 1;}
 User::create(['name'=>'Administrator','email'=>$email,'password'=>$password,'role'=>'super_admin']);$this->info('Administrator created.');return 0;
});

Artisan::command('charter:followups',function(){
 $count=app(\App\Services\FollowupReminderService::class)->sendDue();
 $this->info('Follow-up reminders created: '.$count);
})->purpose('Notify assigned staff of due charter inquiries');
\Illuminate\Support\Facades\Schedule::command('charter:followups')->everyFifteenMinutes()->withoutOverlapping();
