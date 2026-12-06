import {mkdir,writeFile} from 'node:fs/promises';
import lighthouse from 'lighthouse';
import {launch} from 'chrome-launcher';
import {chromium} from '@playwright/test';

const root='http://127.0.0.1:3000';
const dir='performance-reports';
await mkdir(dir,{recursive:true});
const report=[];
const chrome=await launch({chromePath:chromium.executablePath(),chromeFlags:['--headless','--no-sandbox','--disable-dev-shm-usage']});
try{
 for(const locale of ['en','ar']){
  for(const path of ['', '/services', '/quote']){
   for(const device of ['mobile','desktop']){
    const url=root+'/'+locale+path;
    const response=await fetch(url);
    if(!response.ok)throw new Error('Unexpected HTTP '+response.status+' for '+url);
    const options={port:chrome.port,output:['json','html'],logLevel:'error',onlyCategories:['performance','accessibility','best-practices','seo']};
    const desktop=device==='desktop'?{extends:'lighthouse:default',settings:{formFactor:'desktop',screenEmulation:{mobile:false,width:1440,height:900,deviceScaleFactor:1,disabled:false},throttlingMethod:'simulate',throttling:{rttMs:40,throughputKbps:10240,cpuSlowdownMultiplier:1}}}:undefined;
    const result=await lighthouse(url,options,desktop);
    if(!result||result.lhr.runtimeError)throw new Error('Lighthouse failed for '+url+': '+JSON.stringify(result?.lhr.runtimeError));
    const file=locale+'-'+(path.slice(1)||'home')+'-'+device;
    const [json,html]=result.report;
    await writeFile(dir+'/'+file+'.json',json);
    await writeFile(dir+'/'+file+'.html',html);
    const {categories,audits}=result.lhr;
    const score=k=>categories[k]?.score==null?null:Math.round(categories[k].score*100);
    const metric=k=>audits[k]?.numericValue??null;
    report.push({locale,page:path||'/',device,performance:score('performance'),accessibility:score('accessibility'),bestPractices:score('best-practices'),seo:score('seo'),lcpMs:metric('largest-contentful-paint'),cls:metric('cumulative-layout-shift'),tbtMs:metric('total-blocking-time')});
    await writeFile(dir+'/summary.json',JSON.stringify(report,null,2));
   }
  }
 }
}finally{await chrome.kill();}
console.table(report);
if(process.env.GITHUB_STEP_SUMMARY){
 const {appendFile}=await import('node:fs/promises');
 const headings=['Locale','Page','Device','Performance','Accessibility','Best practices','SEO','LCP ms','CLS','TBT ms'];
 const lines=report.map(r=>[r.locale,r.page,r.device,r.performance,r.accessibility,r.bestPractices,r.seo,Math.round(r.lcpMs??0),r.cls?.toFixed(3),Math.round(r.tbtMs??0)].join(' | '));
 await appendFile(process.env.GITHUB_STEP_SUMMARY,'## Lighthouse lab results\n\n'+headings.join(' | ')+'\n'+headings.map(()=> '---').join(' | ')+'\n'+lines.join('\n')+'\n');
}
