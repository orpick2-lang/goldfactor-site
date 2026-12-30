// Static, clickable copy of the local site for a private preview.
const fs=require('fs'),path=require('path'),B='http://127.0.0.1:8088',O='/home/claude/preview';
fs.rmSync(O,{recursive:true,force:true});fs.mkdirSync(O+'/img',{recursive:true});
const R='/דירוג-בתי-אבות/',P={'/':'index.html','/?gf-homes=1':'homes.html',[R]:'rating.html','/seniorliving/holon/':'holon.html','/seniorliving/center/':'center.html','/seniorliving/assisted-living/':'assisted-living.html','/seniorliving/nursing-home/':'nursing-home.html','/seniorliving/memory-care/':'memory-care.html'};
const U=JSON.parse(fs.readFileSync('/home/claude/wp/urls.json'));
for(const u of U){let k=decodeURI(u);if(!k.endsWith('/'))k+='/';if(P[k])continue;let f=k.replace(/^\/|\/$/g,'').replace(/^seniorliving\//,'').replace(/^nursing\/(?=.)/,'home-').replace(/\//g,'-').replace(/[^\w\u0590-\u05ff.-]/g,'');if(Object.values(P).includes(f+'.html'))f+='-2';P[k]=f+'.html'}
P['/pillow-booking/']='pillow-booking.html';P['/?home=calm']='home-calm.html';const LUX=JSON.parse(fs.readFileSync('/home/claude/wp/lux.json'));for(const f of Object.keys(LUX))for(const k of Object.keys(P))if(P[k]===f+'.html'){P[k]=LUX[f]+'.html'}
const CARE=['assisted-living','nursing-home','memory-care'],AREA=JSON.parse(fs.readFileSync('/home/claude/wp/areas.json'));
for(const c of CARE)for(const a of AREA)P[R+'?care='+c+'&area[]='+a]='f-'+c+'-'+a+'.html';
const V=Date.now().toString(36);const RD={},QK=y=>{const c=y.searchParams.get('care')||'',a=[...y.searchParams].filter(e=>/^area/.test(e[0])).map(e=>e[1]);return c||a.length?'?care='+c+(a.length?'&area[]='+a.join('&area[]='):''):''},off={},files={};let n=0;
const asset=async u=>{const p=decodeURI(new URL(u).pathname);if(!files[p]){const r=await fetch(u);if(!r.ok)throw Error(u);let out;if(p.includes('/themes/')){out='a'+V+'/'+p.split('/assets/')[1]}const buf=Buffer.from(await r.arrayBuffer());if(!out)out='img/'+require('crypto').createHash('sha1').update(buf).digest('hex').slice(0,10)+path.extname(p);fs.mkdirSync(path.dirname(O+'/'+out),{recursive:true});fs.writeFileSync(O+'/'+out,buf);files[p]=out}return files[p]};
const CSSIMG=async()=>{const T='/home/claude/goldfactor-site/wp-content/themes/goldfactor/assets/';for(const f of fs.readdirSync(T+'css'))for(const m of fs.readFileSync(T+'css/'+f,'utf8').matchAll(/url\(\.\.\/(img\/[^)"']+)\)/g)){const o=O+'/a'+V+'/'+m[1];if(!fs.existsSync(o)){fs.mkdirSync(path.dirname(o),{recursive:true});fs.copyFileSync(T+m[1],o)}}};
const done=new Set(Object.keys(P).filter(k=>Object.keys(P).some(j=>j!==k&&P[j]===P[k]&&(P[k]==='luxcare.html'||P[k]==='memory-care.html')&&!/^\/(luxcare|seniorliving\/memory-care)\/$/.test(k))));(async()=>{for(;;){const todo=Object.entries(P).filter(([u])=>!done.has(u));if(!todo.length)break;for(const [u,f] of todo){done.add(u);let h=await(async()=>{const r=await fetch(B+encodeURI(u));if(!r.ok){console.log('HTTP',r.status,u);delete P[u];return ''}return r.text()})();if(!h)continue;
 for(const m of h.match(/http:\/\/127\.0\.0\.1:8088\/[^"'\s?#]*\/page\/\d+\//g)||[]){const k=decodeURI(new URL(m).pathname);if(!P[k])P[k]=k.replace(/^\/|\/$/g,'').replace(/^seniorliving\//,'').replace(/\//g,'-')+'.html'}
 h=h.replace(/<(?:meta (?:property|name)="(?:og:|twitter:)|link rel="(?:canonical|icon|apple-touch-icon))[^>]*>/g,t=>t.replace(/http:\/\/127\.0\.0\.1:8088/g,'https://goldfactor.co.il'));
 h=h.replace(/--m:url\(a[a-z0-9]+\//g,'--m:url(../');
 h=h.replace(/data-src="[^"]*gf-find=1"/,'data-src="find.json"').replace(/data-homes="[^"]*"/,'data-homes="homes.html"');
 h=h.replace(/<img\b[^>]*>/g,t=>/src="http:\/\/127/.test(t)?t.replace(/ (srcset|sizes)="[^"]*"/g,''):t);
 h=h.replace(/<script type="speculationrules">[\s\S]*?<\/script>/g,'').replace(/<link rel="(alternate|https:\/\/api\.w\.org\/|EditURI)"[^>]*>/g,'').replace(/<link rel="alternate"[^>]*>/g,'').replace(/<style id="(global-styles|wp-img)[\s\S]*?<\/style>/g,'');
 for(const m of new Set(h.match(/http:\/\/127\.0\.0\.1:8088\/wp-content\/[^"'\s)&?]+/g)||[]))h=h.split(m).join(await asset(m));
 h=h.replace(/(\.css|\.js)\?ver=\d+/g,'$1');
 for(const x of new Set(h.match(/href="http:\/\/127\.0\.0\.1:8088[^"]*"/g)||[])){const y=new URL(x.slice(6,-1).replace(/&#038;|&amp;/g,'&'));let k=decodeURI(y.pathname);if(!k.endsWith('/'))k+='/';if(P[k]||y.search||/^\/(wp-|feed)|\/feed\/$/.test(k)||RD[k]!==undefined)continue;const r=await fetch(y);let z=decodeURI(new URL(r.url).pathname);if(!z.endsWith('/'))z+='/';RD[k]=r.ok&&P[z]?z:'';if(RD[k])P[k]=P[z],done.add(k)}
 h=h.replace(/href="(http:\/\/127\.0\.0\.1:8088[^"]*)"/g,(_,x)=>{const y=new URL(x.replace(/&#038;|&amp;/g,'&'));let k=decodeURI(y.pathname);if(/^\/pillow\/?$/.test(k))return `href="https://goldfactor.co.il/pillow${y.search}" target="_blank" rel="noopener"`;if(!y.pathname.startsWith('/wp-')&&k==='/'+f)return _;if(!k.endsWith('/'))k+='/';if(y.search&&/^\/(דירוג)/.test(k)){k+=QK(y);if(!P[k]&&/\/page\/\d+\/\?care=.+area/.test(k))P[k]='f-'+k.match(/page\/(\d+)/)[1]+'-'+k.split('?')[1].replace(/care=|area\[\]=/g,'').replace(/&/g,'-')+'.html';return P[k]?`href="${P[k]}"`:'href="#" data-off'}if(k==='/pillow-booking/')return 'href="pillow-booking.html'+y.hash+'"';return P[k]&&!y.search?`href="${P[k]}${y.hash}"`:'href="#" data-off'});
 h=h.replace(/action="[^"]*"/g,'action="#"').replace(/document\.documentElement\.dataset\.lead="[^"]*"/,'0').replace(/value="http:\/\/127[^"]*"/g,'value=""');
 h=h.replace('<title>','<meta name="claude:search" content="Private preview of the redesigned Gold Factor website, in Hebrew. Click between the home page, nursing home listings with a filter, and pages of single homes. Forms do not send.">\n<title>');
 h=h.replace('</body>','<script src="preview.js"></script></body>');
 h=h.replace(/(<body[^>]*>)/,'$1\n<p style="margin:0;padding:8px 16px;background:#E0BC78;color:#14161B;text-align:center;font-size:16px;font-weight:600">תצוגה מקדימה, לא האתר הרשמי</p>').replace(/<p>https:\/\/www\.youtube\.com\/watch\?v=mhsvLPhM2o0<\/p>/,'<p><a href="https://www.youtube.com/watch?v=mhsvLPhM2o0">איך תבחרו בית אבות סיעודי מתאים ב 7 שלבים</a></p>').replace(/(preview\.js)(?=")/g,'$1?v='+V);
 if(/127\.0\.0\.1/.test(h)){console.log('left',f,(h.match(/.{40}127\.0\.0\.1.{60}/g)||[]).slice(0,2));h=h.replace(/http:\/\/127\.0\.0\.1:8088/g,'')}
 for(const m of h.matchAll(/data-off[^>]*>([^<]{0,40})/g))off[m[1]]=(off[m[1]]||0)+1;
 h=h.replace(/--m:url\(a[a-z0-9]+\//g,'--m:url(../');fs.writeFileSync(O+'/'+f,h)}}
await asset(B+'/wp-content/themes/goldfactor/assets/js/lenis.min.js');await asset(B+'/wp-content/themes/goldfactor/assets/fonts/assistant-latin-wght-normal.woff2');
fs.writeFileSync(O+'/preview.js',`/* Preview only: what the static copy can't do for real. */
{
const say=t=>{let p=document.querySelector('.pv');if(!p){p=document.createElement('p');p.className='pv';p.setAttribute('role','status');p.style.cssText='position:fixed;z-index:99;inset-inline:16px;bottom:90px;margin:auto;max-width:560px;padding:16px 22px;background:#23202B;color:#fff;border:2px solid #E0BC78;border-radius:6px;text-align:center;font-weight:700';}(document.querySelector('dialog[open]')||document.body).append(p);p.textContent=t;p.hidden=false;clearTimeout(say.t);say.t=setTimeout(()=>p.hidden=true,3500)};
addEventListener('click',e=>{const a=e.target.closest('a');if(!a)return;
 if(a.hasAttribute('data-off')){e.preventDefault();e.stopImmediatePropagation();say('העמוד הזה עוד לא חלק מהתצוגה המקדימה')}},true);
addEventListener('submit',e=>{e.preventDefault();e.stopImmediatePropagation();const f=e.target;
 if(f.matches('.lead-form'))return say('בתצוגה המקדימה הטופס לא שולח פרטים');
 const d=new FormData(f),c=d.get('care')||'',a=[...d.getAll('area'),...d.getAll('area[]')].filter(Boolean);
 location.href=!c&&!a.length?'rating.html':!a.length?c+'.html':c?'f-'+c+'-'+a[0]+'.html':a[0]+'.html'},true);
}
`);
console.log('links with no page',off);await CSSIMG();{const L=await(await fetch(B+'/?gf-find=1')).json(),K={};for(const k of Object.keys(P))K[decodeURI(k).replace(/\/$/,'')]=P[k];const bad=new Set(['luxcare.html','memory-care.html']);const J=L.map(x=>{const f=K[decodeURI(x[1]).replace(/\/$/,'')];return f&&!(x[2]==='home'&&bad.has(f))?[x[0],f,x[2],x[3]]:0}).filter(Boolean);fs.writeFileSync(O+'/find.json',JSON.stringify(J));console.log('search list',L.length,'->',J.length)}console.log(Object.keys(P).length,'pages',Object.keys(files).length,'files');})();
