<?php defined('ABSPATH')||exit;
$cat=dm($id,'cat')?:'products';$pack=(int)dm($id,'pack');$spec=deli_specs();$sku=dm($id,'sku');
?>
<div class="printHead"><img src="<?=esc_url(dfile('logo'))?>" alt="Delicosa"><div><strong>Delicosa Food Industries</strong><br><?=esc_html(dtr('Product information','بيانات المنتج'))?></div></div>
<div class="crumb trail"><?php dlink('products');?> &nbsp; / &nbsp; <?php if($cat==='ododo')echo '<a href="'.esc_url(add_query_arg('line',deli_retail_line($id),durl('ododo')).'#ododo-range').'">ODODO · '.strtoupper(deli_retail_line($id)).'</a>';else dlink($cat);?> </div>
<div class="details">
<div class="productVisual"><div class="showcase tone<?=$pack?>"><?php deli_art($id);?></div><?php deli_product_views($id);?></div>
<div class="info">
<div class="kicker"><?=esc_html($cat==='ododo'?'ODODO · '.dtr('Retail','التجزئة'):dtr('Delicosa · Foodservice','ديليكوزا · للمطاعم والفنادق'))?><?php if($sku&&!str_contains($sku,"\n"))echo ' &nbsp; / &nbsp; '.esc_html($sku);?></div>
<h1><?=esc_html(dt($id))?></h1>
<div class="copy"><?=wp_kses_post(wpautop($body))?></div>
<?php if((str_contains(dpic($id),'/white-')||dm($id,'illustrated')||preg_match('~/(?:range-[a-z0-9]+|sheet-dates)-hd[.]webp$~',dpic($id)))&&!has_post_thumbnail($id)):?><small><?=dtr('Illustrative image. Actual presentation may vary.','صورة توضيحية. قد يختلف شكل التقديم الفعلي.')?></small><?php endif;?>
<div class="metrics"><?php foreach(['weight','protein','sugar','carbs'] as $k)if($v=deli_value($id,$k)):?>
<div><strong dir="auto"><?=esc_html($v)?></strong><?=esc_html($spec[$k][(int)da()])?></div>
<?php endif;?></div>
<?php if($pack):?><small><?=dtr('Values shown on the pack.','القيم المدوّنة على العبوة.')?></small>
<div class="variations"><b><?=dtr('Flavours','النكهات')?></b>
<?php foreach(deli_all_products() as $p)if(dm($p->ID,'pack')):?>
<a href="<?=esc_url(durl($p->ID))?>" title="<?=esc_attr(dt($p->ID))?>" aria-label="<?=esc_attr(dt($p->ID))?>" aria-current="<?=$id===$p->ID?'page':'false'?>"><?php deli_art($p->ID);?></a>
<?php endif;?></div><?php endif;?>
<div class="actions"><a class="cta" href="<?=esc_url(deli_rfq($id))?>"><?=dtr('Request a quote','اطلب عرض سعر')?></a>
<button class="outline" onclick="window.print()"><?=dtr('Print / Save PDF','طباعة أو حفظ PDF')?></button></div>
<?php if(deli_sheet($id)):?><a class="sheet" href="<?=esc_url(deli_sheet($id))?>"><?=dtr('Download specification sheet','تحميل ملف المواصفات')?> ↓</a><?php endif;?>
</div></div>
<?php require __DIR__.'/spec-tabs.php'; ?>
<div class="printFoot"><b><?=dtr('Sales enquiries','طلبات الأسعار')?></b>
<?php foreach(['email','phone'] as $k)if(dox($k))echo ' · '.esc_html(dox($k));?>
<?php if(wp_get_environment_type()!=='local'):?><br><?=esc_html(deli_rfq($id))?><?php endif;?>
<br><?=dtr('Confirm the current specification, ingredients and allergens with Delicosa before ordering.','يرجى التأكد من المواصفات الحالية والمكونات ومسببات الحساسية مع ديليكوزا قبل الطلب.')?></div>
<?php
$related=[['key'=>'_d_cat','value'=>$cat]];
if($cat==='ododo')$related[]=['key'=>'_d_line','value'=>deli_retail_line($id)];
$others=get_posts(['post_type'=>'d_product','post_status'=>'publish','posts_per_page'=>3,'post__not_in'=>[$id],'meta_query'=>$related,'orderby'=>'menu_order','order'=>'ASC']);if($others):?>
<div class="other"><h2><?=dtr('More in this range','المزيد من نفس المجموعة')?></h2><div class="cards"><?php foreach($others as $p):?><a class="product" href="<?=esc_url(durl($p->ID))?>"><div class="tone<?=(int)dm($p->ID,'pack')?>"><?php deli_art($p->ID);?></div><h2><?=esc_html(dt($p->ID))?> ↗</h2></a><?php endforeach;?></div></div><?php endif;?>
