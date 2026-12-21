function showToast(message){const el=document.getElementById('toast');if(!el)return;el.textContent=message;el.classList.add('show');clearTimeout(window.toastTimer);window.toastTimer=setTimeout(()=>el.classList.remove('show'),2600)}
/* ---- Sidebar (drawer di <1024px). Elemen dicari ulang setiap dipakai karena topbar
   bisa diganti oleh navigasi tanpa reload (eco-nav.js). ---- */
function ecoSetSidebar(open){
 const side=document.getElementById('sidebar'),backdrop=document.getElementById('sidebarBackdrop'),menu=document.getElementById('mobileMenu');
 if(!side)return;
 side.classList.toggle('open',open);
 if(backdrop){backdrop.classList.toggle('open',open);backdrop.setAttribute('aria-hidden',open?'false':'true');}
 document.body.classList.toggle('sidebar-open',open);
 if(menu)menu.setAttribute('aria-expanded',open?'true':'false');
}
/* Dipasang sekali: sidebar, backdrop & listener global tidak ikut diganti saat navigasi. */
function ecoInitShell(){
 if(window.__ecoShellReady)return;window.__ecoShellReady=true;
 const side=document.getElementById('sidebar'),backdrop=document.getElementById('sidebarBackdrop'),closeBtn=document.getElementById('sidebarClose');
 if(closeBtn)closeBtn.addEventListener('click',()=>ecoSetSidebar(false));
 if(backdrop)backdrop.addEventListener('click',()=>ecoSetSidebar(false));
 if(side)side.querySelectorAll('.side-nav a').forEach(a=>a.addEventListener('click',()=>{if(window.innerWidth<1024)ecoSetSidebar(false);}));
 document.addEventListener('click',e=>{
  const wrap=document.getElementById('userMenuWrap'),dd=document.getElementById('userDropdown'),btn=document.getElementById('userMenuBtn');
  if(wrap&&dd&&!wrap.contains(e.target)){dd.classList.remove('open');if(btn)btn.setAttribute('aria-expanded','false');}
 });
 document.addEventListener('keydown',e=>{
  if(e.key!=='Escape')return;
  const s=document.getElementById('sidebar');
  if(s&&s.classList.contains('open')){ecoSetSidebar(false);const m=document.getElementById('mobileMenu');if(m)m.focus();}
  const dd=document.getElementById('userDropdown'),btn=document.getElementById('userMenuBtn');
  if(dd){dd.classList.remove('open');if(btn)btn.setAttribute('aria-expanded','false');}
 });
 window.addEventListener('resize',()=>{const s=document.getElementById('sidebar');if(window.innerWidth>=1024&&s&&s.classList.contains('open'))ecoSetSidebar(false);});
}
/* Dipasang ulang setiap konten/topbar baru (aman dipanggil berkali-kali). */
function ecoInitPage(){
 const once=(el,key)=>{if(!el||el.dataset[key])return false;el.dataset[key]='1';return true};
 const menu=document.getElementById('mobileMenu');
 if(once(menu,'ecoBound'))menu.addEventListener('click',()=>{const s=document.getElementById('sidebar');ecoSetSidebar(!(s&&s.classList.contains('open')))});
 const btn=document.getElementById('userMenuBtn');
 if(once(btn,'ecoBound'))btn.addEventListener('click',e=>{e.stopPropagation();const dd=document.getElementById('userDropdown');if(!dd)return;const o=dd.classList.toggle('open');btn.setAttribute('aria-expanded',o?'true':'false')});
 document.querySelectorAll('[data-close]').forEach(b=>{if(once(b,'ecoBound'))b.addEventListener('click',()=>closeModal(b.dataset.close))});
 document.querySelectorAll('.modal-backdrop').forEach(m=>{if(once(m,'ecoBound'))m.addEventListener('click',e=>{if(e.target===m)closeModal(m.id)})});
 const label=document.getElementById('todayLabel');if(label)label.textContent=new Intl.DateTimeFormat('id-ID',{day:'numeric',month:'long',year:'numeric'}).format(new Date());
}
document.addEventListener('DOMContentLoaded',()=>{ecoInitShell();ecoInitPage();});
function openModal(id){const el=document.getElementById(id);if(el){el.classList.add('show');el.setAttribute('aria-hidden','false')}}
function closeModal(id){const el=document.getElementById(id);if(el){el.classList.remove('show');el.setAttribute('aria-hidden','true')}}
let wasteChartInstance=null,cashflowChartInstance=null;
function initDashboard(){
 const waste=[{name:'Plastik',value:3250,color:'#269765'},{name:'Kertas',value:1850,color:'#75b88d'},{name:'Kardus',value:1420,color:'#a8cfb5'},{name:'Logam',value:820,color:'#e5b36f'},{name:'Kaca',value:610,color:'#82a9d8'},{name:'Organik',value:500,color:'#b8a5e3'}];
 const legend=document.getElementById('wasteLegend');if(legend)legend.innerHTML=waste.map(x=>`<div class="legend-item"><i class="dot" style="background:${x.color}"></i>${x.name}<b>${x.value.toLocaleString('id-ID')}</b></div>`).join('');
 const wc=document.getElementById('wasteChart');if(wc&&window.Chart){wasteChartInstance=new Chart(wc,{type:'doughnut',data:{labels:waste.map(x=>x.name),datasets:[{data:waste.map(x=>x.value),backgroundColor:waste.map(x=>x.color),borderWidth:0,hoverOffset:5}]},options:{responsive:true,maintainAspectRatio:false,cutout:'76%',plugins:{legend:{display:false},tooltip:{callbacks:{label:c=>`${c.label}: ${c.raw.toLocaleString('id-ID')} kg`}}}}})}
 const cc=document.getElementById('cashflowChart');if(cc&&window.Chart){cashflowChartInstance=new Chart(cc,{type:'bar',data:{labels:['Jun','Jul','Agu','Sep','Okt','Nov'],datasets:[{label:'Setoran',data:[5.2,6.1,6.8,7.2,8.1,9.4],backgroundColor:'#29966a',borderRadius:5,barThickness:13},{label:'Penarikan',data:[2.3,2.8,3.1,3.4,3.2,3.8],backgroundColor:'#e8b27b',borderRadius:5,barThickness:13}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{color:'#9ba69f',font:{size:12}},border:{display:false}},y:{grid:{color:'#f0f3f1'},ticks:{color:'#a1aaa5',font:{size:12},callback:v=>v+' jt'},border:{display:false}}}}})}
 const filter=document.getElementById('periodFilter');if(filter)filter.addEventListener('change',()=>updateDashboard(filter.value));const apply=document.getElementById('applyDate');if(apply)apply.addEventListener('click',()=>{const a=document.getElementById('startDate').value,b=document.getElementById('endDate').value;if(!a||!b||a>b){showToast('Pilih rentang tanggal yang valid');return}showToast('Filter rentang '+a+' sampai '+b+' diterapkan');updateDashboard('custom')});
}
function updateDashboard(period){const d={today:['320','48','Rp 1,8jt','Rp 750rb','Rp 1,05jt'],week:['1.920','286','Rp 9,6jt','Rp 4,1jt','Rp 5,5jt'],month:['8.450','1.284','Rp 42,8jt','Rp 18,6jt','Rp 24,2jt'],year:['74.820','10.940','Rp 368,5jt','Rp 164,2jt','Rp 204,3jt'],custom:['2.140','318','Rp 11,2jt','Rp 5,3jt','Rp 5,9jt']}[period]||['8.450','1.284','Rp 42,8jt','Rp 18,6jt','Rp 24,2jt'];['totalWaste','totalDeposits','depositValue','withdrawValue','netBalance'].forEach((id,i)=>{const e=document.getElementById(id);if(e)e.innerHTML=i===0?d[i]+' <small>kg</small>':i===1?d[i]+' <small>transaksi</small>':d[i]});const cd=document.getElementById('chartDeposit'),cw=document.getElementById('chartWithdraw');if(cd)cd.textContent=d[2].replace('jt',' jt');if(cw)cw.textContent=d[3].replace('jt',' jt');showToast('Dashboard diperbarui sesuai periode')}

let users=[
{id:1,name:'Hasbi Muhammad',email:'hasbi@ecobank.test',role:'Admin',joined:'12 Jan 2026',status:'Aktif'},
{id:2,name:'Aisyah Khairunnisa',email:'aisyah@ecobank.test',role:'Admin',joined:'14 Jan 2026',status:'Aktif'},
{id:3,name:'Muhammad Dhafin',email:'dhafin@ecobank.test',role:'Petugas',joined:'18 Jan 2026',status:'Aktif'},
{id:4,name:'Naila Zahra',email:'naila@ecobank.test',role:'Petugas',joined:'20 Jan 2026',status:'Aktif'},
{id:5,name:'Andi Pratama',email:'andi@email.test',role:'Nasabah',joined:'02 Feb 2026',status:'Aktif'},
{id:6,name:'Siti Rahma',email:'siti@email.test',role:'Nasabah',joined:'05 Feb 2026',status:'Aktif'},
{id:7,name:'Budi Permana',email:'budi@email.test',role:'Nasabah',joined:'11 Feb 2026',status:'Aktif'},
{id:8,name:'Dewi Wulandari',email:'dewi@email.test',role:'Nasabah',joined:'15 Feb 2026',status:'Aktif'},
{id:9,name:'Rizky Firmansyah',email:'rizky@email.test',role:'Nasabah',joined:'21 Feb 2026',status:'Nonaktif'},
{id:10,name:'Putri Amelia',email:'putri@email.test',role:'Nasabah',joined:'24 Feb 2026',status:'Aktif'}
];let pendingStatusId=null;
function initUsers(){const body=document.getElementById('userTableBody');if(!body)return;renderUsers();['userSearch','roleFilter','statusFilter'].forEach(id=>document.getElementById(id).addEventListener(id==='userSearch'?'input':'change',renderUsers));document.getElementById('addUserBtn').addEventListener('click',()=>openUserForm());document.getElementById('userForm').addEventListener('submit',saveUser);document.getElementById('confirmAction').addEventListener('click',applyStatusChange)}
function initials(name){return name.split(' ').slice(0,2).map(x=>x[0]).join('').toUpperCase()}
function renderUsers(){
  const body=document.getElementById('userTableBody');
  if(!body)return;
  const q=document.getElementById('userSearch').value.toLowerCase(),role=document.getElementById('roleFilter').value,status=document.getElementById('statusFilter').value;
  const list=users.filter(u=>(u.name.toLowerCase().includes(q)||u.email.toLowerCase().includes(q))&&(!role||u.role===role)&&(!status||u.status===status));
  body.innerHTML=list.map(u=>{
    const isAktif=u.status==='Aktif';
    const statusBtnClass=isAktif?'status-deactivate':'status-activate';
    const statusText=isAktif?'Nonaktifkan':'Aktifkan';
    const statusBadge=isAktif
      ? `<span class="status-badge-modern active"><span class="badge-dot green"></span><span>Aktif</span></span>`
      : `<span class="status-badge-modern inactive"><span class="badge-dot red"></span><span>Nonaktif</span></span>`;
    const statusIcon=isAktif
      ? `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>`
      : `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`;
    return `<tr>
      <td>
        <div class="table-person">
          <div class="avatar">${initials(u.name)}</div>
          <div><strong>${escapeHtml(u.name)}</strong><small>${escapeHtml(u.email)}</small></div>
        </div>
      </td>
      <td><span class="role-badge role-${u.role.toLowerCase()}">${u.role}</span></td>
      <td>${u.joined}</td>
      <td>${statusBadge}</td>
      <td>
        <div class="action-group">
          <button class="act-btn view" onclick="viewUser(${u.id})" title="Lihat Detail">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            <span>Detail</span>
          </button>
          <button class="act-btn edit" onclick="editUser(${u.id})" title="Ubah Akun">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
            <span>Edit</span>
          </button>
          <button class="act-btn ${statusBtnClass}" onclick="askStatusChange(${u.id})" title="${statusText} Akun">
            ${statusIcon}
            <span>${statusText}</span>
          </button>
        </div>
      </td>
    </tr>`;
  }).join('')||'<tr><td colspan="5" style="text-align:center;padding:30px;color:#9aa49f">Pengguna tidak ditemukan.</td></tr>';
  document.getElementById('userCountLabel').textContent=`Menampilkan ${list.length} dari ${users.length} pengguna`;
  document.getElementById('countAll').textContent=users.length;
  document.getElementById('countActive').textContent=users.filter(u=>u.status==='Aktif').length;
  document.getElementById('countInactive').textContent=users.filter(u=>u.status==='Nonaktif').length;
  document.getElementById('countAdmin').textContent=users.filter(u=>u.role==='Admin').length;
}
function viewUser(id){
  const u=users.find(x=>x.id===id);
  if(!u)return;
  const av=document.getElementById('detailAvatar');if(av)av.textContent=initials(u.name);
  const nm=document.getElementById('detailName');if(nm)nm.textContent=u.name;
  const em=document.getElementById('detailEmail');if(em)em.textContent=u.email;
  const rl=document.getElementById('detailRole');if(rl){rl.textContent=u.role;rl.className='role-badge role-'+u.role.toLowerCase();}
  const st=document.getElementById('detailStatus');if(st){
    st.innerHTML = u.status === 'Aktif'
      ? '<span class="status-badge-modern active"><span class="badge-dot green"></span><span>Aktif</span></span>'
      : '<span class="status-badge-modern inactive"><span class="badge-dot red"></span><span>Nonaktif</span></span>';
  }
  const jn=document.getElementById('detailJoined');if(jn)jn.textContent=u.joined||'-';
  const eb=document.getElementById('detailEditBtn');if(eb)eb.onclick=()=>{closeModal('userDetailModal');editUser(u.id);};
  openModal('userDetailModal');
}
function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function openUserForm(user=null){document.getElementById('userForm').reset();document.getElementById('editUserId').value=user?user.id:'';document.getElementById('modalTitle').textContent=user?'Edit pengguna':'Tambah pengguna';document.getElementById('userName').value=user?.name||'';document.getElementById('userEmail').value=user?.email||'';document.getElementById('userRole').value=user?.role||'Nasabah';document.getElementById('userStatus').value=user?.status||'Aktif';const editing=!!user;document.getElementById('passwordField').style.display=editing?'none':'flex';document.getElementById('confirmField').style.display=editing?'none':'flex';document.getElementById('userPassword').required=!editing;document.getElementById('userConfirm').required=!editing;openModal('userModal')}
function editUser(id){const u=users.find(x=>x.id===id);if(u)openUserForm(u)}
function saveUser(e){e.preventDefault();const id=document.getElementById('editUserId').value,name=document.getElementById('userName').value.trim(),email=document.getElementById('userEmail').value.trim().toLowerCase(),role=document.getElementById('userRole').value,status=document.getElementById('userStatus').value,pass=document.getElementById('userPassword').value,confirm=document.getElementById('userConfirm').value;const duplicate=users.some(u=>u.email.toLowerCase()===email&&String(u.id)!==id);if(duplicate){showToast('Email sudah digunakan oleh akun lain');return}if(!id&&(pass.length<6||pass!==confirm)){showToast(pass.length<6?'Password minimal 6 karakter':'Konfirmasi password tidak sama');return}if(id){const u=users.find(x=>x.id===Number(id));Object.assign(u,{name,email,role,status});showToast('Data pengguna berhasil diperbarui')}else{users.unshift({id:Math.max(...users.map(x=>x.id))+1,name,email,role,status,joined:new Intl.DateTimeFormat('id-ID',{day:'2-digit',month:'short',year:'numeric'}).format(new Date())});showToast('Pengguna baru berhasil ditambahkan')}closeModal('userModal');renderUsers()}
function askStatusChange(id){pendingStatusId=id;const u=users.find(x=>x.id===id),deactivate=u.status==='Aktif';document.getElementById('confirmTitle').textContent=deactivate?'Nonaktifkan akun?':'Aktifkan akun?';document.getElementById('confirmText').textContent=deactivate?`Akun ${u.name} akan dinonaktifkan dan tidak dapat login.`:`Akun ${u.name} akan diaktifkan kembali.`;document.getElementById('confirmAction').textContent=deactivate?'Ya, nonaktifkan':'Ya, aktifkan';document.getElementById('confirmAction').className='btn '+(deactivate?'btn-danger':'btn-primary');openModal('confirmModal')}
function applyStatusChange(){const u=users.find(x=>x.id===pendingStatusId);if(u){u.status=u.status==='Aktif'?'Nonaktif':'Aktif';showToast(`Status akun ${u.name} diubah menjadi ${u.status}`);renderUsers()}closeModal('confirmModal')}
