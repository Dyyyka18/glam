function showLogin(){items=[];tx=[];$('password').value='';closeNotif();document.getElementById('login').style.display='flex'}
async function enter(){if(!await loadAll())return;let nm='Pemilik Toko';$('userName').textContent=nm;$('userAvatar').textContent=nm.trim().charAt(0).toUpperCase()||'A';$('login').style.display='none';go('dashboard');setTimeout(showNotif,500)}
document.getElementById('logout').onclick=async e=>{e.preventDefault();await api('POST','/logout');showLogin()};
// Login hanya dengan password (diperiksa di server, lihat GLAM_PASSWORD di .env)
$('loginBtn').onclick=async()=>{let p=$('password').value;if(!p){toast('Password wajib diisi');return}
let r=await api('POST','/login',{password:p});if(r.error){toast(r.status===422?'Password salah':r.error.message,4000);return}$('password').value='';await enter()};
$('password').addEventListener('keydown',e=>{if(e.key==='Enter')$('loginBtn').click()});
