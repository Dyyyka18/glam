function go(p){page=p;document.querySelectorAll('.nav button').forEach(b=>b.classList.toggle('active',b.dataset.page===p));document.getElementById('crumb').textContent=({dashboard:'Dashboard',barang:'Master Barang',masuk:'Stok Masuk',keluar:'Stok Keluar',rekap:'Rekap Stok',laporan:'Laporan'})[p];render();document.getElementById('sidebar').classList.remove('open')}
document.querySelectorAll('.nav button').forEach(b=>b.onclick=()=>go(b.dataset.page));
document.getElementById('scrim').onclick=()=>document.getElementById('sidebar').classList.remove('open');
function labelTables(){document.querySelectorAll('#content table').forEach(t=>{const h=[...t.querySelectorAll('thead th')].map(x=>x.textContent.trim());t.querySelectorAll('tbody tr').forEach(tr=>[...tr.children].forEach((td,i)=>{if(!td.classList.contains('empty'))td.setAttribute('data-label',h[i]||'')}))})}
new MutationObserver(labelTables).observe(document.getElementById('content'),{childList:true,subtree:true});
document.getElementById('mobilemenu').onclick=()=>document.getElementById('sidebar').classList.toggle('open');
function render(){updateBadge();let c=document.getElementById('content');if(page==='dashboard')c.innerHTML=dashboard();if(page==='barang')c.innerHTML=barangPage();if(page==='masuk'||page==='keluar')c.innerHTML=txPage(page);if(page==='rekap')c.innerHTML=rekapPage();if(page==='laporan')c.innerHTML=reportPage()}
