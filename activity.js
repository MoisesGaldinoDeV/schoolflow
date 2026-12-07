(()=>{
 const csrf=document.currentScript.dataset.csrf;
 let dirty=false,busy=false,deadline=Date.now()+600000;
 const mark=()=>{dirty=true;};
 for(const event of ['pointermove','pointerdown','keydown','scroll','touchstart','input']) window.addEventListener(event,mark,{passive:true,capture:true});
 async function sync(){
  if(busy)return; busy=true; const touch=dirty;dirty=false;
  try{
   const res=await fetch('index.php?activity=1',{method:'POST',credentials:'same-origin',cache:'no-store',body:new URLSearchParams({csrf,touch:touch?'1':'0'})});
   if(res.status===401||res.status===403){location.replace('index.php');return;}
   if(!res.ok)throw Error('Rede');
   const data=await res.json(); if(!data.active){location.replace('index.php');return;}
   deadline=Date.now()+data.remaining*1000;
  }catch(e){dirty=dirty||touch;}finally{busy=false;}
 }
 setInterval(()=>{if(Date.now()>=deadline)sync();},1000);
 setInterval(sync,15000);
 document.addEventListener('visibilitychange',()=>{if(!document.hidden)sync();});
})();
