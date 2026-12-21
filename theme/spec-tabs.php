<?php defined('ABSPATH')||exit;$groups=deli_spec_groups();?>
<section class="specs catalogSpecs">
<h2><?=dtr('Product specifications','مواصفات المنتج')?></h2>
<div class="specTabs" role="tablist" aria-label="<?=dtr('Product specifications','مواصفات المنتج')?>">
<?php foreach($groups as $tab=>[$en,$ar]):?>
<button type="button" role="tab" id="tab-<?=$tab?>" aria-selected="<?=$tab==='sku'?'true':'false'?>" tabindex="<?=$tab==='sku'?0:-1?>" aria-controls="panel-<?=$tab?>"><?=esc_html(dtr($en,$ar))?></button>
<?php endforeach;?></div>
<?php foreach($groups as $tab=>[$en,$ar,$keys]):?>
<div class="factPanel" role="tabpanel" id="panel-<?=$tab?>" tabindex="0" aria-labelledby="tab-<?=$tab?>">
<h3><?=esc_html(dtr($en,$ar))?></h3>
<dl>
<?php $filled=false;foreach($keys as $k):
 $v=trim((string)deli_value($id,$k));if($v==='')continue;$filled=true;?>
<div><dt><?=esc_html($spec[$k][(int)da()])?></dt><dd dir="auto"><?=nl2br(esc_html($v))?></dd></div>
<?php endforeach;?></dl>
<?php if(!$filled):?><p><?=dtr('Contact our team for the latest product details.','تواصل مع فريقنا للحصول على أحدث بيانات المنتج.')?></p><?php endif;?>
<a class="factAsk" href="<?=esc_url(add_query_arg('details',$tab,deli_rfq($id)))?>"><?=esc_html(dtr('Request ','اطلب ').dtr($en,$ar))?> ↗</a>
</div>
<?php endforeach;?></section>
<script>
(()=>{
 const root=document.querySelector('.catalogSpecs'),tabs=[...root.querySelectorAll('[role=tab]')]
 const rtl=document.dir==='rtl'
 function select(tab,focus){
  tabs.forEach(t=>{
   const active=t===tab
   t.tabIndex=active?0:-1
   t.setAttribute('aria-selected',String(active))
   document.getElementById(t.getAttribute('aria-controls')).hidden=!active
  })
  if(focus)tab.focus({preventScroll:true})
  window.ScrollTrigger?.refresh()
 }
 tabs.forEach((t,i)=>{
  t.onclick=()=>select(t,false)
  t.onkeydown=e=>{
   const n={Home:0,End:tabs.length-1,ArrowLeft:i+(rtl?1:-1),ArrowRight:i+(rtl?-1:1)}[e.key]
   if(n===undefined)return
   e.preventDefault();select(tabs[(n+tabs.length)%tabs.length],true)
  }
 })
 select(tabs[0],false)
})()
</script>
