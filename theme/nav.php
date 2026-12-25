<?php defined('ABSPATH')||exit;
$selected_product=is_singular('d_product')?get_queried_object_id():absint($_GET['product']??0);
$swap=durl(get_queried_object_id(),!da());

if(isset($_GET['volume']))$swap=add_query_arg('volume',sanitize_text_field($_GET['volume']),$swap);
if(isset($_GET['details']))$swap=add_query_arg('details',sanitize_key($_GET['details']),$swap);
if(isset($_GET['product']))$swap=add_query_arg('product',$selected_product,$swap);
?>
<header class="dnav" id="globalNav">
<a class="logoLink" href="<?=esc_url(durl('home'))?>"><img src="<?=esc_url(dfile('logo'))?>" alt="Delicosa"></a>
<nav><?php
 $groups=deli_groups();
 $groups['ododo']=[];
 $covers=['products'=>'4','foodservice'=>'nav-foodservice','resources'=>'nav-resources','about'=>'4'];
 $navSet=deli_nav_ids();
 foreach($navSet as $navID){
 $navKey=dm(did($navID),'key');
 if(!$navID||get_post_status(did($navID))!=='publish')continue;
 if(isset($groups[$navKey])){
 $active=($navKey==='ododo'&&in_array($key,['ododo-dry','ododo-dough'],true))||get_queried_object_id()==$navID||(!is_front_page()&&!in_array(get_queried_object_id(),$navSet)&&in_array(get_queried_object_id(),array_map('did',$groups[$navKey])));
 $fly='fly-'.$navKey;?>
 <div class="browse <?=$active?'current':''?>"><?php dlink($navID,'sectionLink',$navKey==='ododo'?'ODODO':'');?><button aria-label="<?=esc_attr(dt($navID).' '.dtr('menu','القائمة'))?>" aria-expanded="false" aria-controls="<?=$fly?>"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 6 5 5 5-5"/></svg></button>
 <div class="navFly" id="<?=$fly?>" hidden>
 <div class="flyList">
 <?php dlink($navID,'flyTitle',($navKey==='ododo'?'ODODO':dt($navID)).' ↗');
 if($navKey==='ododo')deli_retail_links();
 foreach($groups[$navKey] as $cat){
 $title=deli_nav_label($cat);
 if($navKey==='ododo')$title=preg_replace('/^.*?· /u','',$title);
 dlink($cat,'subLink',$title);
 }?>
 </div>
 <div class="flyPicture" aria-hidden="true">
   <?php if($navKey==='ododo'):?>
     <div class="flyBoxes" dir="ltr">
       <?php foreach(['chip','double'] as $flavour):?>
         <img src="<?=esc_url(dfile('ododo-dough-'.$flavour.'-500'))?>" alt="" loading="lazy" decoding="async">
       <?php endforeach;?>
     </div>
     <div class="flyBags" dir="ltr"><?php foreach([1,2,3,4] as $n):?><span class="packet pack<?=$n?>"></span><?php endforeach;?></div>
   <?php else:?>
     <img src="<?=esc_url(dfile($covers[$navKey]))?>" alt="" loading="lazy" decoding="async">
   <?php endif;?>
 </div>
 </div></div>
 <?php }else dlink($navID,'',$navID==did('ododo')?'ODODO':'');
 }?></nav><a class="lookup" href="<?=esc_url(durl('products').'#find')?>" aria-label="<?=dtr('Search products','بحث المنتجات')?>"><svg width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="10" cy="10" r="7.6"/><path d="m16 16 6 6"/></svg></a>
<a id="lang" href="<?=esc_url($swap)?>"><?=dtr('العربية','English')?></a>
<a class="quote" href="<?=esc_url(deli_rfq($selected_product))?>"><?=dtr('Request a quote','طلب عرض سعر')?> <span>↗</span></a>
<button id="menuToggle" type="button" aria-haspopup="dialog" aria-label="<?=dtr('Menu','القائمة')?>" onclick="document.getElementById('directory').showModal()"><svg width="24" height="24" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 6H25M1 13H25M1 20H18"/></svg></button></header>
<script>
(()=>{
 const nav=document.getElementById('globalNav'),dialog=document.getElementById('directory')
 const groups=[...nav.querySelectorAll('.browse')]
 let active=null,closeTimer,hoverTimer
 function cancel(){clearTimeout(closeTimer);clearTimeout(hoverTimer)}
 function select(group){
   cancel()
   if(active===group)return
   active=group
   for(const g of groups){
     const open=g===group
     g.querySelector('button').setAttribute('aria-expanded',String(open))
     g.querySelector('.navFly').hidden=!open
   }
 }
 for(const g of groups){
   const btn=g.querySelector('button'),panel=g.querySelector('.navFly')
   g.addEventListener('pointerenter',e=>{
     if(e.pointerType==='touch')return
     cancel()
     hoverTimer=setTimeout(()=>select(g),active?90:65)
   })
   g.addEventListener('pointerleave',e=>{
     if(e.pointerType==='touch')return
     cancel()
     closeTimer=setTimeout(()=>{if(!panel.contains(document.activeElement))select(null)},230)
   })
   btn.onclick=()=>select(active===g?null:g)
   g.addEventListener('keydown',e=>{
     if(!['ArrowUp','ArrowDown'].includes(e.key))return
     e.preventDefault();select(g)
     const links=[...panel.querySelectorAll('a')],i=links.indexOf(e.target),down=e.key==='ArrowDown'
     links[i<0?(down?0:links.length-1):(i+(down?1:-1)+links.length)%links.length].focus()
   })
 }
 document.addEventListener('keydown',e=>{
   if(e.key==='Escape'&&active){const b=active.querySelector('button');select(null);b.focus({preventScroll:true})}
 })
 document.addEventListener('focusin',e=>{if(active&&!active.contains(e.target))select(null)})
 document.addEventListener('pointerdown',e=>{if(!e.target.closest('.browse'))select(null)})
 dialog.addEventListener('click',e=>{
   if(e.target!==dialog)return
   const r=dialog.getBoundingClientRect()
   if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close()
 })
 dialog.querySelectorAll('details').forEach(item=>item.addEventListener('toggle',()=>{
   if(!item.open)return
   const panel=dialog.getBoundingClientRect(),row=item.getBoundingClientRect()
   const top=dialog.querySelector('form').getBoundingClientRect().bottom
   if(row.top<top||row.bottom>panel.bottom)dialog.scrollTop+=row.top-top
 }))
 dialog.addEventListener('close',()=>{
   dialog.querySelectorAll('details[open]').forEach(item=>item.open=false)
   dialog.scrollTop=0
 })
 window.addEventListener('blur',()=>select(null))
 window.addEventListener('resize',()=>select(null))
 const shade=()=>nav.classList.toggle('raised',scrollY>12)
 window.addEventListener('scroll',shade,{passive:true});shade()
})()
</script>
