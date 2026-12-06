import { test, expect } from '@playwright/test';

test('English and Arabic homepage, navigation and inquiry form',async({page})=>{
  await page.goto('/en');
  await expect(page.getByRole('heading',{level:1})).toContainText('Worldwide aircraft charter');
  await expect(page.getByRole('heading',{name:'Charter solutions',exact:true})).toBeVisible();
  await page.goto('/ar');
  await expect(page.locator('html')).toHaveAttribute('dir','rtl');
  await page.goto('/en/quote');
  await expect(page.getByRole('heading',{level:1})).toContainText('Request a quote');
  await page.getByLabel('Requirements').fill('Automated test fixture');
  await page.getByRole('button',{name:'Continue'}).click();
  await expect(page.getByLabel('Full name')).toBeVisible();
});

test('submit complete charter inquiry and receive a reference',async({page},info)=>{
  await page.goto('/en/quote?type=private');
  await page.getByLabel('Requirements').fill('CI test fixture only — request for browser validation.');
  await page.getByRole('button',{name:'Continue'}).click();
  await page.getByLabel('Full name').fill('CI fixture');
  await page.getByLabel('Email').fill('ci-'+info.project.name+'@example.com');
  await page.getByLabel('International phone').fill('+10000000000');
  await page.getByRole('button',{name:'Continue'}).click();
  await page.getByRole('checkbox').check();
  await page.getByRole('button',{name:'Submit inquiry'}).click();
  await expect(page.getByRole('heading',{name:'Inquiry received'})).toBeVisible();
  await expect(page.locator('.formcard code')).toHaveText(/^[0-9a-f-]{36}$/);
  await expect(page.getByText('This is not a confirmed booking.')).toBeVisible();
});

test('public pages and responsive captures',async({page},info)=>{
  test.setTimeout(120000);
  for(const locale of ['en','ar']){
    for(const route of ['', '/services','/aircraft','/about','/contact','/quote','/industries','/insights','/tools','/services/private-jet','/aircraft/il-76','/insights/commercial-inquiry']){
      const response=await page.goto('/'+locale+route);
      expect(response?.status()).toBe(200);
      await expect(page.getByRole('heading',{level:1})).toBeVisible();
      const overflow=await page.evaluate(()=>{
        const width=document.documentElement.clientWidth;
        return {width,scroll:document.documentElement.scrollWidth,offenders:Array.from(document.querySelectorAll('body *')).map(el=>({el,rect:el.getBoundingClientRect()})).filter(({rect})=>rect.width>0&&(rect.right>width+2||rect.left< -2)).slice(0,12).map(({el,rect})=>({tag:el.tagName,cls:el.getAttribute('class'),left:Math.round(rect.left),right:Math.round(rect.right)}))};
      });
      expect(overflow.scroll,'Horizontal overflow at '+locale+route+' '+JSON.stringify(overflow)).toBeLessThanOrEqual(overflow.width+2);
      if(['','/aircraft','/quote','/contact','/services','/insights','/about','/tools','/services/private-jet','/aircraft/il-76','/insights/commercial-inquiry'].includes(route)){
        await page.screenshot({path:info.outputPath(locale+'-'+(route.slice(1).replaceAll('/','-')||'home')+'.png'),fullPage:true,animations:'disabled'});
      }
    }
  }
});

test('staff can sign in and open admin dashboard',async({page},info)=>{
  const email=process.env.TEST_ADMIN_EMAIL,password=process.env.TEST_ADMIN_PASSWORD;
  test.skip(!email||!password,'CI-only credentials not configured');
  const api=process.env.TEST_ADMIN_URL||'http://127.0.0.1:8000';
  await page.goto(api+'/admin');
  await page.waitForFunction(()=>{const w=window as unknown as {Livewire?:{all?:()=>unknown[]};Alpine?:unknown};return Boolean(w.Alpine&&w.Livewire?.all?.().length)});
  const emailField=page.locator('input[type=email]'),passwordField=page.locator('input[type=password]');
  await emailField.fill(email!);
  await passwordField.fill('');
  await passwordField.pressSequentially(password!,{delay:12});
  await passwordField.press('Tab');
  await expect(emailField).toHaveValue(email!);
  await expect(passwordField).toHaveValue(password!);
  await page.getByRole('button',{name:/sign in/i}).click();
  await expect(page).toHaveURL(/\/admin\/?$/,{timeout:20000});
  await expect(page.getByText('Dashboard',{exact:true}).first()).toBeVisible();
  await expect(page.getByText('Total inquiries',{exact:true})).toBeVisible({timeout:15000});
  await expect(page.getByText('Due follow-ups',{exact:true}).first()).toBeVisible();
  await page.screenshot({path:info.outputPath('admin.png'),fullPage:true,animations:'disabled'});
  const customers=await page.goto(api+'/admin/customers');
  expect(customers?.status()).toBe(200);
  await expect(page.getByRole('heading',{name:'Customers',exact:true})).toBeVisible();
  const libraryResponse=await page.goto(api+'/admin/media-assets');
  expect(libraryResponse?.status(),'Media library HTTP status').toBe(200);
  await expect(page).toHaveURL(/\/admin\/media-assets\/?$/);
  await expect(page.getByRole('heading',{name:'Media Library',exact:true})).toBeVisible();
  await page.screenshot({path:info.outputPath('media-library.png'),fullPage:true,animations:'disabled'});
  await page.getByRole('link',{name:'Add image',exact:true}).click();
  await expect(page).toHaveURL(/\/admin\/media-assets\/create\/?$/);
  await expect(page.getByRole('heading',{name:'Add image',exact:true})).toBeVisible();
  const uploadGroup=page.getByRole('group',{name:/^Public marketing image(?: \(required\))?$/i});
  await expect(uploadGroup).toBeVisible();
  await expect(uploadGroup.getByRole('button',{name:/Public marketing image/i})).toBeAttached();
  await expect(page.locator('input[type=file]').first()).toBeAttached();
  await expect(page.getByRole('textbox',{name:'Name',exact:true})).toBeVisible();
  await expect(page.getByRole('textbox',{name:'Source / license / provenance',exact:true})).toBeVisible();
  await expect(page.getByRole('button',{name:'Create',exact:true})).toBeVisible();
  await page.screenshot({path:info.outputPath('media-create.png'),fullPage:true,animations:'disabled'});
});

test('localized hero image and typography load',async({page})=>{
 for(const locale of ['en','ar']){
  await page.goto('/'+locale);
  const hero=page.locator('.hero-visual img');
  await expect(hero).toHaveAttribute('src','/brand/cargo-hero.avif');
  await expect.poll(()=>hero.evaluate((img:HTMLImageElement)=>img.complete?img.naturalWidth:0)).toBe(1200);
  await expect(page.locator('.hero-credit')).toBeVisible();
  const fonts=await page.evaluate(async()=>{await document.fonts.ready;return getComputedStyle(document.querySelector('h1')!).fontFamily;});
  expect(fonts).toContain(locale==='ar'?'IBM Plex Sans Arabic':'Manrope Variable');
 }
});

test('internal service content and contextual inquiry types',async({page})=>{
 await page.goto('/en/services/private-jet');
 await expect(page.getByRole('heading',{name:'Personalized travel inquiries'})).toBeVisible();
 await expect(page.locator('.formcard select')).toHaveValue('private');
 await page.goto('/ar/aircraft/il-76');
 await expect(page.getByRole('heading',{name:'مرجع دليل الطائرات'})).toBeVisible();
 await expect(page.locator('.formcard select')).toHaveValue('cargo');
});

test('editorial inventory and floating inquiry action',async({page})=>{
 await page.goto('/en/insights');
 await expect(page.getByRole('heading',{name:'Preparing a commercial charter inquiry'})).toBeVisible();
 await page.goto('/ar/faq');
 await expect(page.getByText('هل يمكن توضيح الاستفسار بعد إرساله؟',{exact:true})).toBeVisible();
 await page.goto('/en');
 await expect(page.locator('.regions span')).toHaveCount(6);
 await expect(page.locator('.floating-contact a')).toHaveAttribute('href','/en/quote');
});

test('managed hero slider navigation in both languages',async({page})=>{
 await page.goto('/en');
 await page.getByRole('button',{name:'Next slide',exact:true}).click();
 await expect(page.getByRole('heading',{level:1})).toContainText('Private aviation');
 await expect(page.getByRole('link',{name:'Discuss your journey'})).toHaveAttribute('href','/en/quote?type=private');
 await page.getByRole('button',{name:'Previous slide',exact:true}).click();
 await expect(page.getByRole('heading',{level:1})).toContainText('Worldwide aircraft charter');
 await page.goto('/ar');
 await page.getByRole('button',{name:'الشريحة التالية',exact:true}).click();
 await expect(page.getByRole('heading',{level:1})).toContainText('طيران خاص وفق احتياجات رحلتك');
 await expect(page.locator('.hero-count')).toContainText('02 / 02');
});

test('homepage editorial previews are concise and link to full directories',async({page})=>{
 for(const locale of ['en','ar']){
  await page.goto('/'+locale);
  await expect(page.locator('.block-articles .entry')).toHaveCount(3);
  await expect(page.locator('.block-industries .entry')).toHaveCount(4);
  await expect(page.locator('.block-faq details')).toHaveCount(6);
  await expect(page.locator('.block-articles .directory-link')).toHaveAttribute('href','/'+locale+'/insights');
  await expect(page.locator('.block-faq .directory-link')).toHaveAttribute('href','/'+locale+'/faq');
  await page.locator('.block-articles .directory-link').click();
  await expect(page.locator('.cards-insights .entry')).toHaveCount(12);
 }
});

test('private aviation imagery and managed navigation',async({page})=>{
 for(const locale of ['en','ar']){
  await page.goto('/'+locale);
  await page.getByRole('button',{name:locale==='ar'?'الشريحة التالية':'Next slide',exact:true}).click();
  const photo=page.locator('.hero-visual img');
  await expect(photo).toHaveAttribute('src','/brand/private-jet.avif');
  await expect.poll(()=>photo.evaluate((img:HTMLImageElement)=>img.complete?img.naturalWidth:0)).toBe(1000);
  await expect(page.locator('.hero-credit')).toBeVisible();
  await expect(page.locator('footer a[href="/'+locale+'/faq"]')).toBeVisible();
  await page.goto('/'+locale+'/services/private-jet');
  const detail=page.locator('.imagebanner img');
  await expect(detail).toHaveAttribute('src','/brand/private-jet.avif');
  await expect.poll(()=>detail.evaluate((img:HTMLImageElement)=>img.complete?img.naturalWidth:0)).toBe(1000);
  await expect(page.locator('.imagebanner .photo-disclosure')).toBeVisible();
 }
});

test('default seeded article and industry images decode through the media proxy',async({page})=>{
 for(const locale of ['en','ar']){
  await page.goto('/'+locale+'/insights');
  const cards=page.locator('.cards-insights .entry');
  await expect(cards).toHaveCount(12);
  await expect(cards.locator('img')).toHaveCount(12);
  const image=cards.locator('img[src="/media/content/library/mavvix-concept-cargo-loading.webp"]');
  await image.scrollIntoViewIfNeeded();
  await expect.poll(()=>image.evaluate((img:HTMLImageElement)=>img.complete?img.naturalWidth:0)).toBe(414);
  await page.goto('/'+locale+'/industries');
  await expect(page.locator('.entry-industry img')).toHaveCount(8);
 }
});

test('planning tools calculate volume and prefill the inquiry without submitting',async({page})=>{
 await page.goto('/en/tools');
 await expect(page.getByRole('heading',{name:'Charter planning tools'})).toBeVisible();
 await page.getByLabel('Length (cm)').fill('100');
 await page.getByLabel('Width (cm)').fill('100');
 await page.getByLabel('Height (cm)').fill('100');
 await page.getByLabel('Pieces',{exact:true}).fill('2');
 await page.getByLabel('Weight per piece (kg)').fill('25');
 await expect(page.locator('.tool-results')).toContainText('2 m³');
 await expect(page.locator('.tool-results')).toContainText('50 kg');
 await page.getByRole('link',{name:'Use in inquiry'}).click();
 await expect(page.getByLabel('Requirements')).toHaveValue(/2 m³/);
 await page.goto('/ar/tools');
 await expect(page.getByRole('heading',{name:'أدوات تخطيط التأجير'})).toBeVisible();
 await page.getByLabel('وصف الشحنة والكميات').check();
 await expect(page.getByRole('progressbar')).toHaveAttribute('aria-valuenow','1');
});
test('route planner and detailed pages remain functional',async({page})=>{
 await page.goto('/en/tools');
 await page.getByRole('button',{name:'Private',exact:true}).click();
 await page.getByLabel('Departure city / airport').fill('Cairo');
 await page.getByLabel('Destination city / airport').fill('Paris');
 await page.getByLabel('Passengers',{exact:true}).fill('3');
 await page.getByRole('link',{name:'Prepare my inquiry'}).click();
 await expect(page.getByLabel('Departure city / airport')).toHaveValue('Cairo');
 await expect(page.getByLabel('Destination city / airport')).toHaveValue('Paris');
 await expect(page.getByLabel('Requirements')).toHaveValue('Passengers: 3');
 await page.goto('/en/services/private-jet');
 await expect(page.locator('.detailhero h1')).toBeVisible();
 await expect(page.getByRole('heading',{name:'What to prepare for your inquiry'})).toBeVisible();
 await expect(page.getByRole('heading',{name:'Continue exploring'})).toBeVisible();
});

test('rate limited inquiry displays retry guidance without losing entered values',async({page})=>{
 await page.goto('/en/quote');
 await page.route('**/api/inquiries',route=>route.fulfill({status:429,contentType:'application/json',headers:{'Retry-After':'120'},body:JSON.stringify({message:'Too Many Attempts.'})}));
 await page.getByLabel('Requirements').fill('Commercial inquiry test');
 await page.getByRole('button',{name:'Continue'}).click();
 await page.getByLabel('Full name').fill('CI fixture');
 await page.getByLabel('Email').fill('ci-rate-limit@example.com');
 await page.getByLabel('International phone').fill('+10000000000');
 await page.getByRole('button',{name:'Continue'}).click();
 await page.getByRole('checkbox').check();
 await page.getByRole('button',{name:'Submit inquiry'}).click();
 await expect(page.locator('.formcard').getByRole('alert')).toContainText('2 minute(s)');
 await page.getByRole('button',{name:'Back'}).click();
 await expect(page.getByLabel('Full name')).toHaveValue('CI fixture');
});

test('about and contact use seeded conceptual images in both locales',async({page})=>{
 for(const locale of ['en','ar'])for(const [route,file] of [['about','aviation-hangar'],['contact','business-meeting']]){
  await page.goto('/'+locale+'/'+route);
  const img=page.locator('.detail-visual img');
  await expect(img).toHaveAttribute('src','/media/content/library/mavvix-concept-'+file+'.webp');
  await expect.poll(()=>img.evaluate((el:HTMLImageElement)=>el.complete?el.naturalWidth:0)).toBe(414);
  await expect(page.locator('.detail-visual .photo-disclosure')).toBeVisible();
 }
});
