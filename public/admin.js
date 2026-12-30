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
    document.querySelectorAll('[data-delete]').forEach(form=>form.onsubmit=e=>{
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
    function pill() {
        if(!get('[data-pill]'))return;
        const image=get('.upload-thumb');
        const slug=get('[name=slug]').value;
        const fallback=get('[name=emoji]').value || ({sandwiches:'🥪',drinks:'🥤'})[slug] || '';
        document.querySelectorAll('[data-pill]').forEach(el=>{
            el.replaceChildren();
            if(image.getAttribute('src')!==image.dataset.default){
                const img=new Image();
                img.src=image.src;
                img.alt='';
                el.append(img);
            }
            else el.textContent=fallback;
            el.append(document.createTextNode(get('[name="name[en]"]').value || 'Category'));
        });
    }
    editor?.addEventListener('input',pill);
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
            pill();
        }
        file.onchange=show;
        remove.onclick=()=>{
            if(file.files.length)file.value='';
            else flag.value=flag.value==='1'?'0':'1';
            dirty=true;show();
        };
    });
    pill();
    const selected=get('tr.is-selected');
    if(selected && matchMedia('(min-width:901px)').matches){
        selected.scrollIntoView({block:'nearest',behavior:'instant'});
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
