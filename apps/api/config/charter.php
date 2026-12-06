<?php
return ['inquiry_email'=>env('CHARTER_INQUIRY_EMAIL'),'public_launch'=>env('CHARTER_PUBLIC_LAUNCH',false),'internal_api_token'=>env('CHARTER_INTERNAL_API_TOKEN'), 'inquiry_limit_minute'=> (int) env('CHARTER_INQUIRY_LIMIT_PER_MINUTE',120), 'inquiry_limit_hour'=> (int) env('CHARTER_INQUIRY_LIMIT_PER_HOUR',1200)];
