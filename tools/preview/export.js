// Static, clickable copy of the local site for a private preview.
const fs=require('fs'),path=require('path'),B='http://127.0.0.1:8088',O='/home/claude/preview';
fs.rmSync(O,{recursive:true,force:true});fs.mkdirSync(O+'/img',{recursive:true});
const R='/דירוג-בתי-אבות/',P={'/':'index.html',[R]:'rating.html','/seniorliving/holon/':'holon.html','/seniorliving/center/':'center.html','/seniorliving/assisted-living/':'assisted-living.html','/seniorliving/nursing-home/':'nursing-home.html','/seniorliving/memory-care/':'memory-care.html'};
for(const h of JSON.parse(fs.readFileSync('/home/claude/goldfactor-site/tools/demo-homes.json')))P['/nursing/'+h.slug+'/']='home-'+h.slug+'.html';
for(const c of ['assisted-living','nursing-home','memory-care'])P[R+'?care='+c+'&area[]=center']='center-'+c+'.html';
P[R+'?care=nursing-home&area[]=north']='empty.html';
const V=Date.now().toString(36);const files={};let n=0;
const asset=async u=>{const p=decodeURI(new URL(u).pathname);if(!files[p]){const r=await fetch(u);if(!r.ok)throw Error(u);let out;if(p.includes('/themes/')){out=p.split('/assets/')[1]}const buf=Buffer.from(await r.arrayBuffer());if(!out)out='img/'+require('crypto').createHash('sha1').update(buf).digest('hex').slice(0,10)+path.extname(p);fs.mkdirSync(path.dirname(O+'/'+out),{recursive:true});fs.writeFileSync(O+'/'+out,buf);files[p]=out}return files[p]};
(async()=>{for(const [u,f] of Object.entries(P)){let h=await(await fetch(B+encodeURI(u))).text();
 h=h.replace(/ (srcset|sizes)="[^"]*"/g,'');
 h=h.replace(/<script type="speculationrules">[\s\S]*?<\/script>/g,'').replace(/<link rel="(alternate|https:\/\/api\.w\.org\/|canonical|EditURI)"[^>]*>/g,'').replace(/<link rel="alternate"[^>]*>/g,'').replace(/<style id="(global-styles|wp-img)[\s\S]*?<\/style>/g,'');
 for(const m of new Set(h.match(/http:\/\/127\.0\.0\.1:8088\/wp-content\/[^"'\s)&?]+/g)||[]))h=h.split(m).join(await asset(m));
 h=h.replace(/(\.css|\.js)\?ver=\d+/g,'$1');
 h=h.replace(/href="(http:\/\/127\.0\.0\.1:8088[^"]*)"/g,(_,x)=>{const y=new URL(x.replace(/&#038;|&amp;/g,'&'));let k=decodeURI(y.pathname);if(!k.endsWith('/'))k+='/';return P[k]&&!y.search?`href="${P[k]}${y.hash}"`:'href="#" data-off'});
 h=h.replace(/action="[^"]*"/g,'action="#"').replace(/document\.documentElement\.dataset\.lead="[^"]*"/,'0').replace(/value="http:\/\/127[^"]*"/g,'value=""');
 h=h.replace('<title>','<meta name="claude:search" content="Private preview of the redesigned Gold Factor website, in Hebrew. Click between the home page, nursing home listings with a filter, and pages of single homes. Forms do not send.">\n<title>');
 h=h.replace('</body>','<script src="preview.js"></script></body>');
 h=h.replace(/(<body[^>]*>)/,'$1\n<p style="margin:0;padding:8px 16px;background:#E0BC78;color:#14161B;text-align:center;font-size:16px;font-weight:600">תצוגה מקדימה, לא האתר הרשמי</p>').replace(/<p>https:\/\/www\.youtube\.com\/watch\?v=mhsvLPhM2o0<\/p>/,'<p><a href="https://www.youtube.com/watch?v=mhsvLPhM2o0">איך תבחרו בית אבות סיעודי מתאים ב 7 שלבים</a></p>').replace(/((?:css|js)\/[\w-]+\.(?:css|js)|preview\.js)(?=")/g,'$1?v='+V);
 if(/127\.0\.0\.1/.test(h))console.log('left',f,h.match(/.{40}127\.0\.0\.1.{60}/g).slice(0,3));
 fs.writeFileSync(O+'/'+f,h)}
await asset(B+'/wp-content/themes/goldfactor/assets/js/lenis.min.js');await asset(B+'/wp-content/themes/goldfactor/assets/fonts/assistant-latin-wght-normal.woff2');
fs.writeFileSync(O+'/preview.js',`/* Preview only: what the static copy can't do for real. */
{
const say=t=>{let p=document.querySelector('.pv');if(!p){p=document.createElement('p');p.className='pv';p.setAttribute('role','status');p.style.cssText='position:fixed;z-index:99;inset-inline:16px;bottom:90px;margin:auto;max-width:560px;padding:16px 22px;background:#23202B;color:#fff;border:2px solid #E0BC78;border-radius:6px;text-align:center;font-weight:700';document.body.append(p)}p.textContent=t;p.hidden=false;clearTimeout(say.t);say.t=setTimeout(()=>p.hidden=true,3500)};
addEventListener('click',e=>{const a=e.target.closest('a');if(!a)return;
 if(a.hasAttribute('data-off')){e.preventDefault();e.stopImmediatePropagation();say('העמוד הזה עוד לא חלק מהתצוגה המקדימה')}},true);
addEventListener('submit',e=>{e.preventDefault();e.stopImmediatePropagation();const f=e.target;
 if(f.matches('.lead-form'))return say('בתצוגה המקדימה הטופס לא שולח פרטים');
 const d=new FormData(f),c=d.get('care')||'',a=[...d.getAll('area'),...d.getAll('area[]')].filter(Boolean);
 location.href=!c&&!a.length?'rating.html':!a.length?c+'.html':!a.includes('center')?'empty.html':c?'center-'+c+'.html':'center.html'},true);
}
`);
console.log(Object.keys(P).length,'pages',Object.keys(files).length,'files');})();
