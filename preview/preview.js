/* Preview only: what the static copy can't do for real. */
{
const say=t=>{let p=document.querySelector('.pv');if(!p){p=document.createElement('p');p.className='pv';p.setAttribute('role','status');p.style.cssText='position:fixed;z-index:99;inset-inline:16px;bottom:90px;margin:auto;max-width:560px;padding:16px 22px;background:#23202B;color:#fff;border:2px solid #E0BC78;border-radius:6px;text-align:center;font-weight:700';document.body.append(p)}p.textContent=t;p.hidden=false;clearTimeout(say.t);say.t=setTimeout(()=>p.hidden=true,3500)};
addEventListener('click',e=>{const a=e.target.closest('a');if(!a)return;
 if(a.hasAttribute('data-off')){e.preventDefault();e.stopImmediatePropagation();say('העמוד הזה עוד לא חלק מהתצוגה המקדימה')}
 else if(a.dataset.yt)e.stopImmediatePropagation()},true);
addEventListener('submit',e=>{e.preventDefault();e.stopImmediatePropagation();const f=e.target;
 if(f.matches('.lead-form'))return say('בתצוגה המקדימה הטופס לא שולח פרטים');
 const d=new FormData(f),c=d.get('care')||'',a=[...d.getAll('area'),...d.getAll('area[]')].filter(Boolean);
 location.href=!c&&!a.length?'rating.html':!a.length?c+'.html':!a.includes('center')?'empty.html':c?'center-'+c+'.html':'center.html'},true);
}
