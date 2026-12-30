(() => {
 const find = s => document.querySelector(s);
 const viewer=find('#photo-viewer');
 if(viewer){
   const full=viewer.querySelector('img');
   const removeBroken=img=>img.closest('.item-photo')?.remove();
   document.addEventListener('error',e=>{
     if(e.target.matches?.('article img.photo'))removeBroken(e.target);
   },true);
   document.querySelectorAll('article img.photo').forEach(img=>{
     if(img.complete && !img.naturalWidth)removeBroken(img);
   });
   document.addEventListener('click',e=>{
     const img=e.target.closest('.item-photo')?.querySelector('img');
     if(!img)return;
     full.src=img.currentSrc || img.src;
     full.alt=img.alt;
     find('#photo-title').textContent=img.alt;
     viewer.showModal();
   });
   viewer.querySelector('button').onclick=()=>viewer.close();
   viewer.onclick=e=>{if(e.target===viewer)viewer.close();};
   viewer.onclose=()=>full.removeAttribute('src');
   full.onerror=()=>viewer.close();
 }
 const rows = () => [...document.querySelectorAll('article[data-id]')];

 const money = cents => '$' + (cents / 100).toFixed(2);
 const key = () => 'abouabed.cart.' + find('#catalog').dataset.branch;
 const quantity = row => Math.max(0, Math.min(99, Math.trunc(+row.querySelector('input')?.value || 0)));
 const selection = () => rows().filter(quantity).map(row => ({
    id: row.dataset.id, price: row.dataset.price, qty: quantity(row)
 }));
 function redraw(){
   const items = selection();
   try { sessionStorage.setItem(key(),JSON.stringify(items)); } catch {}
   find('#basket').hidden = !items.length;
   find('#total').textContent = money(items.reduce((s,i)=>s+i.price*i.qty,0));
   const lines = find('#lines');
   lines.replaceChildren();
   for (const row of rows().filter(quantity)) {
     const line = document.createElement('div');
     line.textContent = quantity(row)+' × '+row.querySelector('strong').textContent+' · '+money(quantity(row)*row.dataset.price);
     lines.append(line);
   }
 }
 function restore(items) {
   for (const item of items) {
     const row = rows().find(r => r.dataset.id === item.id);
     const input = row?.querySelector('input');
     if (!input || row.dataset.price !== item.price) find('#changed').hidden = false;
     if (input) input.value = item.qty;
   }
   redraw();
   const action=find('[data-review]');action.textContent=find('#changed').hidden?action.dataset.order:action.dataset.review;
 }
 function bindCart(){
 const cart=find('#cart');
 if(!find('#basket'))return;
 try { restore(JSON.parse(sessionStorage.getItem(key()) || '[]')); } catch { redraw(); }

 cart.addEventListener('click',e=>{
   const step = e.target.dataset.step;
   if(step){
     const row=e.target.closest('article');
     row.querySelector('input').value=Math.max(0,Math.min(99,quantity(row)+Number(step)));
     redraw();
   }
 });
 cart.addEventListener('input',redraw);
 find('#clear').onclick=()=>{cart.reset();redraw();};
 cart.onsubmit=e=>{
   const items=selection();
   if(!items.length || !find('#changed').hidden){
     e.preventDefault();
     find('#changed').hidden=true;
     const action=find("[data-review]");action.textContent=action.dataset.order;
     find('details').open=true;
     return;
   }
   cart.querySelectorAll('[data-line]').forEach(el=>el.remove());
   items.forEach((item,index)=>Object.entries(item).forEach(([k,v])=>{
     const el=document.createElement('input');
     el.type='hidden';el.name='items['+index+']['+k+']';el.value=v;el.dataset.line='1';cart.append(el);
   }));
 };
 }
 bindCart();
 const sheet=find('#heritage');
 if(sheet){
 document.addEventListener('click',e=>{
   if(e.target.closest('[aria-controls="heritage"]') && sheet?.showModal){
     e.preventDefault();
     sheet.showModal();
     sheet.querySelector('.story').scrollTop=0;
   }
 });
 sheet.querySelector('button').onclick=()=>sheet.close();
 sheet.onclick=e=>{if(e.target===sheet && e.clientY<sheet.getBoundingClientRect().top)sheet.close();};
 const grip=sheet.querySelector('.grip');
 let start=null, drag=0;
 grip.onpointerdown=e=>{
   if(e.target.closest('button'))return;
   grip.setPointerCapture(e.pointerId);
   start=e.clientY;
   sheet.style.transition='none';
 };
 grip.onpointermove=e=>{
   if(start===null)return;
   drag=Math.max(0,e.clientY-start);
   sheet.style.transform='translateY('+drag+'px)';
 };
 grip.onpointerup=grip.onpointercancel=e=>{
   if(start===null)return;
   sheet.style.transition='';
   sheet.style.transform='';
   if(e.type==='pointerup' && drag>95)sheet.close();
   start=null; drag=0;
 };
 }
 function indicate(){
   const links=[...document.querySelectorAll('.chips a:not([hidden])')];
   if(!links.length)return;
   const end=scrollY>0 && scrollY+innerHeight>=document.documentElement.scrollHeight-16;
   const active=end?links.at(-1):links.filter(a=>find(a.hash).getBoundingClientRect().top<=115).pop() || links[0];
   if(active.hasAttribute('aria-current'))return;
   links.forEach(a=>a.removeAttribute('aria-current'));
   active.setAttribute('aria-current','location');
   const rail=active.parentElement;
   const delta=active.getBoundingClientRect().left-rail.getBoundingClientRect().left+(active.offsetWidth-rail.clientWidth)/2;
   rail.scrollBy({left:delta,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});
 }
 indicate();
 document.addEventListener('scroll',indicate,{passive:true});
 const state=document.body.dataset;
 let busy=false, timer, failures=0;
 async function refresh(){
   if(busy || document.hidden)return;
   clearTimeout(timer);
   busy=true;
   const controller=new AbortController();
   const timeout=setTimeout(()=>controller.abort(),10000);
   const options={cache:'no-store',signal:controller.signal};
   try{
     const check=await fetch(state.versionUrl,options);
     const stamp=check.ok?(await check.text()).trim():'';
     if(!/^(initial|[a-f0-9]{24})$/.test(stamp))throw Error('Invalid menu version');
     if(stamp===state.version){failures=0;return;}
     const url=new URL(location.href);
     const catalog=find('#catalog');
     url.searchParams.set('lang',document.documentElement.lang);
     if(catalog)url.searchParams.set('branch',catalog.dataset.branch);
     const res=await fetch(url,{...options,headers:{'X-Menu-Revision':state.pageRevision}});
     if(!res.ok)throw Error('Menu unavailable');
     if(res.status===204){
       state.version=res.headers.get('X-Menu-Version') || stamp;
       failures=0;
       return;
     }
     const doc=new DOMParser().parseFromString(await res.text(),'text/html');
     if(!doc.body.dataset.version || !!catalog!==!!doc.querySelector('#catalog'))return;
     if(document.activeElement?.matches('select'))return;
     const replace=selector=>{
       const old=find(selector), fresh=doc.querySelector(selector);
       if(old && fresh && old.outerHTML!==fresh.outerHTML)old.replaceWith(fresh);
     };
     if(catalog){
       const anchor=scrollY>100 && rows().find(row=>row.getBoundingClientRect().bottom>75);
       const top=anchor && anchor.getBoundingClientRect().top;
       const next=doc.querySelector('#catalog');
       const same=next.dataset.branch===catalog.dataset.branch;
       const focus=document.activeElement?.closest('article[data-id]');
       const expanded=find('#basket details')?.open;
       const review=!find('#changed').hidden;
       if(next.dataset.ordering!==catalog.dataset.ordering){
         find('#cart').replaceWith(doc.querySelector('#cart'));
         bindCart();
       }else{
         const items=selection();
         catalog.replaceWith(next);
         if(find('#basket'))restore(same?items:[]);
       }
       if(find('#basket') && (!same || review)){
         find('#changed').hidden=false;
         const action=find('[data-review]');
         action.textContent=action.dataset.review;
       }
       if(expanded && find('#basket details'))find('#basket details').open=true;
       if(focus && same)find('article[data-id="'+focus.dataset.id+'"] input')?.focus({preventScroll:true});
       replace('#selection');
       const row=anchor && find('article[data-id="'+anchor.dataset.id+'"]');
       if(row)window.scrollBy({top:row.getBoundingClientRect().top-top,behavior:'instant'});
       indicate();
     }
     const storyTop=find('.story')?.scrollTop;
     replace('.story');
     if(storyTop)find('.story').scrollTop=storyTop;
     replace('header');
     replace('footer');
     state.version=doc.body.dataset.version;
     state.pageRevision=doc.body.dataset.pageRevision;
     failures=0;
   }catch{
     failures=Math.min(4,failures+1);
   }finally{
     clearTimeout(timeout);
     busy=false;
     if(!document.hidden)timer=setTimeout(refresh,1800*2**failures+Math.random()*400);
   }
 }
 document.addEventListener('visibilitychange',refresh);
 window.addEventListener('online',refresh);
 window.addEventListener('pageshow',refresh);
})();
