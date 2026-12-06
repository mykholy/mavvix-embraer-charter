import {defineConfig} from '@playwright/test';
const baseURL=process.env.TEST_BASE_URL||'http://localhost:3000';
const user=process.env.TEST_PREVIEW_USER,password=process.env.TEST_PREVIEW_PASSWORD;
export default defineConfig({testDir:'./tests',use:{baseURL,...(user&&password?{httpCredentials:{username:user,password,origin:new URL(baseURL).origin}}:{})},projects:[{name:'desktop',use:{viewport:{width:1440,height:900}}},{name:'mobile',use:{viewport:{width:390,height:844},isMobile:true,hasTouch:true}}]});
