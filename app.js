// app.js - utilidades
function showMsg(id, txt){ const el = document.getElementById(id); if(!el) return alert(txt); el.textContent = txt; setTimeout(()=>{ if(el.textContent===txt) el.textContent=''; },3000); }
function escapeHtml(str){ if(!str) return ''; return String(str).replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s])); }
