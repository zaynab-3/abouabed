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
    let dirty=false;
    let editor=get('[data-editor]');
    function bindEditor(){
        document.querySelectorAll('.password-toggle').forEach(btn=>btn.onclick=()=>{
            const input=btn.previousElementSibling;
            input.type=input.type==='text'?'password':'text';
            btn.textContent=input.type==='text'?'Hide':'Show';
        });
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

    }
    bindEditor();
    window.addEventListener('beforeunload',e=>{
        if(dirty){e.preventDefault();e.returnValue=true;}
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
    const selected=get('tr.is-selected');
    if(selected && matchMedia('(min-width:901px)').matches){
        selected.scrollIntoView({block:'nearest',behavior:'instant'});
    }
    // Keep the shell, filter controls and independent drafts mounted during writes.
    const shell=get('.shell');
    const notice=document.createElement('div');
    notice.className='admin-notice';
    notice.setAttribute('role','status');
    notice.onclick=()=>notice.textContent='';
    document.body.append(notice);
    let writing=false, noticeTimer, pendingFilter=null;
    function notify(text,error=false){
        clearTimeout(noticeTimer);
        notice.classList.toggle('error',error);
        notice.textContent=text;
        noticeTimer=setTimeout(()=>notice.textContent='',error?9000:2200);
    }
    function patchList(doc){
        const panel=get('.catalog > .panel:first-child');
        const fresh=doc.querySelector('.catalog > .panel:first-child');
        const current=panel.querySelector('#filters');
        if(current){
            current.querySelector('#branch-link').replaceChildren(...fresh.querySelector('#branch-link').childNodes);
            fresh.querySelector('#filters').replaceWith(current);
        }
        panel.className=fresh.className;
        panel.replaceChildren(...fresh.childNodes);
        if(get('.mobile-add') && doc.querySelector('.mobile-add')){
            get('.mobile-add').href=doc.querySelector('.mobile-add').href;
        }
        labels();
    }
    function syncPage(doc){
        const next=doc.querySelector('.catalog-editor');
        if(!editor || !next)return;
        editor.elements.return_page.value=next.elements.return_page.value;
        editor.querySelector('[data-cancel]').href=next.querySelector('[data-cancel]').href;
        if(editor.elements.category_id){
            const url=new URL(next.action);
            const current=new URL(editor.action);
            current.search=url.search;
            editor.action=current.href;
            if(!dirty && !get('tr.is-selected') && !get('.mobile-editor-sheet')){
                editor.elements.category_id.value=next.elements.category_id.value;
            }
        }
    }
    function patchEditor(doc){
        const old=editor.closest('.catalog-editor')?.parentElement || editor;
        const next=doc.querySelector('[data-editor]');
        const replacement=next.closest('.catalog-editor')?.parentElement || next;
        const tab=editor.querySelector('[aria-pressed=true]')?.getAttribute('aria-controls');
        const disclosures=[...editor.querySelectorAll('details')].map(el=>el.open);
        old.querySelectorAll('img[src^="blob:"]').forEach(el=>URL.revokeObjectURL(el.src));
        old.replaceWith(replacement);
        editor=next;
        dirty=false;
        bindEditor();
        if(tab)editor.querySelector('[aria-controls="'+tab+'"]')?.click();
        editor.querySelectorAll('details').forEach((el,i)=>el.open=disclosures[i]??el.open);
    }
    function applyResult(form,doc,url){
        const scroll=['.content-wrap','.table-wrap','.catalog-editor .panel-body','.mobile-editor-sheet .panel-body']
            .map(selector=>[selector,get(selector)?.scrollTop,get(selector)?.scrollLeft]);
        const swap=selector=>{
            const live=get(selector), fresh=doc.querySelector(selector);
            if(live && fresh)live.replaceWith(fresh);
        };
        doc.querySelectorAll('.sheet-feedback,.content-wrap > .alert').forEach(el=>el.remove());
        document.querySelectorAll('.sheet-feedback > .alert,.content-wrap > .alert').forEach(el=>el.remove());
        if(form.matches('.banner-row')){
            // A banner action should never reset unsaved logo or contact fields.
            const input=get('#banners input[type=file]');
            if(!form.contains(input))doc.querySelector('#banners input[type=file]').replaceWith(input);
            swap('#banners');
        }else if(form.matches('.catalog-editor,[data-delete]')){
            const deleting=form.matches('[data-delete]');
            const keepDraft=deleting && !form.closest('tr').classList.contains('is-selected');
            patchList(doc);
            if(keepDraft){
                syncPage(doc);
                const oldUrl=new URL(location.href);
                oldUrl.search=new URL(url).search;
                url=oldUrl.href;
            }else{
                patchEditor(doc);
                swap('.topbar-actions');
            }
            history.replaceState(null,'',url);
        }else{
            patchEditor(doc);
            swap('[data-records]');
            swap('.account-meta');
            for(const link of document.querySelectorAll('.nav-item')){
                const fresh=[...doc.querySelectorAll('.nav-item')].find(a=>a.href===link.href);
                if(fresh)link.replaceChildren(...fresh.childNodes);
            }
            labels();
        }
        for(const [selector,top,left] of scroll){
            if(top!==undefined)get(selector)?.scrollTo({top,left,behavior:'instant'});
        }
    }
    async function submitInline(form,button){
        if(writing || !form.isConnected)return;
        if(pendingFilter)await pendingFilter;
        if(writing || !form.isConnected)return;
        const data=new FormData(form);
        if(button?.name)data.append(button.name,button.value);
        const focused=document.activeElement;
        writing=true;
        shell.setAttribute('aria-busy','true');
        shell.inert=true;
        const wait=setTimeout(()=>notify('Updating…'),400);
        try{
            const response=await fetch(form.getAttribute('action') || location.href,{
                method:'POST',body:data,cache:'no-store',
                headers:{'X-Admin-Inline':'1',Accept:'application/json'}
            });
            if(response.status===422){
                const result=await response.json();
                const fields=Object.keys(result.errors||{});
                const name=fields[0]?.replace(/\.([^.]+)/g,'[$1]');
                const control=form.elements.namedItem(name);
                const section=control?.closest?.('#editor-details,#editor-display');
                if(section?.hidden)form.querySelector('[aria-controls="'+section.id+'"]')?.click();
                throw Error(Object.values(result.errors||{}).flat().join('\n') || result.message);
            }
            if([401,419].includes(response.status)||new URL(response.url).pathname.endsWith('/login'))
                throw Error('Session expired. Sign in again before saving.');
            if(response.status===413)throw Error('Upload too large. Try a smaller file or fewer files.');
            if(!response.ok)throw Error('Update could not be confirmed. Check the record before retrying.');
            const doc=new DOMParser().parseFromString(await response.text(),'text/html');
            const error=doc.querySelector('.content-wrap > .alert-danger');
            if(error)throw Error(error.innerText || error.textContent.trim());
            const saved=doc.querySelector('.content-wrap > .alert-success');
            if(!saved)throw Error('Could not confirm the update. Check the record before retrying.');
            applyResult(form,doc,response.url);
            notify(saved.textContent.trim());
        }catch(error){
            notify(error instanceof TypeError?'Could not confirm the update. Check the record before retrying.':error.message,true);
        }finally{
            clearTimeout(wait);
            shell.inert=false;
            shell.removeAttribute('aria-busy');
            writing=false;
            if(focused?.isConnected && focused!==document.body)focused.focus({preventScroll:true});
        }
    }
    const modal=get('#confirm');
    document.addEventListener('submit',event=>{
        const form=event.target;
        if(!shell || !form.matches('[data-editor],[data-delete],.banner-row'))return;
        event.preventDefault();
        if(writing)return;
        const button=event.submitter;
        if(form.matches('[data-delete]') || button?.value==='remove'){
            const name=form.dataset.delete;
            modal.querySelector('p').textContent=name?'Delete “'+name+'”? This cannot be undone.':'Remove this banner?';
            modal.returnValue='';
            modal.onclose=()=>{if(modal.returnValue==='delete')submitInline(form,button);};
            modal.showModal();
        }else submitInline(form,button);
    });

    const filters=get('#filters');
    if(filters){
        const panel=filters.parentElement;
        const toggle=get('#toggle-filters');
        const options=get('#filter-options');
        const count=get('#filter-count');
        const reset=filters.querySelector('[type=reset]');
        toggle.hidden=false;
        options.hidden=true;
        toggle.onclick=()=>{
            options.hidden=!options.hidden;
            toggle.setAttribute('aria-expanded',String(!options.hidden));
        };
        function summarize(){
            const n=[...filters.querySelectorAll('select')].filter(el=>el.value).length;
            count.hidden=!n;
            count.textContent=n;
            reset.hidden=!n && !filters.elements.q.value;
        }
        summarize();
        let controller;
        async function filterList(page,delay=0){
            controller?.abort();
            const signal=(controller=new AbortController()).signal;
            const url=new URL(location.href);
            url.search='';
            for(const [key,value] of new FormData(filters))if(value)url.searchParams.set(key,value);
            if(page)url.searchParams.set('page',page);
            summarize();
            filters.setAttribute('aria-busy','true');
            try{
                if(delay)await new Promise(resolve=>setTimeout(resolve,delay));
                if(signal.aborted)return;
                const response=await fetch(url,{signal,cache:'no-store'});
                const doc=new DOMParser().parseFromString(await response.text(),'text/html');
                if(signal.aborted)return;
                const fresh=doc.querySelector('#filters');
                if(!response.ok || !fresh)throw Error();
                get('#branch-link').replaceChildren(...fresh.querySelector('#branch-link').childNodes);
                while(filters.nextSibling)filters.nextSibling.remove();
                while(fresh.nextSibling)panel.append(fresh.nextSibling);
                syncPage(doc);
                if(get('.mobile-add'))get('.mobile-add').href=doc.querySelector('.mobile-add').href;
                history.replaceState(null,'',response.url);
                labels();
            }catch(error){
                if(!signal.aborted)notify('Could not update filters. Check your connection.',true);
            }finally{
                if(!signal.aborted){
                    filters.removeAttribute('aria-busy');
                    pendingFilter=null;
                }
            }
        }
        function update(page,delay){pendingFilter=filterList(page,delay);}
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
