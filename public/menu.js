(() => {
 const find = s => document.querySelector(s);
 document.addEventListener('error',e=>{
   if(e.target.matches?.('article img.photo')){
     e.target.className='placeholder';
     e.target.src=find('.home img').src;
   }
 },true);
 const rows = () => [...document.querySelectorAll('article[data-id]')];
 const cart = find('#cart');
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
 if(find("#basket")){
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
 const sheet=find('#heritage');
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
 let busy=false;
 async function refresh(){
   if(busy || sheet.open || document.hidden || document.activeElement.closest('article input,select'))return;
   busy=true;
   try{
     const url=new URL(location.href);
     url.searchParams.set('lang',document.documentElement.lang);
     url.searchParams.set('branch',find('#catalog').dataset.branch);
     const res=await fetch(url,{cache:'no-store',headers:{'X-Menu-Revision':find('#catalog').dataset.revision}});
     if(!res.ok || res.status===204)return;
     const doc=new DOMParser().parseFromString(await res.text(),'text/html');
     const next=doc.querySelector('#catalog'),current=find('#catalog');
     if(!next || sheet.open || document.activeElement.closest('article input,select'))return;
     if(next.outerHTML!==current.outerHTML){
       if(next.dataset.ordering!==current.dataset.ordering){location.reload();return;}
       const items=selection(), same=next.dataset.branch===current.dataset.branch;
       current.replaceWith(next);
       if(find('#basket') && !same)find('#changed').hidden=false;
       if(find('#basket')) restore(same?items:[]);
       indicate();
     }
     sheet.querySelector('.story').replaceWith(doc.querySelector('.story'));
     for(const selector of ['#selection','header','footer']){
       const fresh=doc.querySelector(selector);
       if(fresh && fresh.outerHTML!==find(selector).outerHTML)find(selector).replaceWith(fresh);
     }
   }catch{}finally{busy=false;}
 }
 setInterval(refresh,30000+Math.random()*10000);
 document.addEventListener('visibilitychange',refresh);
})();
