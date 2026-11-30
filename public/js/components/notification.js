function updateBadge(){let n=low().length,b=document.getElementById('badge');b.textContent=n;b.style.display=n?'flex':'none'}
function showNotif(){let l=low();if(!l.length||page!=='dashboard')return;document.getElementById('notifTitle').textContent=l.length+' barang stok menipis';document.getElementById('notifText').textContent=l.map(x=>x.name).join(', ')+' perlu segera di-restock.';document.getElementById('notifcard').classList.add('show')}
function closeNotif(){document.getElementById('notifcard').classList.remove('show')}
function goLow(){closeNotif();go('dashboard');setTimeout(()=>{let el=document.getElementById('lowPanel');if(el){el.scrollIntoView({behavior:'smooth',block:'center'});el.classList.remove('flash');void el.offsetWidth;el.classList.add('flash')}},50)}
