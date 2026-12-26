<?php defined('ABSPATH')||exit;
$id=get_queried_object_id();$key=dm($id,'key');$type=get_post_type($id);
$categories=deli_groups()['products'];
?><!doctype html>
<html lang="<?=dtr('en','ar')?>" dir="<?=dtr('ltr','rtl')?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
<style>:root{--blue:<?=sanitize_hex_color(dox('blue','#0861ad'))?>;--gold:<?=sanitize_hex_color(dox('gold','#efbb64'))?>;--arab:<?=in_array(dox('font'),['Tahoma','Arial'])?dox('font'):'Alexandria'?>}
html:lang(ar) #top :is(h1,h2,p,a,button,b,small){font-family:var(--arab),Arial,sans-serif}
#top{color:var(--blue)}#top #stamp circle{fill:var(--gold)}#top #pack .lid:not(.inside){background-image:url("<?=esc_url(dfile('lid'))?>")}#top #pack .front{background-image:url("<?=esc_url(dfile('face'))?>")}
</style></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<dialog id="directory" aria-labelledby="directoryTitle"><form method="dialog"><strong id="directoryTitle"><?=dtr('Menu','القائمة')?></strong><button aria-label="<?=dtr('Close','إغلاق')?>">×</button></form>
<?php deli_directory();?></dialog>
<?php require __DIR__.'/nav.php';if(is_front_page()):?>
<script>window.deliMotion=<?=wp_json_encode(['reduce'=>dox('reduce')==='less'],JSON_HEX_TAG)?>;</script>
<div id="story"><?php require __DIR__.'/hero.php';?></div>
<?php deli_partner_strip();?>
 <?php else:?>
<main class="insidePage" data-page="<?=esc_attr($key)?>" data-kind="<?=esc_attr($type)?>">
<?php if(!is_singular()):?><h1>404</h1><?php dlink('home','cta');else:
$body=da()&&dm($id,'body')?dm($id,'body'):get_post_field('post_content',$id);
$line=['ododo-dry'=>'dry','ododo-dough'=>'dough'][$key]??'';
$list=$line!==''||in_array($key,array_merge(['products','recipes'],$categories));
$parent=$type==='d_product'?dm($id,'cat'):($type==='d_recipe'?'recipes':(in_array($key,$categories)?'products':'home'));
?>
<?php if($type==='d_recipe'):deli_recipe_page($id,$body);elseif($type==='d_product'):require __DIR__.'/product.php';elseif(in_array($key,['resources','foodservice','b2b','cafes','hotels','takeaway','distribution','seasonal','planner','literature','faq'])):require __DIR__.'/guide-view.php';elseif($key==='export'):require __DIR__.'/quote.php';else:?>
<?php
$profile = in_array($key,['about','quality'],true) ? preg_split('/\R\s*\R/u', trim($body), -1, PREG_SPLIT_NO_EMPTY) : [];
if(count($profile)<4) $profile=[];
elseif($key==='quality' && da() && count($profile)===7)array_splice($profile,1,0,['']);
?>
<?php if($key==='ododo'||$line):deli_ododo_heading($line,$body);else:?>
<section class="intro <?=$list?'short':''?>">
<div><div class="crumb"><?php dlink($parent);?> &nbsp; / &nbsp; <?=esc_html(dt($id))?></div>

<?php if($profile):?>
<h1><?=esc_html(wp_strip_all_tags($profile[0]))?></h1>
<div class="copy"><?php if($profile[1]!==''):?><h2><?=esc_html(wp_strip_all_tags($profile[1]))?></h2><?php endif;?><?=wp_kses_post(wpautop($profile[2]))?></div>
<?php else:?>
<h1><?=esc_html(dt($id))?></h1>
<?php if($key!=='products'):?><div class="copy"><?php if(in_array($key,$categories,true))deli_story($body);else echo wp_kses_post(wpautop($body));?></div><?php endif;?>
<?php if($key==='resources'):?><a class="cta" download href="<?=esc_url(dfile('catalog'))?>"><?=dtr('Download catalogue','تحميل الكتالوج')?> PDF</a>
<?php elseif($key==='contact'):?>
<div class="contacts">
<?php if($wa=deli_whatsapp_number()):?><a href="https://wa.me/<?=esc_attr($wa)?>" target="_blank" rel="noopener noreferrer"><?=dtr('WhatsApp','واتساب')?> <bdi dir="ltr"><?=esc_html(dox('whatsapp'))?></bdi></a><?php endif;?>
<?php if(dox('email')):?><a href="mailto:<?=esc_attr(dox('email'))?>"><?=esc_html(dox('email'))?></a><?php endif;?>
<?php if(dox('phone')):?><a dir="ltr" href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',dox('phone')))?>"><?=esc_html(dox('phone'))?></a><?php endif;?>
<?=esc_html(dox(da()?'address':'address_en'))?></div>

<?php elseif(!$list):dlink($key==='about'||$type==='d_recipe'?'products':'contact','cta');endif;?>
<?php endif;?>
<?php if($key==='contact')deli_contact_scene();?></div>
<?php if($key==='contact'):?>
<form class="inquiry" action="<?=esc_url(admin_url('admin-post.php'))?>" method="post">
<?php if(isset($_GET['sent'])):?><strong role="status"><?=dtr('Thank you. Your enquiry has been received.','شكرًا لك، تم استلام استفسارك.')?></strong><?php endif;?>
<input type="hidden" name="action" value="deli_contact"><input type="hidden" name="language" value="<?=dtr('en','ar')?>"><?php wp_nonce_field('deli_contact');?>
<input hidden name="url2" autocomplete="off">
<label><?=dtr('Name','الاسم')?> *<input name="person" maxlength="100" required autocomplete="name"></label>
<label><?=dtr('Email','البريد الإلكتروني')?> *<input name="email" type="email" maxlength="150" required autocomplete="email"></label>
<label><?=dtr('Phone','الهاتف')?><input name="phone" type="tel" maxlength="32" autocomplete="tel"></label>
<label><?=dtr('How can we help?','كيف نساعدك؟')?> *<textarea name="note" maxlength="2500" rows="4" required><?php $prod=absint($_GET['product']??0);if($prod&&get_post_type($prod)==='d_product'&&get_post_status($prod)==='publish')echo esc_textarea(dtr('I would like to know more about ','أرغب في معرفة المزيد عن ').dt($prod).'. ');?></textarea></label>
<button class="cta"><?=dtr('Send enquiry','إرسال الاستفسار')?></button>
</form>
<?php elseif($list):deli_scene($key,$id);elseif($key==='about'):?>
<div class="aboutGallery" dir="ltr" aria-hidden="true">
 <?php foreach(['5','4','6'] as $pic):?><div><img <?=deli_src($pic==='4' && has_post_thumbnail($id)?dpic($id):dfile($pic),'250px')?> alt=""></div><?php endforeach;?>
 <img src="<?=esc_url(dfile('logo'))?>" alt="">
</div>
<?php elseif($key==='quality'):
$qualityPhoto=get_the_post_thumbnail_url($id,'large')?:dasset('partner-bakery.webp');?>
<svg class="qualityLens" viewBox="0 0 600 460" aria-hidden="true" focusable="false">
 <defs>
  <clipPath id="detailCrop"><circle r="96"/></clipPath>
  <linearGradient id="lensRim" x2="1" y2="1"><stop stop-color="#fff4cf"/><stop offset=".55" stop-color="#efbb64"/><stop offset="1" stop-color="#b5761e"/></linearGradient>
  <image id="batchPhoto" width="600" height="460" href="<?=esc_url($qualityPhoto)?>" preserveAspectRatio="xMidYMid slice"/>
 </defs>
 <use href="#batchPhoto"/>
 <g transform="translate(300 215)">
  <g class="lensMove">
   <path d="M69 69L138 138" stroke="url(#lensRim)" stroke-width="20" stroke-linecap="round"/>
   <path d="M92 92L142 142" stroke="#0861ad" stroke-width="33" stroke-linecap="round"/>
   <g clip-path="url(#detailCrop)">
    <g transform="scale(1.65) translate(-300 -215)"><use class="lensOffset" href="#batchPhoto"/></g>
   </g>
   <circle r="96" fill="none" stroke="url(#lensRim)" stroke-width="10"/>
   <path d="M-78 -18A80 80 0 0 1-22 -77" fill="none" stroke="white" stroke-opacity=".7" stroke-linecap="round" stroke-width="5"/>
   <g transform="translate(75 -66)">
    <g class="lensCheck">
     <circle r="33" fill="#0861ad" stroke="#fff" stroke-width="4"/>
     <path d="M-14 0l10 10 19-20" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    </g>
   </g>
  </g>
 </g>
</svg>
<?php else:?>
<img class="feature <?=in_array(dm($id,'pic'),['4','5','6'])?'photo':''?>" <?=deli_src(dpic($id))?> alt="<?=esc_attr(dt($id))?>">
<?php endif;?></section>
<?php if($profile):?>
<div class="companyStory">
<?php foreach(array_slice($profile,3,-1) as $paragraph) echo wp_kses_post(wpautop($paragraph));?>
<div class="companySignature"><?=wp_kses_post(wpautop(end($profile)))?></div>
<?php dlink($key==='quality'?'contact':'products','cta');?>
</div>
<?php endif;?>
<?php if(in_array($key,['about','quality'])):?>
<div class="brandWalk"><h2><?=dtr('Explore Delicosa','اكتشف ديليكوزا')?></h2><div class="cards"><?php foreach([$key==='about'?'quality':'about','foodservice','ododo'] as $destination):?>
<a class="product" href="<?=esc_url(durl($destination))?>"><div class="walkArt walk-<?=esc_attr($destination)?>" aria-hidden="true" dir="ltr">
<?php if($destination==='ododo'):?>
 <div class="walkBoxes"><?php foreach(['chip','double'] as $flavour):?><img loading="lazy" src="<?=esc_url(dfile('ododo-dough-'.$flavour.'-500'))?>" alt=""><?php endforeach;?></div>
 <div class="walkPacks"><?php foreach([1,2,3,4] as $pack):?><span class="packet pack<?=$pack?>"></span><?php endforeach;?></div>
<?php else:
 $cover=['about'=>'5.webp','quality'=>'partner-bakery.webp','foodservice'=>'nav-foodservice.webp'][$destination];?>
 <img class="walkCover" <?=deli_src(dasset($cover),'(max-width:600px) 90vw, 33vw')?> alt="" loading="lazy">
 <?php if($destination==='about'):?><img class="walkMark" src="<?=esc_url(dfile('logo'))?>" alt="" loading="lazy"><?php endif;?>
<?php endif;?></div><h2><?=esc_html(dt($destination))?> ↗</h2></a>
<?php endforeach;?></div></div><?php endif;?>
<?php endif; if(($list&&$key!=='ododo')||$key==='foodservice'):
$recipe=$key==='recipes';
$args=['post_type'=>$recipe?'d_recipe':'d_product','posts_per_page'=>-1,'orderby'=>'menu_order title','order'=>'ASC','post_status'=>'publish'];
if(in_array($key,$categories)){$args['meta_key']='_d_cat';$args['meta_value']=$key;}
if($line){$args['meta_key']='_d_cat';$args['meta_value']='ododo';}
$items=get_posts($args);
if($line){
    deli_line_nav($items);
    $items=array_filter($items,fn($item)=>deli_retail_line($item->ID)===$line);
    if(!$items)echo '<p class="lineSoon">'.dtr('New products coming soon.','منتجات جديدة قريبًا.').'</p>';
}
if($key==='products'):
$rank=array_flip($categories);
usort($items,fn($a,$b)=>($rank[dm($a->ID,'cat')]??99)<=>($rank[dm($b->ID,'cat')]??99));
$counts=array_count_values(array_map(fn($item)=>dm($item->ID,'cat'),$items));
$mealArt=get_the_post_thumbnail_url(did('ready-meals'),'medium');
if(!$mealArt){
    $mealArt=dasset('m-meal-fries.webp');
    foreach($items as $meal)if(dm($meal->ID,'cat')==='ready-meals' && has_post_thumbnail($meal->ID)){
        $mealArt=get_the_post_thumbnail_url($meal->ID,'medium');
        break;
    }
}
$thumb=array_fill_keys(array_merge(['all'],$categories),true);?>
<div class="filters categoryBar">
<div class="rangeTiles" role="group" aria-label="<?=dtr('Categories','التصنيفات')?>">
<?php foreach($thumb as $c=>$art):if($c!=='all'&&get_post_status(did($c))!=='publish')continue;$all=$c==='all';?>
<button type="button" class="<?=$all?'active':''?>" data-filter="<?=$c?>" aria-pressed="<?=$all?'true':'false'?>">
<?php if($all):?><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" aria-hidden="true"><?php foreach([3,13] as $x)foreach([3,13] as $y)echo '<rect x="'.$x.'" y="'.$y.'" width="8" height="8" rx="2"/>';?></svg>
<?php else:?><img src="<?=esc_url($c==='ready-meals'?$mealArt:dasset($c==='ododo'?'tile-ododo.webp':'cat-'.$c.'.webp'))?>" alt="" width="62" height="62"><?php endif;?>
<span><?=$all?dtr('All','الكل'):esc_html(dt($c))?></span><small><?=$all?count($items):($counts[$c]??0)?></small>
</button><?php endforeach;?></div>
<?php deli_line_nav($items,true); ?>
<div class="rangeSearch"><strong role="status"><span id="resultsCount"><?=count($items)?></span> <?=dtr('products','منتج')?></strong>
<label><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg><input id="find" type="search" aria-label="<?=dtr('Search products','ابحث عن منتج')?>" placeholder="<?=dtr('Name, SKU or barcode','الاسم أو الكود أو الباركود')?>"></label></div></div>
<?php foreach(array_merge(['all'],$categories) as $group):
    $pageId=$group==='all'?$id:did($group);
    if(!$pageId||get_post_status($pageId)!=='publish')continue;
    $description=da()&&dm($pageId,'body')?dm($pageId,'body'):get_post_field('post_content',$pageId);
    if(!trim($description))continue;?>
<div class="rangeStory" data-story="<?=esc_attr($group)?>" <?=$group==='all'?'':'hidden'?>><?php deli_story($description);?></div>
<?php endforeach;endif;?>
<?php if($items||$key==='products'):?><div class="cards"><?php foreach($items as $item):$i=$item->ID;?>
<a class="product" data-search="<?=esc_attr(get_the_title($i).' '.dm($i,'arabic').' '.dm($i,'sku').' '.dm($i,'gtin').' '.dm($i,'cat').' '.dt(dm($i,'cat')?:'products'))?>" data-cat="<?=esc_attr(dm($i,'cat'))?>" href="<?=esc_url(durl($i))?>"><div class="tone<?=(int)dm($i,'pack')?>"><?php if($recipe)deli_dish($i);else deli_art($i);?></div><small><?=esc_html(dt($recipe?'recipes':(dm($i,'cat')?:'products')))?></small><h2><?=esc_html(dt($i))?> <span>↗</span></h2></a>
<?php endforeach;?></div>
<?php endif;if($key==='products'):?><p hidden id="empty"><?=dtr('No results. Try a different name.','لا توجد نتائج. جرّب اسمًا آخر.')?></p>
<script>
(()=>{
 const q=document.getElementById('find'),cards=[...document.querySelectorAll('.product[data-cat]')],buttons=[...document.querySelectorAll('[data-filter]')]
 const normalize=s=>s.toLowerCase().replace(/[أإآ]/g,'ا').replace(/[٠-٩]/g,n=>'٠١٢٣٤٥٦٧٨٩'.indexOf(n))
 const terms=cards.map(c=>normalize(c.dataset.search+' '+c.textContent))
 let category='all'
 function filter(){
  document.querySelector('.categoryBar .retailLines').hidden=category!=='ododo'
  const words=normalize(q.value).trim().split(/\s+/)
  document.querySelectorAll('[data-story]').forEach(panel=>{
   panel.hidden=panel.dataset.story!==category||!!q.value.trim()
   if(panel.hidden)panel.querySelector('details')?.removeAttribute('open')
  })
  let count=0
  cards.forEach((card,i)=>{
   card.hidden=(category!=='all'&&category!==card.dataset.cat)||!words.every(w=>terms[i].includes(w))
   if(!card.hidden)count++
  })
  document.getElementById('empty').hidden=count>0
  document.getElementById('resultsCount').textContent=count
 }
 buttons.forEach(b=>b.onclick=()=>{
  category=b.dataset.filter
  buttons.forEach(el=>{el.classList.toggle('active',el===b);el.setAttribute('aria-pressed',el===b)})
  filter()
 })
 q.oninput=filter
 if(location.hash==='#find')q.focus()
})()
</script><?php endif;endif;endif;endif;?></main>
<?php endif;?><?php require __DIR__.'/site-footer.php'; ?>
<?php wp_footer();?></body></html>
