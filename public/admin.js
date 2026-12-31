// Iconify is optional. Keep the local link glyph when offline.
document.addEventListener('load',event=>{
    if(event.target.matches?.('.social-icon img'))event.target.parentElement.classList.add('ready');
},true);
document.querySelectorAll('.social-icon img').forEach(img=>{
    if(img.complete && img.naturalWidth)img.parentElement.classList.add('ready');
});
(() => {
    const get = selector => document.querySelector(selector);
    const menu = get('.menu-toggle-btn');
    function drawer(open) {
        if (!menu) return;
        document.body.classList.toggle('drawer',open);
        get('.sidebar').classList.toggle('is-open',open);
        get('.sidebar-backdrop').classList.toggle('is-open',open);
        menu.setAttribute('aria-expanded',String(open));
        get('.main-area').inert = open;
        (open ? get('.brand-link') : menu).focus();
    }
    menu?.addEventListener('click', () => drawer(true));
    get('.drawer-close')?.addEventListener('click', () => drawer(false));
    get('.sidebar-backdrop')?.addEventListener('click', () => drawer(false));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && document.body.classList.contains('drawer')) drawer(false);
    });
    matchMedia('(min-width:1025px)').addEventListener('change', () => drawer(false));
    get('[data-preview]')?.addEventListener('click',e=>{
        e.preventDefault();
        drawer(false);
        const frame=get('#preview iframe');
        frame.src=frame.dataset.url;
        get('#preview').showModal();
    });
    get('#preview')?.addEventListener('close',()=>get('#preview iframe').removeAttribute('src'));
    document.querySelectorAll('.password-toggle').forEach(btn=>btn.onclick=()=>{
        const input=btn.previousElementSibling;
        input.type=input.type==='text'?'password':'text';
        btn.textContent=input.type==='text'?'Hide':'Show';
    });
    let dirty=false;
    const editor=get('[data-editor]');
    const sections=editor?.querySelector('.editor-sections');
    if(sections){
        const buttons=[...sections.querySelectorAll('button')];
        const body=editor.querySelector('.panel-body');
        function showSection(id){
            for(const button of buttons){
                const panel=document.getElementById(button.getAttribute('aria-controls'));
                button.setAttribute('aria-pressed',String(panel.id===id));
                panel.hidden=panel.id!==id;
            }
            body.scrollTo({top:0,behavior:'instant'});
        }
        sections.hidden=false;
        buttons.forEach(button=>button.onclick=()=>showSection(button.getAttribute('aria-controls')));
        showSection(sections.dataset.initial);
        editor.addEventListener('invalid',event=>{
            if(event.target!==editor.querySelector(':invalid'))return;
            const group=event.target.closest('#editor-details,#editor-display');
            if(group?.hidden)showSection(group.id);
        },true);
    }
    editor?.addEventListener('input',()=>dirty=true);
    editor?.addEventListener('submit',()=>dirty=false);
    window.addEventListener('beforeunload',e=>{
        if(dirty){e.preventDefault();e.returnValue=true;}
    });
    const modal=get('#confirm');
    document.addEventListener('submit',e=>{
        const form=e.target;
        if(!form.matches('[data-delete]'))return;
        e.preventDefault();
        modal.querySelector('p').textContent='Delete “'+form.dataset.delete+'”? This cannot be undone.';
        modal.returnValue='';
        modal.onclose=()=>{if(modal.returnValue==='delete') form.submit();};
        modal.showModal();
    });
    function labels() {
        document.querySelectorAll('table.responsive').forEach(table=>{
            const headings=[...table.querySelectorAll('th')];
            table.querySelectorAll('tbody tr').forEach(row=>[...row.cells].forEach((cell,i)=>{
                if(headings[i]?.textContent==='Sort') cell.dataset.label='Sort';
            }));
        });
    }
    labels();
    document.querySelectorAll('textarea').forEach(el=>{
        const update=()=>el.nextElementSibling.textContent=el.value.length+' / '+el.maxLength;
        el.oninput=update;update();
    });
    document.querySelectorAll('.upload-box').forEach(box=>{
        const file=box.querySelector('input[type=file]'), flag=box.querySelector('[type=hidden]');
        const image=box.querySelector('img'), saved=image.getAttribute('src');
        const remove=box.querySelector('button'), error=box.querySelector('.field-error');
        const meta=box.querySelector('[data-meta]'), label=box.querySelector('label span');
        let url;
        function show(){
            if(url) URL.revokeObjectURL(url);
            const draft=file.files[0], active=flag.value==='0' && saved!==image.dataset.default;
            const invalid=msg=>{error.textContent=msg;file.setCustomValidity(msg);};
            invalid('');
            url=draft ? URL.createObjectURL(draft) : null;
            image.onload=image.onerror=null;
            if(draft){
                const limit=Number(box.dataset.size);
                image.onload=()=>{
                    const vector=file.accept.includes('.svg') && /\.svg$/i.test(draft.name);
                    if(!vector && (image.naturalWidth>limit || image.naturalHeight>limit))invalid('Maximum dimensions '+limit+' × '+limit+'.');
                };
                image.onerror=()=>invalid('Choose a valid image.');
                if(draft.size>Number(box.dataset.max)*1024)invalid('File exceeds '+box.dataset.max+' KB.');
            }
            image.src=url || (active?saved:image.dataset.default);
            meta.textContent=draft?draft.name:active?'Saved image':flag.value==='1'?'Removal pending':'No image uploaded';
            label.textContent=active||draft?'Replace':'Upload';
            remove.hidden=!draft && saved===image.dataset.default;
            remove.textContent=draft?'Discard':active?'Remove':'Undo';

        }
        file.onchange=show;
        remove.onclick=()=>{
            if(file.files.length)file.value='';
            else flag.value=flag.value==='1'?'0':'1';
            dirty=true;show();
        };
    });

    const selected=get('tr.is-selected');
    if(selected && matchMedia('(min-width:901px)').matches){
        selected.scrollIntoView({block:'nearest',behavior:'instant'});
    }
    get('#banners')?.addEventListener('submit',e=>{
        if(e.submitter?.value==='remove' && !confirm('Remove this banner?'))e.preventDefault();
    });
    const filters=get('#filters');
    if(filters){
        const panel=filters.parentElement;
        const status=filters.querySelector('[role=status]');
        let timer, controller;
        function update(page, delay=0){
            clearTimeout(timer);
            controller?.abort();
            const signal=(controller=new AbortController()).signal;
            const url=new URL(location.href);
            url.search='';
            for(const [key,value] of new FormData(filters))if(value)url.searchParams.set(key,value);
            if(page)url.searchParams.set('page',page);
            timer=setTimeout(async()=>{
                try{
                    status.textContent='Filtering…';
                    const response=await fetch(url,{signal,cache:'no-store'});
                    if(!response.ok)throw Error();
                    const doc=new DOMParser().parseFromString(await response.text(),'text/html');
                    if(signal.aborted)return;
                    const fresh=doc.querySelector('#filters');
                    if(!fresh)throw Error();
                    filters.querySelector('a')?.remove();
                    if(fresh.querySelector('a'))filters.prepend(fresh.querySelector('a'));
                    while(filters.nextSibling)filters.nextSibling.remove();
                    while(fresh.nextSibling)panel.append(fresh.nextSibling);
                    const next=doc.querySelector('.catalog-editor');
                    if(editor && next){
                        editor.action=next.action;
                        editor.elements.return_page.value=next.elements.return_page.value;
                        editor.querySelector('[data-cancel]').href=next.querySelector('[data-cancel]').href;
                        if(!dirty)editor.elements.category_id.value=next.elements.category_id.value;
                    }
                    if(get('.mobile-add'))get('.mobile-add').href=doc.querySelector('.mobile-add').href;
                    history.replaceState(null,'',response.url);
                    labels();
                    status.textContent='';
                }catch(error){
                    if(!signal.aborted)status.textContent='Could not update. Reload to retry.';
                }
            },delay);
        }
        filters.oninput=e=>{if(!e.isComposing)update(null,e.target.type==='search'?200:0);};
        filters.onsubmit=e=>{e.preventDefault();update();};
        filters.onreset=e=>{
            e.preventDefault();
            filters.querySelectorAll('select,input').forEach(el=>el.value='');
            update();
        };
        panel.addEventListener('click',e=>{
            const link=e.target.closest('.pager a');
            if(!link || e.ctrlKey || e.metaKey)return;
            e.preventDefault();
            update(new URL(link.href).searchParams.get('page'));
        });
    }

    if(!get('[data-inbox]'))return;
    const status=get('[data-refresh-state]');
    let busy=false;
    async function refresh(manual=false){
        if(busy || document.hidden || (!manual && document.activeElement!==document.body))return;
        busy=true;
        try{
            const res=await fetch(location.href,{cache:'no-store'});
            if(!res.ok||res.redirected)throw Error();
            const next=new DOMParser().parseFromString(await res.text(),'text/html');
            const records=next.querySelector('[data-records]');
            if(!records)throw Error();
            if(!get('[data-records]').contains(document.activeElement)){
                const current=get('[data-records]');
                const scroll=current.querySelector('.table-wrap').scrollTop;
                current.replaceWith(records);
                records.querySelector('.table-wrap').scrollTo({top:scroll,behavior:'instant'});
                labels();
                status.textContent='Updated '+new Date().toLocaleTimeString();
            }
            for(const link of document.querySelectorAll('.nav-item')){
                const fresh=[...next.querySelectorAll('.nav-item')].find(a=>a.href===link.href);
                if(fresh)link.replaceChildren(...fresh.childNodes);
            }
        }catch{status.textContent='Could not refresh. Retry or reload to sign in.';}
        finally{busy=false;}
    }
    get('[data-refresh]').onclick=e=>{e.currentTarget.blur();refresh(true);};
    document.addEventListener('click',e=>{
        if(!e.target.closest('a'))e.target.closest('[data-record]')?.querySelector('a').click();
    });
    setInterval(refresh,5000);
})();
