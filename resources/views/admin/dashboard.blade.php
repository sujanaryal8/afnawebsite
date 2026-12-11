<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>AFNA Website Editor</title>
<style>
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,Segoe UI,Arial,sans-serif;background:#f1f5f9;color:#0f172a}
[hidden]{display:none!important}
#login,#local{max-width:360px;margin:12vh auto;background:#fff;padding:32px;border-radius:16px;box-shadow:0 10px 30px #0001}
#login h1,#local h1{font-size:20px;margin:0 0 4px;color:#0B3B8C}
input,select,textarea{width:100%;padding:9px 11px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}
textarea{resize:vertical}input[type=color]{padding:2px;height:38px;width:70px}input[type=checkbox]{width:auto}
.btn{background:#0B3B8C;color:#fff;border:0;border-radius:8px;padding:9px 16px;font:inherit;font-weight:600;cursor:pointer}
.btn:hover{background:#1D63DC}.btn.s{background:#e2e8f0;color:#334155;padding:6px 11px;font-size:13px}.btn.s:hover{background:#cbd5e1}.btn.d{background:#fee2e2;color:#b91c1c}
header{position:sticky;top:0;z-index:10;background:#fff;border-bottom:1px solid #e2e8f0;padding:10px 20px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
header b{color:#0B3B8C;font-size:17px;margin-right:auto}
#save.dirty{background:#dc2626;animation:p 1.2s infinite}@keyframes p{50%{opacity:.7}}
.wrap{display:grid;grid-template-columns:175px minmax(320px,1fr) minmax(360px,48%);gap:16px;max-width:1800px;margin:16px auto;padding:0 16px;align-items:start}
#tabs{display:flex;flex-direction:column;gap:4px;width:190px;flex-shrink:0;position:sticky;top:70px;align-self:flex-start}
#tabs button{text-align:left;background:none;border:0;padding:10px 12px;border-radius:8px;font:inherit;cursor:pointer;color:#334155}
#tabs button.on{background:#0B3B8C;color:#fff;font-weight:600}
main{flex:1;min-width:0}
#preview{position:sticky;top:76px;height:calc(100vh - 92px);min-height:520px;background:#fff;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden}
#preview iframe{display:block;width:100%;height:100%;border:0}
h2{margin:0 0 4px}.hint{color:#64748b;font-size:13px;margin:0 0 16px}
.card,details.card{background:#fff;border-radius:12px;padding:16px;margin-bottom:14px;box-shadow:0 1px 3px #0001}
details.card>summary{cursor:pointer;font-weight:600;list-style:none}details.card[open]>summary{margin-bottom:12px;color:#0B3B8C}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px}
.f{display:block;margin-bottom:10px}.f>span{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:3px}
.f.chk{display:flex;gap:8px;align-items:center}.f.chk span{margin:0}
.imgrow{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.imgrow input[type=file]{width:auto;flex:1;min-width:150px}
.th{height:60px;max-width:120px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;background:#e2e8f0}
.row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.trow{background:#fff;border-radius:10px;padding:12px;margin-bottom:10px;box-shadow:0 1px 3px #0001}
.trow>.top{display:flex;gap:8px;align-items:flex-start}.trow .top .f{flex:1;margin:0}
.style{margin-top:10px;padding:10px;background:#f8fafc;border-radius:8px;display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px}
.style .f{margin:0}
.pal{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.sw{display:inline-flex;gap:3px;align-items:center}.sw i{width:14px;height:14px;border-radius:50%;display:inline-block}
.banner{background:#fef3c7;color:#92400e;padding:10px 14px;border-radius:8px;margin-bottom:14px}
#toast{position:fixed;bottom:20px;left:50%;transform:translateX(-50%);background:#0f172a;color:#fff;padding:10px 18px;border-radius:10px;z-index:99}
#toast.err{background:#b91c1c}
@media(max-width:1050px){.wrap{grid-template-columns:150px minmax(0,1fr)}#preview{grid-column:1/-1;position:static;height:65vh;min-height:360px}}
@media(max-width:600px){header{padding:10px}header b{width:100%}.wrap{display:flex;flex-direction:column;padding:0 10px}#tabs{flex-direction:row;overflow-x:auto;width:100%;position:static}#tabs button{white-space:nowrap}main{width:100%}#preview{width:100%;height:60vh;min-height:320px}}
</style></head><body>

<div id="app">
  <header><b>AFNA Website Editor</b>
    <a class="btn s" href="/" target="_blank" style="text-decoration:none">View website ↗</a>
    <a class="btn s" href="{{ route('admin.backup') }}" style="text-decoration:none">Download backup</a>
    <form method="post" action="{{ route('admin.logout') }}" style="margin:0">@csrf<button class="btn s" type="submit">Log out</button></form>
    <button class="btn" id="save">Save</button></header>
  @if(session('success'))<p class="banner" role="status">{{ session('success') }}</p>@endif
  @if($errors->any())<p class="banner" role="alert">{{ $errors->first() }}</p>@endif
  <div class="wrap"><nav id="tabs"></nav><main id="pane"></main><section id="preview" aria-label="Live website preview"><iframe title="Live website preview" src="/?preview=1"></iframe></section></div>
</div>
<div id="toast" hidden></div>

<script>
window.AFNA_ADMIN_CONTENT = {{ Illuminate\Support\Js::from($content) }};
window.AFNA_ADMIN_MESSAGES = {{ Illuminate\Support\Js::from($messages->map(fn ($message) => [
    'id' => $message->id,
    'name' => $message->name,
    'email' => $message->email,
    'subject' => $message->subject,
    'message' => $message->message,
    'read_at' => $message->read_at?->toIso8601String(),
    'received_at' => $message->created_at?->toIso8601String(),
])) }};
const ADMIN_EMAIL = {{ Illuminate\Support\Js::from(auth()->user()->email) }};
const IMAGE_BASE_URL = {{ Illuminate\Support\Js::from(App\Support\PublicImageUrl::baseUrl()) }};
const ROUTES = {{ Illuminate\Support\Js::from([
    'content' => route('admin.content.update'),
    'upload' => route('admin.upload'),
    'messages' => route('admin.messages'),
    'messageRead' => url('/admin/messages/__ID__/read'),
    'messageDelete' => url('/admin/messages/__ID__'),
    'email' => route('admin.email.update'),
    'password' => route('admin.password.update'),
    'backup' => route('admin.backup'),
    'restore' => route('admin.restore'),
]) }};
const FONTS=['Plus Jakarta Sans','Merriweather','Playfair Display','Poppins','Inter','Lora','Roboto','Montserrat','Open Sans','Nunito','Mukta','Noto Sans Devanagari'];
const PRESETS={'AFNA Blue':['#0B3B8C','#1D63DC','#061E4A','#EBF3FF','#DC143C'],'Forest Green':['#166534','#16A34A','#052E16','#ECFDF5','#B91C1C'],'Maroon':['#7F1D1D','#B91C1C','#3B0A0A','#FEF2F2','#DC143C'],'Teal':['#0F766E','#14B8A6','#042F2E','#F0FDFA','#E11D48'],'Charcoal & Gold':['#1F2937','#B45309','#111827','#FEF9EE','#B91C1C']};
const COLLECTION_PAGE_TEXTS=[
  {key:'profilesPageTitle',label:'Profiles page title',group:'Full directory pages',def:'Profile of Former Ambassadors'},
  {key:'profilesPageDescription',label:'Profiles page introduction',group:'Full directory pages',def:'Browse the full AFNA diplomatic directory and member biographies.'},
  {key:'newsPageTitle',label:'News page title',group:'Full directory pages',def:'Official News & AFNA Events'},
  {key:'newsPageDescription',label:'News page introduction',group:'Full directory pages',def:'Read AFNA announcements, news, statements, and event details.'},
  {key:'galleryPageTitle',label:'Gallery page title',group:'Full directory pages',def:'AFNA Photo Gallery'},
  {key:'galleryPageDescription',label:'Gallery page introduction',group:'Full directory pages',def:'Explore photographs from AFNA events, meetings, and visits.'}
];
const $=s=>document.querySelector(s);
const el=(t,a={},...c)=>{const e=document.createElement(t);for(const k in a){if(k==='class')e.className=a[k];else if(k.startsWith('on'))e[k]=a[k];else if(k==='value')e.value=a[k];else e.setAttribute(k,a[k])}c.flat().forEach(x=>{if(x!=null)e.append(x.nodeType?x:document.createTextNode(x))});return e};
let D=null,TEXTS=[],MESSAGES=[],dirty=false,tab='theme',tt;
function toast(m,err){const t=$('#toast');t.textContent=m;t.className=err?'err':'';t.hidden=false;clearTimeout(tt);tt=setTimeout(()=>t.hidden=true,3500)}
function preview(){const frame=$('#preview iframe');if(frame.contentWindow&&D)frame.contentWindow.postMessage({type:'afna-cms-preview',content:D},location.origin)}
function mark(){dirty=true;$('#save').classList.add('dirty');try{localStorage.setItem('afna-cms-draft',JSON.stringify(D))}catch(e){toast('Browser draft could not be saved: '+e.message,true)}preview()}
window.onbeforeunload=()=>dirty?'Unsaved changes':undefined;
async function api(url,body,form,method){const options={method:method||(body===undefined?'GET':'POST'),headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}};if(body!==undefined){if(form)options.body=body;else{options.body=JSON.stringify(body);options.headers['Content-Type']='application/json'}}const r=await fetch(url,options);const value=await r.json().catch(()=>({message:'The server returned an invalid response.'}));if(!r.ok)throw new Error(value.message||Object.values(value.errors||{}).flat()[0]||'Request failed.');return value}
async function upload(file){if(!/^image\/(jpeg|png|webp|gif)$/.test(file.type))throw new Error('Choose a JPG, PNG, WEBP or GIF image.');if(file.size>6*1024*1024)throw new Error('Image must be no larger than 6 MB.');const data=new FormData();data.append('image',file);return(await api(ROUTES.upload,data,true)).path}
function imageUrl(path){return path&&path.startsWith('/storage/images/')?IMAGE_BASE_URL+path.slice('/storage/images'.length):path||''}
function normalizeContent(content){
  if(!content||typeof content!=='object'||Array.isArray(content)||!content.theme||typeof content.theme!=='object')throw new Error('Website content is missing required settings.');
  ['theme','branding','texts','styles','hero'].forEach(k=>{if(!content[k]||typeof content[k]!=='object'||Array.isArray(content[k]))content[k]={}});
  ['popups','objectives','executive_committee','members','news_events','gallery'].forEach(k=>{if(!Array.isArray(content[k]))content[k]=[]});
  if(!Array.isArray(content.hero.photos))content.hero.photos=[];
  return content;
}
async function start(){
  try{
    const [html,messages]=await Promise.all([fetch('/').then(r=>{if(!r.ok)throw new Error('Could not read the website page.');return r.text()}),api(ROUTES.messages)]);
    D=normalizeContent(window.AFNA_ADMIN_CONTENT);MESSAGES=messages;
    const doc=new DOMParser().parseFromString(html,'text/html');
    TEXTS=[...doc.querySelectorAll('[data-cms]')].map(e=>({key:e.dataset.cms,label:e.dataset.label,group:e.dataset.group,def:e.textContent.replace(/\s+/g,' ').trim()}));
    TEXTS.push(...COLLECTION_PAGE_TEXTS);
    try{const draft=localStorage.getItem('afna-cms-draft');if(draft){D=normalizeContent(JSON.parse(draft));dirty=true;$('#save').classList.add('dirty');toast('Your browser draft was restored. Save to publish it.')}}catch(e){toast('Could not restore the browser draft: '+e.message,true)}
    const tabs=[['theme','Colors & Fonts'],['hero','Hero'],['popups','Popups'],['text','Text'],['members','Members'],['committee','Committee'],['news','News'],['gallery','Gallery'],['messages','Messages'],['account','Account & Backup']];
    $('#tabs').replaceChildren(...tabs.map(([key,label])=>el('button',{'data-k':key,onclick:async()=>{tab=key;if(key==='messages'){try{MESSAGES=await api(ROUTES.messages)}catch(e){toast(e.message,true)}}draw()}},label)));
    $('#preview iframe').addEventListener('load',preview);draw();preview();
  }catch(e){toast('Could not load the CMS: '+e.message,true)}
}

/* ---------- field helpers ---------- */
function field(label,get,set,type='text'){
  const i=type==='textarea'?el('textarea',{rows:3}):el('input',{type});i.value=get()??'';
  i.oninput=()=>{set(type==='number'||type==='range'?+i.value:i.value);mark()};
  return el('label',{class:'f'},el('span',{},label),i)}
function sel(label,opts,get,set){const s=el('select');opts.forEach(o=>{const[v,l]=Array.isArray(o)?o:[o,o];s.append(el('option',{value:v},l))});const first=Array.isArray(opts[0])?opts[0][0]:opts[0];s.value=get()||first;s.onchange=()=>{set(s.value);mark()};return el('label',{class:'f'},el('span',{},label),s)}
function chk(label,get,set){const c=el('input',{type:'checkbox'});c.checked=!!get();c.onchange=()=>{set(c.checked);mark()};return el('label',{class:'f chk'},c,el('span',{},label))}
function img(label,get,set){
  const p=el('img',{class:'th'}),u=()=>{const v=get();p.src=imageUrl(v);p.style.display=v?'block':'none'};
  const f=el('input',{type:'file',accept:'image/jpeg,image/png,image/webp,image/gif'});
  f.onchange=async()=>{if(!f.files[0])return;try{toast('Uploading…');set(await upload(f.files[0]));u();mark();toast('Uploaded ✓ — click Save to publish')}catch(e){toast(e.message,1)}f.value=''};
  u();return el('div',{class:'f'},el('span',{},label),el('div',{class:'imgrow'},p,f,el('button',{class:'btn s',type:'button',onclick:()=>{set('');u();mark()}},'Remove')))}
function renderF(it,f){
  if(f.t==='img')return img(f.l,()=>it[f.k],v=>it[f.k]=v);
  if(f.t==='sel')return sel(f.l,f.o,()=>it[f.k],v=>it[f.k]=v);
  if(f.t==='chk')return chk(f.l,()=>it[f.k],v=>it[f.k]=v);
  return field(f.l,()=>it[f.k],v=>it[f.k]=v,f.t==='area'?'textarea':'text')}
function list(getArr,schema,blank,title,max){
  const root=el('div');
  const draw2=()=>{const a=getArr();root.replaceChildren(...a.map((it,i)=>{
    const d=el('details',{class:'card'},el('summary',{},`${i+1}. ${title(it)||'(untitled)'}`),
      el('div',{class:'grid'},schema.map(f=>renderF(it,f))),
      el('div',{class:'row'},el('button',{class:'btn s',onclick:()=>{if(i>0){[a[i-1],a[i]]=[a[i],a[i-1]];mark();draw2()}}},'↑ Up'),
        el('button',{class:'btn s',onclick:()=>{if(i<a.length-1){[a[i+1],a[i]]=[a[i],a[i+1]];mark();draw2()}}},'↓ Down'),
        el('button',{class:'btn s d',onclick:()=>{if(confirm('Delete this item?')){a.splice(i,1);mark();draw2()}}},'Delete')));return d}),
    max&&a.length>=max?el('p',{class:'hint'},`Maximum ${max} items.`):el('button',{class:'btn',onclick:()=>{a.push(JSON.parse(JSON.stringify(blank)));mark();draw2()}},'+ Add'))};
  draw2();return root}
const head=(t,h)=>[el('h2',{},t),el('p',{class:'hint'},h)];

/* ---------- tabs ---------- */
const TABS={
theme(){
  const T=D.theme,box=[];
  const col=(l,k)=>el('label',{class:'f'},el('span',{},l),el('input',{type:'color',value:T[k]||'#000000',oninput(e){T[k]=e.target.value;mark()}}));
  box.push(...head('Colors & Fonts','Pick a ready palette or set each colour yourself. Changes appear in the live preview.'));
  box.push(el('div',{class:'pal'},Object.entries(PRESETS).map(([n,v])=>el('button',{class:'btn s',onclick:()=>{['primary','accent','dark','light','crimson'].forEach((k,i)=>T[k]=v[i]);mark();draw()}},el('span',{class:'sw'},v.slice(0,3).map(c=>el('i',{style:'background:'+c})),' '+n)))));
  box.push(el('div',{class:'card'},el('div',{class:'grid'},col('Main colour (buttons, links, headings)','primary'),col('Accent colour','accent'),col('Dark colour (headings, contact section)','dark'),col('Light tint (badges, cards)','light'),col('Highlight colour (logo red)','crimson'))));
  box.push(el('div',{class:'card'},el('div',{class:'grid'},col('Page background','pageBg'),col('Section background A (About, News)','secA'),col('Section background B (Members, Gallery)','secB'),col('Footer background','footerBg'))));
  box.push(el('div',{class:'card'},el('div',{class:'grid'},sel('Heading font',FONTS,()=>T.fontHead,v=>T.fontHead=v),sel('Body font',FONTS,()=>T.fontBody,v=>T.fontBody=v),sel('Popup message font',FONTS,()=>T.fontSerif,v=>T.fontSerif=v))));
  box.push(el('div',{class:'card'},el('div',{class:'grid'},img('Logo (replaces the default seal)',()=>D.branding.logo,v=>D.branding.logo=v),field('Browser tab title',()=>D.branding.site_title,v=>D.branding.site_title=v))));
  return box},
hero(){
  const H=D.hero;
  return [...head('Hero Image','Upload one photo, or several to make a sliding banner. Best size: wide, about 1920×1000.'),
   el('div',{class:'card'},el('div',{class:'grid'},field('Seconds per photo',()=>H.rotation_seconds,v=>H.rotation_seconds=v,'number'),field('Dark overlay strength (0–100)',()=>H.overlay??100,v=>H.overlay=v,'range'))),
   el('p',{class:'hint'},'Edit the hero text itself in "Text & Style" → Hero.'),
   list(()=>H.photos,[{k:'image',l:'Photo',t:'img'},{k:'caption',l:'Caption (optional)'}],{image:'',caption:''},i=>i.caption||(i.image?'Photo':''),6)]},
popups(){
  const box=[...head('Popups (maximum 2)','Shown when visitors open the site. Upload an image/notice, add text, or both. If there are two, visitors see tabs and a "Next" button.'),
   el('div',{class:'card'},el('div',{class:'grid'},chk('Open popup automatically when site loads',()=>D.popup_auto!==false,v=>D.popup_auto=v),field('Delay (seconds)',()=>D.popup_delay,v=>D.popup_delay=v,'number')))];
  for(let i=0;i<2;i++){const p=D.popups[i]=D.popups[i]||{enabled:false,paragraphs:[]};p.paragraphs=p.paragraphs||[];
   box.push(el('details',{class:'card',open:''},el('summary',{},`Popup ${i+1} ${p.enabled?'(ON)':'(off)'}`),
    chk('Show this popup',()=>p.enabled,v=>p.enabled=v),
    img('Popup image / notice / flyer (shown large)',()=>p.popup_image,v=>p.popup_image=v),
    el('div',{class:'grid'},field('Small label (badge)',()=>p.badge,v=>p.badge=v),field('Name / heading',()=>p.name,v=>p.name=v),field('Title / subtitle',()=>p.title,v=>p.title=v),field('Sign-off name',()=>p.sign_off,v=>p.sign_off=v)),
    img('Small round portrait (optional)',()=>p.photo,v=>p.photo=v),
    field('Message (separate paragraphs with a blank line)',()=>p.paragraphs.join('\n\n'),v=>p.paragraphs=v.split(/\n\s*\n/).map(s=>s.trim()).filter(Boolean),'textarea')))}
  return box},
text(){
  const box=head('Text','Change wording on the website. Open Style to change its colour, size, weight, italic or font.');
  let g='';TEXTS.forEach(t=>{if(t.group!==g){g=t.group;box.push(el('h3',{style:'margin:20px 0 8px;color:#0B3B8C'},g))}box.push(textRow(t))});
  box.push(el('h3',{style:'margin:20px 0 8px;color:#0B3B8C'},'About: Core Objectives'),list(()=>D.objectives,[{k:'text',l:'Objective',t:'area'}],{text:''},i=>(i.text||'').slice(0,60)));
  return box},
committee(){return [...head('Executive Committee','Office bearers shown in the About section. Tick "President" on the one whose card opens popup 1.'),
  list(()=>D.executive_committee,[{k:'name',l:'Name'},{k:'role',l:'Position'},{k:'subtitle',l:'Sub-line'},{k:'photo',l:'Photo',t:'img'},{k:'badge_color',l:'Badge colour',t:'sel',o:[['primary','Main'],['accent','Accent'],['dark','Dark'],['slate','Grey']]},{k:'is_president',l:'President (opens popup 1)',t:'chk'}],{name:'',role:'',subtitle:'',photo:'',badge_color:'primary'},i=>`${i.role} – ${i.name}`)]},
members(){return [...head('Members – Former Ambassadors','Edit profile cards and full biographies shown on the homepage and full Profiles page.'),
  list(()=>D.members,[{k:'name',l:'Full name'},{k:'short_name',l:'Name on card'},{k:'photo',l:'Photo',t:'img'},{k:'host_mission',l:'Country / mission'},{k:'full_post',l:'Post & tenure (in bio popup)'},{k:'badge',l:'Small badge'},{k:'tag',l:'Tag (bottom of card)'},{k:'role_line',l:'Role'},{k:'sub_line',l:'Sub-line'},{k:'gradient',l:'Card header colour',t:'sel',o:[['from-afna-primary to-afna-dark','Main → Dark'],['from-afna-accent to-afna-primary','Accent → Main'],['from-afna-dark to-slate-700','Dark → Grey'],['from-afna-crimson to-afna-dark','Red → Dark']]},{k:'summary',l:'Short summary',t:'area'},{k:'bio',l:'Full biography',t:'area'}],{name:'',short_name:'',photo:'',host_mission:'',host_label:'Host Mission',badge:'Envoy',role_line:'',sub_line:'',summary:'',tag:'',bio:'',full_post:'',gradient:'from-afna-primary to-afna-dark'},i=>i.name)]},
news(){return [...head('News & Events','Edit news and event cards shown on the homepage and full News page.'),
  list(()=>D.news_events,[{k:'category',l:'Label (News/Event…)'},{k:'title',l:'Title'},{k:'photo',l:'Photo (optional)',t:'img'},{k:'meta',l:'Date / place'},{k:'description',l:'Description',t:'area'},{k:'link_text',l:'Link text'},{k:'link_url',l:'Link address (URL)'},{k:'icon',l:'Icon (Font Awesome name, e.g. fa-calendar)'},{k:'header_style',l:'Header colour',t:'sel',o:[['primary','Main'],['dark','Dark'],['accent','Accent']]},{k:'external',l:'Opens in new tab',t:'chk'}],{category:'News',title:'',photo:'',meta:'',description:'',link_text:'Read more',link_url:'#',header_style:'primary',icon:'fa-newspaper'},i=>i.title)]},
gallery(){return [...head('Photo Gallery','Edit photos shown on the homepage and full Gallery page.'),
  list(()=>D.gallery,[{k:'image',l:'Photo',t:'img'},{k:'title',l:'Title'},{k:'tag',l:'Tag'}],{image:'',title:'',tag:''},i=>i.title)]},
messages(){
  const box=[...head('Messages','Messages submitted through the website contact form.')];
  if(!MESSAGES.length)box.push(el('div',{class:'card'},'No messages yet.'));
  MESSAGES.slice().reverse().forEach(m=>box.push(el('article',{class:'card'},
    el('h3',{},m.subject||'Website message'),
    el('p',{class:'hint'},`${m.name} · ${m.email} · ${m.received_at?new Date(m.received_at).toLocaleString():'Date unavailable'} · ${m.read_at?'Read':'Unread'}`),
    el('p',{},m.message),
    el('div',{class:'row'},
      el('button',{class:'btn s',onclick:async()=>{try{await api(ROUTES.messageRead.replace('__ID__',encodeURIComponent(m.id)),{},false,'POST');MESSAGES=await api(ROUTES.messages);draw()}catch(e){toast(e.message,true)}}},m.read_at?'Mark unread':'Mark read'),
      el('button',{class:'btn s d',onclick:async()=>{if(!confirm('Delete this message?'))return;try{await api(ROUTES.messageDelete.replace('__ID__',encodeURIComponent(m.id)),undefined,false,'DELETE');MESSAGES=await api(ROUTES.messages);draw()}catch(e){toast(e.message,true)}}},'Delete')))));
  box.push(el('button',{class:'btn s',onclick:async()=>{try{MESSAGES=await api(ROUTES.messages);draw()}catch(e){toast(e.message,true)}}},'Refresh messages'));
  return box}
,
account(){
  const box=[...head('Account & Backup','Change your login email or password, or download a full copy of the database and uploaded images.')];
  const token=()=>el('input',{type:'hidden',name:'_token',value:document.querySelector('meta[name="csrf-token"]').content});
  const control=(label,name,type)=>{const input=el('input',{type,name,required:''});if(name==='password')input.minLength=12;return el('label',{class:'f'},el('span',{},label),input)};
  const emailInput=el('input',{type:'email',name:'email',required:''});emailInput.value=ADMIN_EMAIL;
  const email=el('form',{class:'card',method:'post',action:ROUTES.email},el('h3',{},'Change login email (username)'),el('p',{class:'hint'},'Use this email address the next time you sign in.'),token(),
    el('label',{class:'f'},el('span',{},'New login email'),emailInput),
    control('Current password','current_password','password'),
    el('button',{class:'btn',type:'submit'},'Update login email'));
  const password=el('form',{class:'card',method:'post',action:ROUTES.password},el('h3',{},'Change password'),token(),
    control('Current password','current_password','password'),
    control('New password (at least 12 characters)','password','password'),
    control('Confirm new password','password_confirmation','password'),
    el('button',{class:'btn',type:'submit'},'Update password'));
  const restore=el('form',{class:'card',method:'post',action:ROUTES.restore,enctype:'multipart/form-data'},
    el('h3',{},'Restore backup'),el('p',{class:'hint'},'Restoring replaces the current site content and uploaded images. The archive must be an AFNA backup ZIP.'),
    token(),el('label',{class:'f'},el('span',{},'Backup ZIP file'),el('input',{type:'file',name:'backup',accept:'.zip,application/zip',required:''})),
    el('button',{class:'btn d',type:'submit',onclick:e=>{if(!confirm('Replace the current content with this backup?'))e.preventDefault()}},'Restore backup'));
  box.push(email,password,el('div',{class:'card'},el('h3',{},'Download backup'),el('p',{class:'hint'},'Includes the database, admin accounts, messages, and all uploaded images.'),el('a',{class:'btn',href:ROUTES.backup,style:'display:inline-block;text-decoration:none'},'Download backup ZIP')),restore);
  return box}
};
function textRow(t){
  const T=D.texts,S=D.styles,v=T[t.key]??t.def,long=v.length>70;
  const i=long?el('textarea',{rows:3}):el('input',{type:'text'});i.value=v;i.oninput=()=>{T[t.key]=i.value;mark()};
  const st=()=>S[t.key]=S[t.key]||{},clean=()=>{const s=S[t.key];if(s&&!Object.values(s).some(Boolean))delete S[t.key]};
  const s=S[t.key]||{};
  const col=el('input',{type:'color',value:s.color||'#000000',oninput:()=>{st().color=col.value;mark()}});
  const panel=el('div',{class:'style',hidden:''},
    el('label',{class:'f'},el('span',{},'Colour'),el('div',{class:'row'},col,el('button',{class:'btn s',onclick:()=>{delete st().color;clean();mark();toast('Colour reset')}},'Reset'))),
    field('Size (px)',()=>s.size||'',x=>{st().size=x?+x:'';clean()},'number'),
    sel('Weight',[['','Default'],['400','Normal'],['600','Semi-bold'],['700','Bold'],['800','Extra bold']],()=>s.weight||'',x=>{st().weight=x;clean()}),
    chk('Italic',()=>s.italic,x=>{st().italic=x;clean()}),
    sel('Font',[['','Default'],...FONTS],()=>s.font||'',x=>{st().font=x;clean()}));
  return el('div',{class:'trow'},el('div',{class:'top'},el('label',{class:'f'},el('span',{},t.label),i),el('button',{class:'btn s',style:'margin-top:19px',onclick:()=>panel.hidden=!panel.hidden},'Style')),panel)}
function draw(){
  document.querySelectorAll('#tabs button').forEach(b=>b.classList.toggle('on',b.dataset.k===tab));
  const pane=$('#pane');pane.replaceChildren(...TABS[tab]());
  scrollTo(0,0)}
$('#save').onclick=async()=>{const b=$('#save');try{b.textContent='Saving…';await api(ROUTES.content,D);dirty=false;b.classList.remove('dirty');localStorage.removeItem('afna-cms-draft');toast('Saved ✓ Website updated')}catch(e){toast(e.message,true)}finally{b.textContent='Save'}};
start();
</script></body></html>
