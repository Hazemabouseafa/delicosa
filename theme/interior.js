(()=>{
 const page=document.querySelector('.insidePage')
 if(!page||!window.gsap||!window.ScrollTrigger)return
 gsap.registerPlugin(ScrollTrigger)
 const touch=matchMedia('(pointer:coarse)').matches
 if(touch)ScrollTrigger.config({ignoreMobileResize:true})
 const media=gsap.matchMedia()
 media.add('(prefers-reduced-motion:no-preference)',()=>{
  const find=s=>[...page.querySelectorAll(s)]
  const scene=page.querySelector('.foodScene')
  const tl=gsap.timeline({defaults:{ease:'power3.out',duration:.78}})
  function enter(sel,vars,pos=0){
   const nodes=find(sel)
   if(nodes.length)tl.from(nodes,{...vars,clearProps:'transform,opacity,clipPath'},pos)
  }
  enter('.crumb,.kicker',{x:document.dir==='rtl'?24:-24,opacity:0},0)
  enter('.odoChoice',{y:26,opacity:0,stagger:.09},.12)
  enter('h1',{y:34,opacity:0,duration:.8},.045)
  enter('.partnerHead .copy,.intro .copy,.guideTitle .copy,.info .copy,.rfq .copy,.dishLayout .copy',{y:20,opacity:0},.12)
  enter('.showcase,.dishPhoto,.intro .feature',{clipPath:'inset(0% 0% 100% 0% round 40px)',duration:1.05,ease:'power4.out'},0)
  enter('.showcase img,.showcase .packet,.dishPhoto .dish',{scale:1.14,rotation:-3,duration:1.2},0)
  enter('.metrics>div,.variations a',{y:17,opacity:0,stagger:.045},.18)
  enter('.inquiry,.calculator,.filters',{y:18,duration:.65},.08)
  if(touch)tl.timeScale(1.4)
  if(scene){
   enter('.sunDisc',{scale:.5,opacity:0,rotation:-24,duration:1},0)
   enter('.foodScene .piece,.foodScene .packet',{y:54,rotation:-13,opacity:0,stagger:.075,duration:1.05},.04)
   if(!touch&&innerWidth>760&&scene.closest('.guideTitle,.intro.short,.intro:not(:has(.inquiry))'))gsap.to(scene,{yPercent:10,rotation:3,ease:'none',scrollTrigger:{trigger:scene,start:'center 45%',end:'bottom top',scrub:.45}})
  }
  const reveal=(el,i=0)=>gsap.fromTo(el,{y:touch?14:30,opacity:touch?.55:.15},{y:0,opacity:1,duration:touch?.4:.68,delay:i*(touch?.03:.065),ease:'power3.out',overwrite:'auto',clearProps:'opacity,transform'})
  const targets=find('.cards>.product,.guideCards>a,.partnerGrid figure,.guideStory article,.dishLayout li,.specGroup,.answers details,.library [data-match],.guideMore')
  if(targets.length)ScrollTrigger.batch(targets,{start:'top 96%',once:true,interval:.055,batchMax:4,onEnter:els=>els.forEach((el,i)=>{if(!el.hidden)reveal(el,i)})})
  for(const block of find('.specGroup,.guideStory article')){
   const line=document.createElement('div')
   line.className='drawLine';line.setAttribute('aria-hidden','true');block.append(line)
   gsap.fromTo(line,{scaleX:0},{scaleX:1,ease:'none',scrollTrigger:{trigger:block,start:'top 94%',end:'top 47%',scrub:.3}})
  }
  if(!touch)for(const image of find('.guideCards .cover>img')){
   gsap.fromTo(image,{scale:1.08},{scale:1,ease:'none',scrollTrigger:{trigger:image.parentElement,start:'top bottom',end:'center 40%',scrub:.35}})
  }
  const art=page.querySelector('.serviceArt')
  if(art){
   const loop=gsap.timeline({repeat:-1,paused:true,defaults:{ease:'sine.inOut'}})
   switch(page.dataset.page){
    case 'cafes':
     enter('.saucer',{x:40,rotation:25,opacity:0})
     enter('.servicePhoto',{y:40,rotation:-20,opacity:0,stagger:.12})
     loop.to('.latte',{rotation:26,duration:3,yoyo:true,repeat:1},0)
         .to('.servicePhoto',{yPercent:-6,duration:1.5,repeat:3,yoyo:true,rotation:i=>i?-8:4},0)
     break
    case 'hotels':
     enter('.tierStem',{scaleY:0,transformOrigin:'bottom'})
     enter('.tier',{x:i=>i?80:-80,opacity:0,stagger:.15},.12)
     loop.to('.tier img',{yPercent:-9,stagger:.32,duration:1.65,yoyo:true,repeat:1})
     break
    case 'takeaway':
     enter('.carry',{y:50,rotation:15,opacity:0})
     loop.to('.carry',{rotation:10,transformOrigin:'50% 10%',duration:2,repeat:1,yoyo:true},0)
         .to('.carry>img',{yPercent:-18,duration:.7,stagger:.16,repeat:1,yoyo:true,ease:'power2.out'},.9)
     break
    case 'distribution':
     enter('.brandNode',{scale:.55,opacity:0,stagger:.06})
     if(find('.spoke').length){
      loop.to('.spoke b',{left:'95%',duration:1.55,stagger:.34,ease:'none'},0)
          .to('.brandNode img',{scale:1.12,duration:.48,repeat:1,yoyo:true,stagger:.34},1.05)
     }
     break
   }
   ScrollTrigger.create({trigger:art,start:'top bottom',end:'bottom top',animation:loop,toggleActions:'play pause resume pause'})
  }
  const resource=page.querySelector('.guideTitle .resourceArt,.intro .resourceArt')
  if(resource){
   enter('.resourceArt>div,.resourceArt>img',{opacity:0,y:30,stagger:.12})
   const floaters=resource.querySelectorAll('.recipePrint,.catalogBook,.answerCloud i,.seasonBook,.calcKeys span:nth-child(15)')
   if(floaters.length){
    const motion=gsap.to(floaters,{yPercent:page.dataset.page==='faq'?-40:-4,stagger:.22,duration:page.dataset.page==='faq'?.65:2.1,yoyo:true,repeat:-1,ease:'sine.inOut',paused:true,delay:1.25})
    ScrollTrigger.create({trigger:resource,start:'top bottom',end:'bottom top',animation:motion,toggleActions:'play pause resume pause'})
   }
  }
  const gallery=page.querySelector('.aboutGallery')
  if(gallery){
   enter('.aboutGallery>div',{clipPath:'inset(50% 0 round 250px)',stagger:.14,duration:1.2})
   enter('.aboutGallery>img',{scale:.7,opacity:0},.55)
   const drift=gsap.fromTo('.aboutGallery>div img',{scale:1.22,yPercent:i=>i===1?-8:8},{yPercent:i=>i===1?8:-8,duration:6,ease:'sine.inOut',repeat:-1,yoyo:true,paused:true})
   ScrollTrigger.create({trigger:gallery,start:'top bottom',end:'bottom top',animation:drift,toggleActions:'play pause resume pause'})
  }
  const quality=page.querySelector('.qualityLens')
  if(quality){
   const scan=gsap.timeline({paused:true,repeat:-1,repeatDelay:1.8})
   // Counter-translate the enlarged photograph so the lens tracks the same detail.
   function inspect(x,y,duration){
    scan.to('.lensMove',{x,y,duration,ease:'sine.inOut'})
        .to('.lensOffset',{x:-x,y:-y,duration,ease:'sine.inOut'},'<')
   }
   scan.fromTo('.lensCheck',{scale:1},{scale:0,transformOrigin:'center',duration:.3})
   inspect(-147,51,1.8)
   inspect(112,-39,2.8)
   inspect(0,0,1.45)
   scan.to('.lensCheck',{scale:1,duration:.55,ease:'back.out(1.7)'})
   ScrollTrigger.create({trigger:quality,start:'top bottom',end:'bottom top',animation:scan,toggleActions:'play pause resume pause'})
  }
  const contact=page.querySelector('.contactScene')
  if(contact){
   const reply=gsap.timeline({paused:true,repeat:-1,yoyo:true,defaults:{duration:2.3,ease:'sine.inOut'}})
   reply.to('.contactAgent',{y:-14,rotation:-5,transformOrigin:'50% 60%'},0)
        .to('.agentShadow',{scaleX:.75,opacity:.55,transformOrigin:'center'},0)
   ScrollTrigger.create({trigger:contact,start:'top bottom',end:'bottom top',animation:reply,toggleActions:'play pause resume pause'})
  }
  const quote=page.querySelector('.quoteArt')
  if(quote){
   const route=quote.querySelector('path')
   const length=route.getTotalLength(),progress={distance:0}
   const dot=quote.querySelector('.routeDot')
   const delivery=gsap.timeline({paused:true,repeat:-1,repeatDelay:1.2})
   delivery.fromTo('.quoteSheet',{y:72},{y:0,duration:.95,ease:'power3.out'})
    .fromTo('.quoteTick',{strokeDasharray:30,strokeDashoffset:30},{strokeDashoffset:0,duration:.35,stagger:.24},.65)
    .to(progress,{distance:length,duration:2.3,ease:'power1.inOut',onUpdate(){
      const pt=route.getPointAtLength(progress.distance)
      dot.setAttribute('cx',pt.x);dot.setAttribute('cy',pt.y)
    }},1.45)
    .to('.quotePin',{y:-13,duration:.32,yoyo:true,repeat:1,ease:'sine.inOut'},3.4)
    .to('.quoteSheet',{y:72,duration:.95,ease:'power2.inOut'},5)
   ScrollTrigger.create({trigger:quote,start:'top bottom',end:'bottom top',animation:delivery,toggleActions:'play pause resume pause'})
  }
  const wheel=page.querySelector('.orbitWheel')
  if(wheel){
   const cycle=gsap.timeline({repeat:-1,paused:true,defaults:{duration:38,ease:'none'}})
   cycle.to(wheel,{rotation:360},0).to(wheel.children,{rotation:-360},0)
   ScrollTrigger.create({trigger:wheel.parentElement,start:'top bottom',end:'bottom top',animation:cycle,toggleActions:'play pause resume pause'})
  }
  const story=page.querySelector('.storyPhoto img:not(.horecaLogo)')
  if(story&&!touch)gsap.fromTo(story,{scale:1.16,yPercent:-4},{scale:1.09,yPercent:3,ease:'none',scrollTrigger:{trigger:'.guideStory',start:'top bottom',end:'bottom top',scrub:.5}})
  let timer
  function refresh(){clearTimeout(timer);timer=setTimeout(()=>ScrollTrigger.refresh(),130)}
  const events=new AbortController()
  const bind=(el,event,fn)=>el.addEventListener(event,fn,{signal:events.signal})
  for(const el of find('.answers details,.chooser'))bind(el,'toggle',()=>{
   if(el.open)gsap.from(el.querySelectorAll('p,label'),{opacity:.2,y:-5,stagger:.014,duration:.26,clearProps:'opacity,transform'})
   refresh()
  })
  for(const btn of find('.filters [data-filter]'))bind(btn,'click',()=>{
   refresh()
   find('.product:not([hidden])').slice(0,6).forEach(reveal)
  })
  for(const input of find('.filters input,.library input'))bind(input,'input',()=>refresh())
  const output=page.querySelector('output')
  if(output)bind(page.querySelector('.calculator'),'input',()=>gsap.fromTo(output,{scale:.94},{scale:1,duration:.32,overwrite:true}))
  for(const img of find('.showcase img,.showcase .packet')){
   if(!matchMedia('(hover:hover) and (pointer:fine)').matches)break
   const box=img.parentNode
   const moveX=gsap.quickTo(img,'x',{duration:.6,ease:'power3.out'}),moveY=gsap.quickTo(img,'y',{duration:.6,ease:'power3.out'})
   bind(box,'pointermove',ev=>{const r=box.getBoundingClientRect();moveX(((ev.clientX-r.left)/r.width-.5)*16);moveY(((ev.clientY-r.top)/r.height-.5)*14)})
   bind(box,'pointerleave',()=>{moveX(0);moveY(0)})
  }
  return ()=>{events.abort();clearTimeout(timer);find('.drawLine').forEach(line=>line.remove())}
 })
})()
;(()=>{
const views=document.querySelector('.foodViews')
if(views){
 const hero=views.parentElement.querySelector('.showcase img')
 const original=hero.getAttribute('srcset')
 views.addEventListener('click',e=>{
  const button=e.target.closest('button')
  if(!button||button.getAttribute('aria-pressed')==='true')return
  for(const el of views.children)el.setAttribute('aria-pressed',el===button)
  if(button===views.firstElementChild&&original)hero.srcset=original
  else hero.removeAttribute('srcset')
  hero.src=button.querySelector('img').src
  if(!matchMedia('(prefers-reduced-motion: reduce)').matches)hero.animate([{opacity:.4},{opacity:1}],{duration:240})
 })
}

})()
