(()=>{
 if(!window.gsap)return
 gsap.matchMedia().add('(prefers-reduced-motion:no-preference)',()=>{
  const observer=new IntersectionObserver(entries=>{
   for(const {target,isIntersecting} of entries){
    const motion=animations.get(target)
    if(isIntersecting)motion.play()
    else if(target.closest('.navFly'))motion.pause(0)
    else motion.pause()
   }
  })
  const animations=new Map()
  for(const art of document.querySelectorAll('.featureArt')){
   const get=sel=>art.querySelector(sel)
   const tl=gsap.timeline({paused:true,repeat:-1})
   if(get('.serveLid')){
    const lid=get('.serveLid')
    tl.fromTo(lid,{yPercent:74,rotation:0},{yPercent:0,rotation:-10,duration:1.15,ease:'power3.inOut'})
      .fromTo(get('.serveMeal'),{scale:.84,opacity:0},{scale:1,opacity:1,duration:.68},.36)
      .fromTo(art.querySelectorAll('.serveSteam i'),{yPercent:22,opacity:0},{keyframes:[{opacity:.9,yPercent:-10},{opacity:0,yPercent:-65}],duration:1.9,stagger:.32},.85)
      .to(lid,{yPercent:-3,rotation:-7,duration:1.5,yoyo:true,repeat:1,ease:'sine.inOut'},1.15)
      .to(lid,{yPercent:74,rotation:0,duration:.94,ease:'power2.inOut'},4.15)
      .to(get('.serveMeal'),{opacity:0,scale:.84,duration:.45},4.6)
   }else if(get('.folio')){
    tl.fromTo(get('.turnLeaf'),{rotationY:-6},{rotationY:-174,duration:1.85,ease:'power2.inOut',yoyo:true,repeat:1,repeatDelay:1.4},.48)
      .to(get('.folio'),{yPercent:-4,duration:2.95,repeat:1,yoyo:true,ease:'sine.inOut'},0)
   }else{
    const samples=[...art.querySelectorAll('.rangeSample')]
    const tall=!!art.closest('.navFly')
    const colors=['#ffdc92','#f5c9cd','#cfe6ba','#ffdbaf','#c8e5ff']
    const pose=n=>({xPercent:tall?0:n*61,yPercent:tall?n*72:0,scale:n?(tall?.57:.48):1,rotation:n*12,opacity:Math.abs(n)>1?0:1})
    const item=i=>samples[(i+samples.length)%samples.length]
    for(let i=-1;i<samples.length-1;i++)gsap.set(item(i),{x:0,y:0,...pose(i),zIndex:i===0?2:1})
    samples.forEach((el,i)=>{
     const at=1.55+i*2.55
     tl.set(item(i+2),pose(2),at)
       .set(el,{zIndex:1},at+.37).set(item(i+1),{zIndex:2},at+.37)
       .to(get('.rangeHalo'),{backgroundColor:colors[(i+1)%samples.length],duration:.85},at)
     for(let j=-1;j<=2;j++)tl.to(item(i+j),{...pose(j-1),duration:1,ease:'power3.inOut'},at)
    })
   }
   animations.set(art,tl)
   observer.observe(art)
  }
  return ()=>observer.disconnect()
 })
})()
