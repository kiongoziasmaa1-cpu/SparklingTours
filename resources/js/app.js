import * as bootstrap from 'bootstrap';
const qs=(s,r=document)=>r.querySelector(s);
const all=(s,r=document)=>[...r.querySelectorAll(s)];
const visualContentNode=qs('#site-visual-content');
const siteVisualContent=visualContentNode?JSON.parse(visualContentNode.textContent):{};
const canEditVisualPage=path=>path==='/'||
    /^\/(tours|transport|gallery|contact|about|privacy|terms|photo-credits|plan-your-trip)\/?$/.test(path)||
    /^\/(transport|book-tour)\/[^/]+\/?$/.test(path)||
    /^\/explore\/[^/]+\/[^/]+\/?$/.test(path)||
    /^\/experience\/[^/]+\/?$/.test(path);
if(new URLSearchParams(window.location.search).has('visual_preview')){
    all('a[href]').forEach(link=>{
        const url=new URL(link.href,window.location.href);
        if(url.origin===window.location.origin&&!url.pathname.startsWith('/admin')){
            url.searchParams.set('visual_preview','1');
            link.href=url.href;
        }
    });
}
const findVisualElement=(doc,path)=>doc.querySelector(path);
const pagePath=path=>path.replace(/\/+$/,'')||'/';
const updateContactLink=(element,value)=>{
    if(!(element instanceof HTMLAnchorElement))return;
    const href=element.getAttribute('href')||'';
    if(href.startsWith('mailto:'))element.setAttribute('href',`mailto:${value.trim()}`);
    else if(href.startsWith('tel:'))element.setAttribute('href',`tel:${value.replace(/[^\d+]/g,'')}`);
};
const applyVisualContent=()=>{
    const page=pagePath(window.location.pathname);
    if(!canEditVisualPage(page))return;
    const updates={...(siteVisualContent?.['*']||{}),...(siteVisualContent?.[page]||{})};
    Object.entries(updates).forEach(([path,change])=>{
        const element=findVisualElement(document,path);
        if(!element)return;
        if(change.type==='text'){
            element.textContent=change.value;
            if(change.value.includes('\n'))element.style.whiteSpace='pre-line';
            updateContactLink(element,change.value);
        }else if(change.type==='image'){
            element.src=change.src;
            element.alt=change.alt||'';
        }else if(change.type==='remove'){
            element.hidden=true;
        }
    });
};
applyVisualContent();
qs('[data-admin-toggle]')?.addEventListener('click',()=>{const panel=qs('.admin-sidebar');panel.classList.toggle('open');qs('[data-admin-toggle]').setAttribute('aria-expanded',panel.classList.contains('open'));});
all('[data-back]').forEach(b=>b.addEventListener('click',()=>history.back()));
all('[data-password-toggle]').forEach(button=>{
    const input=button.previousElementSibling;
    if(!(input instanceof HTMLInputElement))return;
    button.addEventListener('click',()=>{
        const show=input.type==='password';
        input.type=show?'text':'password';
        button.setAttribute('aria-label',show?'Hide password':'Show password');
        button.setAttribute('aria-pressed',String(show));
        button.title=show?'Hide password':'Show password';
    });
});
const visualEditor=qs('[data-visual-editor]');
if(visualEditor){
    const preview=qs('[data-content-preview]',visualEditor);
    const saveButton=qs('[data-content-save]',visualEditor);
    const restoreButton=qs('[data-content-restore]',visualEditor);
    const status=qs('[data-content-status]',visualEditor);
    if(preview&&saveButton&&restoreButton&&status){
        let drafts=Object.create(null);
        let pendingUploads=0;
        let saving=false;
        let activeElement=null;
        let activePage='';
        let activePath='';
        let removeButton=null;
        let attachedDocument=null;
        const fileInput=document.createElement('input');
        fileInput.type='file';
        fileInput.accept='image/jpeg,image/png,image/webp';
        fileInput.hidden=true;
        visualEditor.append(fileInput);
        const setStatus=message=>{status.textContent=message;};
        const reloadPreview=()=>{preview.src=preview.dataset.homeUrl;};
        const changes=()=>Object.entries(drafts).flatMap(([page,entries])=>
            Object.entries(entries).map(([path,value])=>({page,path,...value}))
        );
        const updateControls=()=>{
            const count=changes().length;
            saveButton.disabled=saving||pendingUploads>0||count===0;
            restoreButton.disabled=saving||pendingUploads>0;
            if(count>0&&!saving&&!pendingUploads)setStatus(`${count} unsaved change${count===1?'':'s'}.`);
        };
        const saveDraft=(page,path,value)=>{
            if(!drafts[page])drafts[page]=Object.create(null);
            drafts[page][path]=value;
            updateControls();
        };
        const contentScope=(element,page)=>element.closest('footer')?'*':page;
        const elementPath=(element,doc)=>{
            const parts=[];
            while(element&&element!==doc.body){
                const parent=element.parentElement;
                if(!parent)return '';
                if(element.id&&/^[A-Za-z][A-Za-z0-9_-]*$/.test(element.id)){
                    parts.unshift(`#${element.id}`);
                    break;
                }
                const siblings=Array.from(parent.children).filter(sibling=>sibling.tagName===element.tagName);
                const index=siblings.indexOf(element)+1;
                const stableClass=Array.from(element.classList).find(name=>/^[A-Za-z][A-Za-z0-9_-]*$/.test(name)&&!name.startsWith('is-'));
                parts.unshift(`${element.tagName.toLowerCase()}${stableClass?'.'+stableClass:''}:nth-of-type(${index})`);
                element=parent;
            }
            return `body>${parts.join('>')}`;
        };
        const textTarget=target=>{
            const element=target.closest('h1,h2,h3,h4,h5,p,li,blockquote,figcaption,label,a,small,strong,em,span,div');
            if(!element||element.children.length||!element.textContent.trim())return null;
            if(element.closest('nav,button,[role="button"],input,textarea,select,script,style,[aria-hidden="true"],[hidden]'))return null;
            const link=element.closest('a');
            if(link&&!/^(?:mailto:|tel:)/i.test(link.getAttribute('href')||''))return null;
            return element;
        };
        const positionRemoveButton=target=>{
            activeElement=target;
            activePage=contentScope(target,pagePath(preview.contentWindow.location.pathname));
            activePath=elementPath(target,preview.contentDocument);
            if(!activePath){removeButton.hidden=true;return;}
            const rect=target.getBoundingClientRect();
            removeButton.style.left=`${Math.max(4,Math.min(rect.right-15,preview.contentDocument.documentElement.clientWidth-34))}px`;
            removeButton.style.top=`${Math.max(4,rect.top-12)}px`;
            removeButton.hidden=false;
        };
        const attachEditor=()=>{
            let doc;
            try{
                doc=preview.contentDocument;
                if(!doc||preview.contentWindow.location.origin!==window.location.origin){
                    setStatus('The preview left this website; return to a site page to edit.');
                    return;
                }
            }catch{
                setStatus('The preview could not be opened for editing.');
                return;
            }
            if(doc===attachedDocument)return;
            attachedDocument=doc;
            activeElement=null;
            if(!doc.body||!doc.head)return;
            const page=pagePath(preview.contentWindow.location.pathname);
            if(!canEditVisualPage(page)){
                setStatus('This website page is view-only in the content editor.');
                return;
            }
            Object.entries({...drafts['*'],...drafts[page]}).forEach(([path,change])=>{
                const element=findVisualElement(doc,path);
                if(!element)return;
                if(change.type==='text'){
                    element.textContent=change.value;
                    if(change.value.includes('\n'))element.style.whiteSpace='pre-line';
                    updateContactLink(element,change.value);
                }else if(change.type==='image'){
                    element.src=change.src;
                    element.alt=change.alt||'';
                }else if(change.type==='remove'){
                    element.hidden=true;
                }
            });
            const style=doc.createElement('style');
            style.textContent='[data-visual-editor-target]{outline:2px dashed #087da8!important;outline-offset:2px;cursor:pointer!important}[contenteditable="true"]{outline:2px solid #ffdc4c!important;outline-offset:2px;white-space:pre-wrap!important}.visual-content-remove{position:fixed;z-index:2147483647;width:28px;height:28px;padding:0;border:2px solid #fff;border-radius:50%;background:#c62828;color:#fff;font:700 20px/1 Arial,sans-serif;cursor:pointer;box-shadow:0 2px 8px #0006}.visual-content-remove:focus-visible{outline:3px solid #ffdc4c;outline-offset:2px}';
            doc.head.append(style);
            removeButton=doc.createElement('button');
            removeButton.type='button';
            removeButton.className='visual-content-remove';
            removeButton.textContent='×';
            removeButton.setAttribute('aria-label','Remove this content');
            removeButton.hidden=true;
            doc.body.append(removeButton);
            removeButton.addEventListener('click',event=>{
                event.preventDefault();
                event.stopPropagation();
                if(!activeElement||!activePath)return;
                activeElement.hidden=true;
                saveDraft(activePage,activePath,{type:'remove'});
                removeButton.hidden=true;
            });
            doc.addEventListener('mouseover',event=>{
                if(removeButton.contains(event.target))return;
                const node=event.target.nodeType===1?event.target:event.target.parentElement;
                const image=node?.closest('img');
                const target=image&&!image.closest('nav,button,[role="button"],form,[aria-hidden="true"],[hidden]')?image:textTarget(node);
                doc.querySelectorAll('[data-visual-editor-target]').forEach(element=>element.removeAttribute('data-visual-editor-target'));
                if(target){
                    target.setAttribute('data-visual-editor-target',image&&target===image?'image':'text');
                    positionRemoveButton(target);
                }else if(!removeButton.matches(':hover')){
                    removeButton.hidden=true;
                }
            },true);
            doc.addEventListener('mouseout',event=>{
                const next=event.relatedTarget;
                if(next&&next.nodeType&&(next===removeButton||removeButton.contains(next)))return;
                if(activeElement&&next&&next.nodeType&&activeElement.contains(next))return;
                removeButton.hidden=true;
            },true);
            doc.addEventListener('click',event=>{
                if(removeButton.contains(event.target))return;
                const node=event.target.nodeType===1?event.target:event.target.parentElement;
                const image=node?.closest('img');
                const target=image&&!image.closest('nav,button,[role="button"],form,[aria-hidden="true"],[hidden]')?image:textTarget(node);
                if(!target)return;
                const path=elementPath(target,doc);
                if(!path)return;
                event.preventDefault();
                event.stopPropagation();
                if(target.tagName==='IMG'){
                    activeElement=target;
                    activePage=contentScope(target,page);
                    activePath=path;
                    fileInput.value='';
                    fileInput.click();
                    return;
                }
                target.setAttribute('data-visual-editor-target','text');
                target.contentEditable='true';
                target.focus();
                const scope=contentScope(target,page);
                target.oninput=()=>{
                    saveDraft(scope,path,{type:'text',value:target.innerText.replace(/\r\n/g,'\n')});
                };
                target.onblur=()=>{
                    const value=target.innerText.replace(/\r\n/g,'\n');
                    target.textContent=value;
                    target.contentEditable='false';
                    if(value.includes('\n'))target.style.whiteSpace='pre-line';
                    updateContactLink(target,value);
                    saveDraft(scope,path,{type:'text',value});
                };
            },true);
            setStatus('Click page text, a photo, email or phone number to edit. Other links, navigation and buttons stay unchanged.');
        };
        fileInput.addEventListener('change',async()=>{
            const file=fileInput.files?.[0];
            if(!file||!activeElement||!activePath)return;
            const target=activeElement;
            const page=activePage;
            const path=activePath;
            const formData=new FormData();
            formData.append('image',file);
            formData.append('alt',target.alt||file.name);
            pendingUploads++;
            updateControls();
            setStatus('Uploading replacement photo…');
            try{
                const response=await fetch(visualEditor.dataset.uploadUrl,{
                    method:'POST',
                    headers:{'X-CSRF-TOKEN':qs('meta[name="csrf-token"]').content,'Accept':'application/json'},
                    body:formData
                });
                const result=await response.json();
                if(!response.ok)throw new Error(result.message||Object.values(result.errors||{}).flat().join(' ')||'The photo could not be uploaded.');
                target.src=result.url;
                target.alt=result.alt;
                saveDraft(page,path,{type:'image',asset_id:result.asset_id,alt:result.alt,src:result.url});
                setStatus('Photo uploaded. Save changes to publish it.');
            }catch(error){
                setStatus(error instanceof Error?error.message:'The photo could not be uploaded.');
            }finally{
                pendingUploads--;
                updateControls();
            }
        });
        preview.addEventListener('load',attachEditor);
        if(preview.contentDocument?.readyState==='complete')attachEditor();
        saveButton.addEventListener('click',async()=>{
            const items=changes();
            if(!items.length)return;
            saving=true;
            updateControls();
            setStatus('Saving website changes…');
            try{
                const response=await fetch(visualEditor.dataset.saveUrl,{
                    method:'POST',
                    headers:{
                        'X-CSRF-TOKEN':qs('meta[name="csrf-token"]').content,
                        'Accept':'application/json',
                        'Content-Type':'application/json'
                    },
                    body:JSON.stringify({items})
                });
                const result=await response.json();
                if(!response.ok)throw new Error(result.message||Object.values(result.errors||{}).flat().join(' ')||'Website changes could not be saved.');
                drafts=Object.create(null);
                updateControls();
                setStatus('Changes saved and published.');
                reloadPreview();
            }catch(error){
                setStatus(error instanceof Error?error.message:'Website changes could not be saved.');
            }finally{
                saving=false;
                updateControls();
            }
        });
        restoreButton.addEventListener('click',()=>{
            drafts=Object.create(null);
            updateControls();
            setStatus('Restored the last saved version.');
            reloadPreview();
        });
        updateControls();
    }
}
const accom=qs('#needs-accommodation');
const setAccommodation=()=>{const section=qs('[data-accommodation]');if(!section||!accom)return;section.hidden=!accom.checked;all('input,select,textarea',section).forEach(f=>{f.disabled=!accom.checked;if(f.hasAttribute('data-required'))f.required=accom.checked;});};
accom?.addEventListener('change',setAccommodation);setAccommodation();
const region=qs('[data-region-select]');
const filterRegion=()=>{if(!region)return;const id=region.value;all('[data-service-region]').forEach(row=>{const visible=!id||row.dataset.serviceRegion===id;row.hidden=!visible;all('input',row).forEach(i=>{i.disabled=!visible;if(!visible)i.checked=false;});});all('[data-option-region]').forEach(o=>{const allowed=!o.dataset.optionRegion||o.dataset.optionRegion===id;o.disabled=!allowed;if(!allowed&&o.selected)o.selected=false;});};
region?.addEventListener('change',filterRegion);filterRegion();
const start=qs('[data-tour-start]'),end=qs('[data-tour-end]');
start?.addEventListener('change',()=>{const days=Number(start.dataset.duration||0);if(days&&start.value){const date=new Date(start.value+'T12:00:00Z');date.setUTCDate(date.getUTCDate()+days-1);end.value=date.toISOString().slice(0,10);}if(end)end.min=start.value;});
let estimateTimer;
const form=qs('[data-estimate-form]');
async function estimate(){if(!form)return;const output=qs('[data-estimate-output]');const payload=new FormData();const allowed=['region_id','tour_id','service_ids[]','start_date','end_date','adults','children','currency','route_id','fare_id','pickup_at','return_at','luggage'];for(const [key,value] of new FormData(form))if(allowed.includes(key))payload.append(key,value);try{const response=await fetch(form.dataset.estimateUrl,{method:'POST',headers:{'X-CSRF-TOKEN':qs('meta[name="csrf-token"]').content,'Accept':'application/json'},body:payload});const data=await response.json();output.textContent=response.ok?data.total+(data.pending?' + some prices pending quotation':''):'Select your trip details to preview the estimate.';}catch{output.textContent='Your estimate will be calculated on the review page.';}}
form?.addEventListener('change',()=>{clearTimeout(estimateTimer);estimateTimer=setTimeout(estimate,450);});
const modal=qs('#gallery-modal');if(modal){const gallery=new bootstrap.Modal(modal);all('[data-gallery]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();qs('#gallery-photo').src=a.href;qs('#gallery-photo').alt=a.dataset.caption;qs('#gallery-caption').textContent=a.dataset.caption;qs('#gallery-description').textContent=a.dataset.description;gallery.show();}));}
all('[data-gallery-track]').forEach(track=>{const section=track.closest('.photo-carousel');const previous=qs('[data-gallery-prev]',section);const next=qs('[data-gallery-next]',section);const update=()=>{previous.disabled=track.scrollLeft<=1;next.disabled=track.scrollLeft+track.clientWidth>=track.scrollWidth-1;};previous.addEventListener('click',()=>track.scrollBy({left:-track.clientWidth*.8,behavior:'smooth'}));next.addEventListener('click',()=>track.scrollBy({left:track.clientWidth*.8,behavior:'smooth'}));track.addEventListener('scroll',update,{passive:true});window.addEventListener('resize',update);update();});
all('[data-testimonial-carousel]').forEach(carousel=>{
    const deck=qs('.testimonial-deck',carousel);
    const slides=all('[data-testimonial-slide]',carousel);
    const controls=qs('.testimonial-controls',carousel);
    const previous=qs('[data-testimonial-prev]',carousel);
    const next=qs('[data-testimonial-next]',carousel);
    const dots=all('[data-testimonial-dot]',carousel);
    if(!deck||!controls||!previous||!next||slides.length===0)return;
    let active=0;
    const show=index=>{
        active=(index+slides.length)%slides.length;
        slides.forEach((slide,slideIndex)=>{
            const isActive=slideIndex===active;
            slide.classList.toggle('is-active',isActive);
            slide.classList.toggle('is-next',slideIndex===(active+1)%slides.length);
            slide.classList.toggle('is-previous',slideIndex===(active-1+slides.length)%slides.length);
            slide.setAttribute('aria-hidden',String(!isActive));
            slide.setAttribute('aria-label',`${slideIndex+1} of ${slides.length}`);
            slide.inert=!isActive;
        });
        dots.forEach((dot,dotIndex)=>{
            dot.setAttribute('aria-pressed',String(dotIndex===active));
        });
    };
    deck.classList.add('is-carousel');
    controls.hidden=false;
    previous.addEventListener('click',()=>show(active-1));
    next.addEventListener('click',()=>show(active+1));
    dots.forEach((dot,index)=>dot.addEventListener('click',()=>show(index)));
    show(active);
});
all('[data-why-showcase]').forEach(showcase=>{
    const tabs=all('[role="tab"]',showcase);
    const panels=all('[role="tabpanel"]',showcase);
    const activate=(index,moveFocus=false)=>{
        tabs.forEach((tab,tabIndex)=>{
            const selected=tabIndex===index;
            tab.setAttribute('aria-selected',String(selected));
            tab.tabIndex=selected?0:-1;
            panels[tabIndex].hidden=!selected;
        });
        if(moveFocus)tabs[index].focus();
    };
    tabs.forEach((tab,index)=>{
        tab.addEventListener('click',()=>activate(index));
        tab.addEventListener('keydown',event=>{
            let nextIndex=index;
            if(event.key==='ArrowRight')nextIndex=(index+1)%tabs.length;
            else if(event.key==='ArrowLeft')nextIndex=(index-1+tabs.length)%tabs.length;
            else if(event.key==='Home')nextIndex=0;
            else if(event.key==='End')nextIndex=tabs.length-1;
            else return;
            event.preventDefault();
            activate(nextIndex,true);
        });
    });
});
const hero=qs('[data-hero-slideshow]');if(hero&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){const slides=all('[data-hero-slide]',hero);const images=all('[data-hero-image]',hero);if(slides.length>1&&slides.length===images.length){let active=0;setInterval(()=>{if(document.hidden)return;slides[active].classList.remove('is-active');slides[active].setAttribute('aria-hidden','true');images[active].classList.remove('is-active');active=(active+1)%slides.length;slides[active].classList.add('is-active');slides[active].setAttribute('aria-hidden','false');images[active].classList.add('is-active');},6500);}}
qs('[data-add-line]')?.addEventListener('click',()=>{const rows=qs('[data-invoice-lines]');const index=Number(rows.dataset.nextIndex);rows.dataset.nextIndex=String(index+1);const clone=qs('#invoice-line-template').content.cloneNode(true);all('[data-field]',clone).forEach(input=>input.name=`items[${index}][${input.dataset.field}]`);rows.append(clone);});
document.addEventListener('click',e=>{const button=e.target.closest('[data-remove-line]');if(button){const row=button.closest('[data-invoice-line]');if(all('[data-invoice-line]').length>1)row.remove();}});
all('form[data-once]').forEach(f=>f.addEventListener('submit',()=>{const b=qs('button[type="submit"]',f);if(b){b.disabled=true;b.textContent='Submitting…';}}));

const fareSelect=qs('#fare');const toggleReturn=()=>{const section=qs('[data-return-section]');if(!section)return;const enabled=fareSelect?.selectedOptions[0]?.dataset.return==='1';section.hidden=!enabled;const input=qs('input',section);input.disabled=!enabled;if(!enabled)input.value='';};fareSelect?.addEventListener('change',toggleReturn);toggleReturn();
