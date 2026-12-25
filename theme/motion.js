(()=>{
const refs=new Map()
const $=s=>{if(!refs.has(s))refs.set(s,document.querySelector(s));return refs.get(s)},all=s=>[...document.querySelectorAll(s)],C=x=>Math.min(1,Math.max(0,x)),S=x=>C(x)**2*(3-2*C(x)),reduce=window.deliMotion[2]||matchMedia('(prefers-reduced-motion:reduce)').matches
const canvas=$('#dust'),ctx=canvas.getContext('2d'),main=$('main')
let ar=document.documentElement.lang==="ar",t=0,w,h,seed=75
const rnd=()=>((seed=seed*16807%2147483647)/2147483647)
const touch=matchMedia('(pointer:coarse)').matches
const flakes=Array.from({length:touch?42:90},()=>[rnd(),rnd(),rnd(),rnd()*6.28])
function resize(){if(w===main.clientWidth&&h===main.clientHeight)return false;w=main.clientWidth;h=main.clientHeight;let d=Math.min(devicePixelRatio,touch?1.15:1.6);canvas.width=w*d;canvas.height=h*d;ctx.setTransform(d,0,0,d,0,0);return true}
resize()
function particles(p){
ctx.clearRect(0,0,w,h)
const snow=1-S((p-.3)/.9),burst=p>8?C((p-9.12)/.88):C((p-2.02)/1.02),choc=S((p-7.33)/.6)*(1-S((p-9.35)/.6))
for(let [a,b,c,q] of flakes){
let x,y,r
if(snow){x=(a+Math.sin(q+p)*.07)*w;y=((b+p*c*.5)%1)*h;r=1+c**4*8;ctx.fillStyle='#fff';ctx.globalAlpha=snow*(.25+.65*b)}
else if(burst>0&&burst<1){x=w*(.5+Math.cos(q)*(.1+.64*c)*burst);y=h*(.5+Math.sin(q)*(.25+.7*b)*burst+.42*burst**2);r=1+a*6;ctx.globalAlpha=Math.sin(Math.PI*burst);ctx.fillStyle=a>.4?'#dc8838':'#833908'}
else if(choc&&c>.69){x=w*(.5+Math.sin(q+p)*(.28+.23*b));y=h*(.48+Math.cos(q+p)*(.1+.36*a));r=3+b**3*15;ctx.fillStyle='#482113';ctx.globalAlpha=choc}
else continue
if((snow&&y>h*.72)||(choc&&y<h*.29)||(y>h*.7&&touch))continue;ctx.beginPath();ctx.ellipse(x,y,r,snow?r:r*.58,q+p*3,0,7);ctx.fill()
}
if(p>2&&p<3.3){for(let j=-2;j<=2;j++){ctx.beginPath();ctx.lineWidth=w*.009;ctx.strokeStyle='#fff';ctx.globalAlpha=.4*Math.sin(Math.PI*(p-2)/1.3);let x=w*(.5+j*.04);ctx.moveTo(x,h*.56);ctx.bezierCurveTo(x+60*Math.sin(j+p*6),h*.43,x-40,h*.37,x+10,h*.26);ctx.stroke()}}
ctx.globalAlpha=1
}
const previous=new WeakMap()
const torn=all('#torn img'),items=all('.item'),tabs=all('#tabs button'),lids=all('.lid'),balls=all('.ball'),halves=all('#halves img')
// Give each category a full scroll interval, keeping the intro and box animation timings.
const extra=(items.length-3)*1.1,total=10+extra
const stops=items.map((_,i)=>3.55+i*1.1)
const steps=[0,1.65,2.65,...stops,...[6.95,7.95,9.05,10].map(v=>v+extra)]
$('#story').style.height=(535+extra*45)+'svh'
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
  if(root.id==='retail')document.body.classList.add('retail-ready')
 }
}
function render(frame){
 const p=frame<=3.55?frame:frame>=5.75+extra?frame-extra:3.55+(frame-3.55)*2.2/Math.max(1.1,2.2+extra)
 prepareScenes(p)
 if(float)float.paused(p>=1.26||document.hidden)
 const last=was;was=p;t=frame;let E=(a,b)=>S((p-a)/(b-a)),cold=E(.72,1.26),rise=E(0,1.4),tear=E(1.94,2.24),gap=E(2,2.77),shop=E(2.77,3.44),ret=E(5.97,6.76),end=E(9.1,9.42),open=E(7,7.8),fly=E(7.38,8.3),baked=E(8.28,8.94),dir=ar?-1:1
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
 fx('#camera',1-E(7.94,8.31),'translateY('+(160*(1-ret)+fly*208+open*40)+'%)')
 if(last<0||p>=5.96||last>=5.96){
 $('#pack').style.transform='rotateX('+(-32+open*12)+'deg) rotateY('+(-62+84*E(6,7)-18*open)+'deg) rotateZ('+(-10+10*open)+'deg)'
 lids.forEach((el,i)=>el.style.transform='translateZ(calc(var(--w)*-.195)) rotateX('+(90+open*114)+'deg) translateZ('+(i?.6:0)+'px)')
 fx('#shade',1-fly)
 balls.forEach((el,i)=>{let f=E(7.43+.09*i,8.2+.07*i);fx(el,f*(1-baked),'translate('+((i-1)*128*f)+'%,'+(60-63*f-52*Math.sin(f*Math.PI))+'%) rotate('+((i-1)*130*f)+'deg) scale('+(.2+f*(i===1?1.47:.8))+')')})
 fx('#whole',baked*(1-end),'scale('+(.44+.56*baked)+') rotate('+(45-45*baked)+'deg)')
 fx('#halves',end);halves.forEach((el,i)=>{let k=i?1:-1,f=E(9.23,9.94);el.style.transform='translateX('+k*(-10+22*f)+'%) rotate('+k*13*f+'deg)'})
 let j=p<7.48?0:p<8.66?1:2
 let txt=window.deliMotion[j===0?0:1]
 if($('#caption a').textContent!==txt)$('#caption a').textContent=txt
 fx('#caption',1-E(7.04,7.32)+E(8.66,8.98))
 fx('#replay',E(9.45,9.87));$('#replay').style.pointerEvents='auto'
 }
 fx('#next',E(.36,.8)*(1-E(9.5,9.96)));$('#next').style.color=p>3.18&&p<6.34?'white':p<3.18?'#0861ad':'#592d16'
 particles(p)
}
function distance(){return Math.max(1,$('#story').offsetHeight-main.offsetHeight)}
function go(x){prepareScenes(x);scrollTo({top:distance()*x/total,behavior:reduce?'instant':'smooth'})}
if(reduce)$('#story').style.height=(535+extra*30)+'svh'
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
 return v
 },inertia:false,delay:touch?.35:.20,duration:{min:.12,max:.32},ease:'power2.out'
},invalidateOnRefresh:true},onUpdate:()=>render(reduce?steps.reduce((a,b)=>Math.abs(a-play.frame)<Math.abs(b-play.frame)?a:b):play.frame)})
addEventListener('resize',()=>{if(resize()){render(t);centerTab(active)}})
render(play.frame)
document.addEventListener('visibilitychange',()=>float?.paused(document.hidden||t>=1.26))
if(!reduce)float=gsap.to('#bun img',{yPercent:-3,rotation:1.5,duration:2.6,yoyo:true,repeat:-1,ease:'sine.inOut'})
})()
