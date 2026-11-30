// barang: s0=stok_awal, min=stok_minimum, stock=stok_saat_ini | tx: gabungan stok_masuk & stok_keluar
let items=[],tx=[],KATID={},page='dashboard',editing=null,range='semua';
const sum=(id,type)=>tx.filter(t=>t.item===id&&t.type===type).reduce((a,t)=>a+t.qty,0);
const calcS=x=>Math.round((x.s0+sum(x.id,'masuk')-sum(x.id,'keluar'))*100)/100;   // S = S0 + ΣIn − ΣOut
async function loadAll(){
 let r=await api('GET','/api/data');
 if(r.error){if(r.status===401){showLogin();return false}toast('Gagal memuat data: '+r.error.message,5000);return false}
 let k=r.data.kategori,b=r.data.barang,m=r.data.stok_masuk,o=r.data.stok_keluar,kn={};KATID={};k.forEach(r=>{KATID[r.nama_kategori]=r.id_kategori;kn[r.id_kategori]=r.nama_kategori});
 items=b.map(r=>({id:r.id_barang,cat:kn[r.id_kategori],name:r.nama_barang,unit:r.satuan,s0:+r.stok_awal,stock:+r.stok_saat_ini,min:+r.stok_minimum,note:r.keterangan||''}));
 tx=[...m.map(r=>({id:r.id_stok_masuk,type:'masuk',date:r.tanggal,item:r.id_barang,qty:+r.jumlah,supplier:r.supplier||'',note:r.keterangan||''})),...o.map(r=>({id:r.id_stok_keluar,type:'keluar',date:r.tanggal,item:r.id_barang,qty:+r.jumlah,supplier:'',note:r.keterangan||''}))];
 return true}
const low=()=>items.filter(x=>x.stock<=x.min);
