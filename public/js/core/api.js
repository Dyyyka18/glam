// ---- API Laravel (menggantikan Supabase) ----
async function api(method,url,body){
 try{
  const r=await fetch(CFG.BASE+url,{method,credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':CFG.CSRF},body:body===undefined?undefined:JSON.stringify(body)});
  let d={};try{d=await r.json()}catch(e){}
  if(!r.ok)return{error:{message:d.message||('Terjadi kesalahan (HTTP '+r.status+')')},status:r.status};
  return{data:d,status:r.status}
 }catch(e){return{error:{message:'Tidak dapat terhubung ke server'},status:0}}
}
