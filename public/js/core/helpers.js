const CFG=window.GLAM_CONFIG||{};const LOGO=CFG.LOGO||'/assets/logo.png';document.querySelectorAll('.logoimg').forEach(i=>i.src=LOGO);document.getElementById('favicon').href=LOGO;
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const D0=()=>new Date().toLocaleDateString('sv-SE');
const code=x=>x.id;   // ID barang sudah berbentuk BRG-001 (dibuat server, tanpa auto increment)
const rup=(n)=>Number(n).toLocaleString('id-ID');
const today=()=>new Date().toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
document.getElementById('dateText').textContent=today();
function toast(t,ms=2600){let el=document.getElementById('toast');el.textContent=t;el.style.display='block';clearTimeout(toast.h);toast.h=setTimeout(()=>el.style.display='none',ms)}
