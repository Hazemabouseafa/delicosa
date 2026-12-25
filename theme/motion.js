(()=>{
const refs=new Map()
const $=s=>{if(!refs.has(s))refs.set(s,document.querySelector(s));return refs.get(s)},all=s=>[...document.querySelectorAll(s)],C=x=>Math.min(1,Math.max(0,x)),S=x=>C(x)**2*(3-2*C(x)),reduce=window.deliMotion.reduce||matchMedia('(prefers-reduced-motion:reduce)').matches
const canvas=$('#dust'),ctx=canvas.getContext('2d'),main=$('main')
let ar=document.documentElement.lang==="ar",t=0,w,h,seed=75
const rnd=()=>((seed=seed*16807%2147483647)/2147483647)
const touch=matchMedia('(pointer:coarse)').matches
const flakes=Array.from({length:touch?42:90},()=>[rnd(),rnd(),rnd(),rnd()*6.28])
function resize(){if(w===main.clientWidth&&h===main.clientHeight)return false;w=main.clientWidth;h=main.clientHeight;let d=Math.min(devicePixelRatio,touch?1.15:1.6);canvas.width=w*d;canvas.height=h*d;ctx.setTransform(d,0,0,d,0,0);return true}
resize()
function particles(p){
ctx.clearRect(0,0,w,h)
if((reduce&&p>=5.97)||p>=16.06)return
const snow=1-S((p-.3)/.9),burst=p>14?C((p-15.04)/1.02):p>8?C((p-12.04)/.91):C((p-2.02)/1.02),choc=S((p-10.4)/.6)*(1-S((p-12.45)/.6))
for(let [a,b,c,q] of flakes){
let x,y,r
if(snow){x=(a+Math.sin(q+p)*.07)*w;y=((b+p*c*.5)%1)*h;r=1+c**4*8;ctx.fillStyle='#fff';ctx.globalAlpha=snow*(.25+.65*b)}
else if(burst>0&&burst<1){x=w*(.5+Math.cos(q)*(.1+.64*c)*burst);y=h*(.5+Math.sin(q)*(.25+.7*b)*burst+.42*burst**2);r=1+a*6;ctx.globalAlpha=Math.sin(Math.PI*burst);ctx.fillStyle=a>.4?'#dc8838':'#833908'}
else if(choc&&c>.81){x=w*(.5+Math.sin(q+p)*(.28+.23*b));y=h*(.48+Math.cos(q+p)*(.1+.36*a));r=3+b**3*15;ctx.fillStyle='#482113';ctx.globalAlpha=choc}
else continue
if((p>=6&&(y>h*.72||y<h*.22||Math.abs(x-w*.5)<w*.18))||(snow&&y>h*.72)||(choc&&y<h*.29)||(y>h*.7&&touch))continue;ctx.beginPath();ctx.ellipse(x,y,r,snow?r:r*.58,q+p*3,0,7);ctx.fill()
}
if(p>2&&p<3.3){for(let j=-2;j<=2;j++){ctx.beginPath();ctx.lineWidth=w*.009;ctx.strokeStyle='#fff';ctx.globalAlpha=.4*Math.sin(Math.PI*(p-2)/1.3);let x=w*(.5+j*.04);ctx.moveTo(x,h*.56);ctx.bezierCurveTo(x+60*Math.sin(j+p*6),h*.43,x-40,h*.37,x+10,h*.26);ctx.stroke()}}
ctx.globalAlpha=1
}
const previous=new WeakMap()
const torn=all('#torn img'),items=all('.item'),tabs=all('#tabs button'),lids=all('.lid'),balls=all('.ball'),halves=all('#halves img')
// Give each category a full scroll interval, keeping the intro and box animation timings.
const extra=(items.length-3)*1.1,total=17.4+extra
const stops=items.map((_,i)=>3.55+i*1.1)
const steps=[0,1.65,2.65,...stops,...[6.95,8,9.1,10,10.65,11.2,11.9,12.7,13.95,14.95,15.95,17.4].map(v=>v+extra)]
$('#story').style.height=(535+(extra+7.4)*45)+'svh'
const strip=$('#tabs')
function centerTab(i){
 const button=tabs[i]
 if(!button)return
 strip.scrollLeft+=(button.getBoundingClientRect().left+button.offsetWidth/2)-(strip.getBoundingClientRect().left+strip.clientWidth/2)
}
let was=-1,active=-1,lastSlide=-1,float
function inert(el,v){if(el.inert!==v)el.inert=v}
function fx(el,o,tr=''){
 if(typeof el==='string')el=$(el)
 if(o<=0&&previous.get(el)===0)return
 previous.set(el,o)
 el.style.opacity=C(o);el.style.visibility=o<=0?'hidden':'visible';el.style.transform=tr
}
const preloadGroups=[
 {at:.15,root:$('#shop')},
 {at:3,root:$('#retail')}
]
function prepareScenes(p){
 while(preloadGroups.length&&p>=preloadGroups[0].at){
  const {root}=preloadGroups.shift()
  for(const img of root.querySelectorAll('img[data-src]')){
   if(img.dataset.srcset)img.srcset=img.dataset.srcset
   img.src=img.dataset.src
  }
  if(root.id==='retail'){
   document.body.classList.add('retail-ready')
   $('.oFill').style.backgroundImage='url("'+balls[0].dataset.src+'")'
  }
 }
}
// All retail positions are a function of the playhead, including on reverse scroll.
const linkVerbs=all('.oVerb')
const boxes=all('.oBox'),bags=all('.oBag'),links=all('.oLink')
const portrait=matchMedia('(max-aspect-ratio:9/10)')
const chips=Array.from({length:reduce?0:touch?9:16},(_,i)=>{
 const el=document.createElement('i')
 $('#oChips').appendChild(el)
 return {el,angle:i*2.4,radius:.29+rnd()*.21,size:.17+rnd()*.49,depth:rnd()}
})
const mix=(a,b,k)=>a+(b-a)*k
function pose(el,opacity,x,y,scale,angle=0,turn=0){
 fx(el,opacity,'translate3d('+x+'px,'+y+'px,0) perspective(1100px) rotateY('+turn+'deg) rotate('+angle+'deg) scale('+scale+')')
}
function renderRetail(p,E){
 const narrow=portrait.matches
 const reveal=E(6.05,6.83),split=E(7.07,7.94),isolate=E(8.14,9.02)
 const enterBox=E(9.22,9.96),open=E(10.08,10.78),fly=E(10.49,11.23)
 const baked=E(11.26,11.84),crack=E(12.01,12.38)
 const purple=p>=13.35,fan=E(14.04,14.92),snack=E(15.04,15.81),finish=E(16.08,17.2)
 const unit=narrow?w:Math.min(w,h*1.85)
 const spread=split*(1-isolate)
 const half=purple?1-.5*finish:.5*spread
 fx('#oPurple',half?1:0,'translateX('+(1-half)*100+'%)')
 fx('.oOrbit',.8,'scale('+(.65+reveal*.32+Math.sin(p*1.45)*.09)+')')
 const logoLift=narrow?.31:.35*isolate
 const logoScale=1-(narrow?.41:.53)*split-.13*isolate
 pose('#brand',reveal,0,-h*logoLift*split,Math.max(.04,reveal)*mix(logoScale,narrow?.57:.52,finish),-10*(1-reveal))
 const ambient=(1-E(12.87,13.21)+E(13.54,13.9))*reveal*(1-.64*split)
 fx('#oChips',ambient)
 if(ambient>0)for(const {el,angle,radius,size,depth} of chips){
  const theta=angle+p*(.12+depth*.09)
  const x=Math.cos(theta)*w*radius,y=Math.sin(theta)*h*radius
  pose(el,.9,x,y,size*Math.min(w/850,h/620,1.2),theta*110,Math.sin(theta)*40)
 }
 const titleY=-h*(narrow?.195:.205)
 const headingOut=E(9.38,9.95)
 pose('#oDough',isolate*(1-headingOut),0,titleY+(1-isolate)*45,.86+.14*isolate)
 pose('#oProtein',purple?1-finish:0,0,titleY-finish*35,.91+.09*E(13.4,13.95))
 // Render the same photographed packs throughout the split, solo and family poses.
 for(const [i,box] of boxes.entries()){
  const k=i-1.5, row=Math.floor(i/2),col=i%2
  const birth=i===1?E(7.06,7.92):E(8.12+i*.045,8.78+i*.045)
  const leave=E(9.13+.065*i,9.65+.065*i)
  const appear=E(16.08+.07*i,16.92+.07*i)
  const visible=purple?appear:birth*(1-leave)
  if(!visible){fx(box,0);continue}
  const f=purple?appear:birth
  const gridX=narrow?(col-.5)*w*.215:(col-.5)*unit*.2
  const gridY=(row-.5)*(narrow?Math.min(w*.24,h*.17):unit*.154)
  const startX=purple?-unit*.245+gridX:-unit*(narrow?.245:.279)
  const startY=purple?gridY-h*.022:0
  const soloX=narrow?(col-.5)*w*.44:k*unit*.228
  const soloY=narrow?(row-.5)*Math.min(w*.36,h*.21)+h*.055:h*.04+Math.abs(k)*unit*.032
  const x=purple?startX:mix(startX,soloX,isolate)
  const y=purple?startY:mix(startY,soloY,isolate)
  const boxWidth=mix(unit*(purple?(narrow?.208:.174):(narrow?.429:.321)),unit*(narrow?.395:.208),purple?0:isolate)
  const nominal=[223,282,256,290][i]
  pose(box,visible,x*f*(1-(purple?0:leave)),y*f-(1-f)*(i===1&&!purple?0:h*.19),
   boxWidth/nominal*f*(purple?1:1-.43*leave),k*5+(1-f)*35,18*(1-f)+k*4)
 }
 const bagOrder=[-.5,-1.5,.5,1.5]
 for(const [i,bag] of bags.entries()){
  const k=bagOrder[i],col=i%2,row=Math.floor(i/2)
  const rise=E(7.1+i*.055,7.78+i*.05)
  const show=i===0?1:E(14.06+i*.065,14.67+i*.07)
  const visible=purple?show:i===0?rise*(1-isolate):0
  if(!visible){fx(bag,0);continue}
  const splitX=unit*.245+(col-.5)*unit*(narrow?.196:.162)
  const splitY=(row-.5)*unit*(narrow?.225:.152)-h*.022
  const small=unit*(narrow?.19:.134)
  if(!purple){
   pose(bag,visible,unit*(narrow?.245:.279)*rise+w*.55*isolate,0,Math.min(w*.38,h*.409)/338*rise,8+23*(1-rise),-28*(1-rise))
   continue
  }
  const single=Math.min(w*.54,h*.36)
  const panelW=Math.min(unit*(narrow?.228:.196),h*.292)
  const fanX=unit*(narrow?.207:.189)*k*(1+.11*snack)
  const fanY=h*(.04+.035*Math.abs(k)-.092*snack)
  const center=E(13.36,14)
  const x=mix(fanX*fan*show,splitX,finish)
  const y=mix(mix(h*.045,fanY,fan)+h*.08*(1-center),splitY,finish)
  const size=mix(mix(single,panelW,fan)*(1-.14*snack),small,finish)
  bag.style.zIndex=String(i===0?4:3-i)
  pose(bag,visible,x,y,size/338*(.75+.25*center)*(.45+.55*show),mix(-11*(1-center)+k*fan*10,4*(col-.5),finish),k*fan*-6*(1-finish))
 }
 const boxIn=E(9.38,9.99)
 fx('#camera',boxIn*(1-E(10.91,11.17)),'translateY('+(72*(1-boxIn)+fly*195+open*34)+'%) scale('+(.45+.55*boxIn)+')')
 $('#pack').style.transform='rotateX('+(-32+open*12)+'deg) rotateY('+(-62+84*boxIn-18*open)+'deg) rotateZ('+(-10+10*boxIn)+'deg)'
 lids.forEach((el,i)=>el.style.transform='translateZ(calc(var(--w)*-.195)) rotateX('+(90+open*114)+'deg) translateZ('+(i?.6:0)+'px)')
 fx('#shade',boxIn*(1-fly))
 fx('.oFill',open*(1-fly),'translateY(25%) rotateX(90deg)')
 balls.forEach((el,i)=>{
  const f=E(10.34+.068*i,11.04+.065*i)
  const drift=(i-1)*Math.min(w*.27,h*.315)*(.53+.47*f)
  const arc=(1-f)*h*.07-4*f*(1-f)*h*.21
  const size=i===1?1.24:.72
  pose(el,C(f*4)*(1-baked),drift*(1-baked),arc,(.46+f*(size-.46))*(1+.28*baked),(i-1)*146*f)
 })
 fx('#oHeat',Math.sin(Math.PI*baked)*.8,'scale('+(.3+baked)+')')
 pose('#whole',baked*(1-crack),0,0,.54+.46*baked,35*(1-baked))
 fx('#halves',crack*(1-E(13.32,13.36)))
 halves.forEach((el,i)=>{
  const k=i?1:-1,f=E(12.08,12.73)
  el.style.transform='translateX('+k*(-10+21*f)+'%) rotate('+k*13*f+'deg)'
 })
 const zoom=E(12.81,13.35),out=E(13.35,13.9)
 const cover=zoom*(1-out)
 pose('#oWipe',C(cover*10),(1-zoom)*w*.08-out*w*.38,(1-zoom)*h*.11-out*h*.32,cover**2*Math.hypot(w,h)/44,zoom*112+out*123)
 pose('#oSnack',snack*(1-finish),0,h*.08*(1-snack),.26+.66*snack,36*(1-snack))
 const badge=E(15.3,15.93)
 pose('#oBadge',badge*(1-finish),0,0,.52+.48*badge+.14*Math.sin(badge*Math.PI),-16+24*badge)
 links.forEach((a,i)=>{
  const solo=i?E(15.16,15.75):E(11.39,11.87)*(1-E(12.85,13.14))
  const pair=spread+finish
  const alpha=Math.max(solo,pair)
  const shortLabel=pair>.001||solo===0||finish>.01
  if(linkVerbs[i].hidden!==shortLabel)linkVerbs[i].hidden=shortLabel
  const x=(i?1:-1)*unit*(narrow?.238:.245)*pair
  const y=h*(narrow?.237:.308)
  pose(a,alpha,x,y+24*(1-alpha),.88+.12*alpha)
  inert(a,alpha<.7)
 })
 fx('#replay',finish)
 inert($('#replay'),finish<.8)
}
function render(frame){
 const p=frame<=3.55?frame:frame>=5.75+extra?frame-extra:3.55+(frame-3.55)*2.2/Math.max(1.1,2.2+extra)
 prepareScenes(p)
 if(float)float.paused(p>=1.26||document.hidden)
 const last=was;was=p;t=frame;let E=(a,b)=>S((p-a)/(b-a)),cold=E(.72,1.26),rise=E(0,1.4),tear=E(1.94,2.24),gap=E(2,2.77),shop=E(2.77,3.44),ret=E(5.97,6.76),dir=ar?-1:1
 $('#meter').style.transform='scaleX('+frame/total+')'

 fx('footer',1-E(.04,.46),'translateY('+100*rise+'%)')
 fx('h1',1-E(.06,.65),'translate(-50%,-50%) scale('+(1+rise)+')')
 fx('#stamp',1-E(.05,.68),'rotate('+(12+rise*340)+'deg)')
 fx('#heat',E(.27,1.4))
 fx('#bun',1-cold,'translateY('+(-24*rise)+'%) rotate('+(-12*rise)+'deg) scale('+(1+.67*E(0,.9))+')')
 fx('#bake',cold*(1-tear),'scale('+(1.61-.61*E(.86,1.57))+') rotate('+(-9+18*E(.76,2))+ 'deg)')
 fx('#hot',E(1.16,1.58)*(1-E(2.58,3.01)))
 fx('#break',E(2.18,2.58)*(1-E(2.75,3.06)))
 fx('#torn',tear*(1-shop))
 if(p<=3.45||last<=3.45)for(let [i,el] of torn.entries()){let k=i?1:-1;el.style.transform='translateX('+k*(-8+gap*19+shop*80)+'%) rotate('+k*gap*13+'deg)'}
 inert($('#shop'),p<3.1||p>6.4);inert($('#retail'),p<6.4);fx('#shop',shop*(1-E(6.72,6.8)),'translateY('+(100-100*shop)+'%)')
 const segment=Math.min(items.length-1,Math.max(0,Math.floor((frame-3.55)/1.1)))
 const n=segment+((segment<items.length-1)?S((frame-stops[segment]-.17)/.82):0)
 const selected=ret>.5?items.length:Math.round(n)
 if(active!==selected){
  active=selected
  items.forEach((el,i)=>inert(el,active!==i))
  tabs.forEach((button,i)=>button.setAttribute('aria-pressed',active===i))
  centerTab(active)
 }
 if(lastSlide!==n)items.forEach((el,i)=>{
  const dx=(i-n)*dir,offset=Math.abs(dx)
  el.style.visibility=offset>=1?'hidden':'inherit'
  if(offset>=1)return
  el.style.transform='translateX('+100*dx+'%)'
  el.querySelector('h2').style.transform='translateX('+dx*32+'%)'
  const tilt=el.dataset.scene==='ready-meals'?8:el.dataset.scene==='salads'?15:36
  el.querySelector('img').style.transform='translate('+dx*65+'%,'+offset*12+'%) rotate('+dx*tilt+'deg) scale('+(1-.24*offset)+')'
 })
 lastSlide=n
 $('#tabs').style.pointerEvents=p>3.1&&p<6.4?'auto':'none'
 fx('#retail',ret>0?1:0);$('#retail').style.clipPath='circle('+ret*150+'% at 50% 100%)'
 if(last<0||p>=5.96||last>=5.96)renderRetail(p,E)
 fx('#next',E(.36,.8)*(1-E(16.75,17.26)))
 $('#next').style.color=(p>3.18&&p<6.34)||(p>13.35&&p<16.8)||(!ar&&p>7.6&&p<8.46)?'white':p<3.18?'#0861ad':'#592d16'
 particles(p)
}
function distance(){return Math.max(1,$('#story').offsetHeight-main.offsetHeight)}
function go(x){prepareScenes(x);scrollTo({top:distance()*x/total,behavior:reduce?'instant':'smooth'})}
if(reduce)$('#story').style.height=(535+(extra+7.4)*30)+'svh'
$('#explore').onclick=e=>{e.preventDefault();go(1.65)}
all('#tabs button').forEach((b,i)=>b.onclick=()=>go(steps[i+3]))
$('#next').onclick=()=>go(steps.find(v=>v>t+.13)||total)
$('#replay').onclick=()=>go(0)

gsap.registerPlugin(ScrollTrigger)
if(touch)ScrollTrigger.config({ignoreMobileResize:true})
let play={frame:0}
gsap.to(play,{frame:total,ease:'none',scrollTrigger:{start:0,end:distance,scrub:reduce||touch?true:.18,snap:reduce?false:{
 snapTo:v=>{
 const phase=v*total
 for(let i=0;i<stops.length-1;i++){
  const delta=phase-stops[i]
  if(delta>.17&&delta<.99)return (delta<.58?stops[i]+.12:stops[i+1]-.05)/total
 }
 // Never leave the visitor on the opaque chocolate transition.
 const retailPhase=phase-extra
 if(retailPhase>12.98&&retailPhase<13.72)return ((retailPhase<13.35?12.78:13.9)+extra)/total
 return v
 },inertia:false,delay:touch?.35:.20,duration:{min:.12,max:.32},ease:'power2.out'
},invalidateOnRefresh:true},onUpdate:()=>render(reduce?steps.reduce((a,b)=>Math.abs(a-play.frame)<Math.abs(b-play.frame)?a:b):play.frame)})
addEventListener('resize',()=>{if(resize()){render(t);centerTab(active)}})
render(play.frame)
document.addEventListener('visibilitychange',()=>float?.paused(document.hidden||t>=1.26))
if(!reduce)float=gsap.to('#bun img',{yPercent:-3,rotation:1.5,duration:2.6,yoyo:true,repeat:-1,ease:'sine.inOut'})
})()

;(()=>{
 const section=document.querySelector('#partnerStrip')
 if(!section||window.deliMotion.reduce||!window.gsap)return
 const view=section.querySelector('.stripWindow'),track=view.firstElementChild,set=track.firstElementChild
 const button=section.querySelector('button'),pauseLabel=button.getAttribute('aria-label')
 const rtl=getComputedStyle(view).direction==='rtl'
 gsap.matchMedia().add('(prefers-reduced-motion: no-preference)',()=>{
  if(set.children.length<2)return
  view.classList.add('running')
  button.hidden=false
  let loop,width=0,visible=false,paused=false,hover=false,timer,active
  const sync=()=>{
   if(!loop)return
   const stop=paused||hover||!!active
   loop.paused(!visible||document.hidden)
   gsap.to(loop,{timeScale:stop?0:1,duration:stop?.25:.65,ease:'power2.out',overwrite:true})
  }
  function layout(){
   const size=set.getBoundingClientRect().width
   if(!size)return
   const count=Math.ceil(view.clientWidth/size)+1
   while(track.children.length>count)track.lastElementChild.remove()
   while(track.children.length<count){
    const copy=set.cloneNode(true)
    copy.setAttribute('aria-hidden','true')
    copy.querySelector('.active')?.classList.remove('active')
    track.append(copy)
   }
   if(size===width)return
   width=size
   const progress=loop?.progress()||0
   if(loop){gsap.killTweensOf(loop);loop.kill()}
   loop=gsap.fromTo(track,{x:0},{x:rtl?size:-size,duration:size/(innerWidth<700?32:46),repeat:-1,ease:'none',paused:true})
   loop.progress(progress)
   sync()
  }
  const resize=new ResizeObserver(layout)
  resize.observe(view);resize.observe(set)
  const watch=new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;sync()})
  watch.observe(view)
  const events=new AbortController(),opts={signal:events.signal}
  document.addEventListener('visibilitychange',sync,opts)
  track.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse'){hover=true;sync()}},opts)
  track.addEventListener('pointerleave',()=>{hover=false;sync()},opts)
  track.addEventListener('pointerdown',e=>{
   if(e.pointerType==='mouse')return
   clearTimeout(timer)
   active?.classList.remove('active')
   active=e.target.closest('span')
   active?.classList.add('active')
   sync()
   timer=setTimeout(()=>{active?.classList.remove('active');active=null;sync()},1800)
  },opts)
  button.onclick=()=>{
   paused=!paused
   button.setAttribute('aria-pressed',String(paused))
   button.setAttribute('aria-label',paused?button.dataset.play:pauseLabel)
   sync()
  }
  layout()
  return ()=>{
   events.abort();watch.disconnect();resize.disconnect();clearTimeout(timer)
   active?.classList.remove('active')
   if(loop){gsap.killTweensOf(loop);loop.kill()}
   track.replaceChildren(set);track.style.removeProperty('transform')
   view.classList.remove('running');button.hidden=true;button.onclick=null
   button.setAttribute('aria-pressed','false');button.setAttribute('aria-label',pauseLabel)
  }
 })
})()
