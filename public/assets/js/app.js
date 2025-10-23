
document.addEventListener('DOMContentLoaded',()=>{
  const forms = document.querySelectorAll('form');
  forms.forEach(f=>f.addEventListener('submit', e=>{
    const btn = f.querySelector('button[type="submit"]'); if(btn){ btn.disabled=true; setTimeout(()=>btn.disabled=false, 1500); }
  }));
});
