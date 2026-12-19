<?php defined('ABSPATH')||exit;
$cat=dm($id,'cat')?:'products';$pack=(int)dm($id,'pack');$spec=deli_specs();$sku=dm($id,'sku');
?>
<div class="printHead"><img src="<?=esc_url(dfile('logo'))?>" alt="Delicosa"><div><strong>Delicosa Food Industries</strong><br><?=esc_html(dtr('Product information','بيانات المنتج'))?></div></div>
<div class="crumb trail"><?php dlink('products');?> &nbsp; / &nbsp; <?php dlink($cat);?> </div>
<div class="details">
<div class="showcase tone<?=$pack?>"><?php deli_art($id);?></div>
<div class="info">
<div class="kicker"><?=esc_html($cat==='ododo'?'ODODO · '.dtr('Retail','التجزئة'):dtr('Delicosa · Foodservice','دليكوسا · للمطاعم والفنادق'))?><?php if($sku)echo ' &nbsp; / &nbsp; '.esc_html($sku);?></div>
<h1><?=esc_html(dt($id))?></h1>
<div class="copy"><?=wp_kses_post(wpautop($body))?></div>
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
<?php if(dm($id,'sheet')):?><a class="sheet" href="<?=esc_url(dm($id,'sheet'))?>"><?=dtr('Download specification sheet','تحميل ملف المواصفات')?> ↓</a><?php endif;?>
</div></div>
<div class="specs"><h2><?=dtr('Product specifications','مواصفات المنتج')?></h2>
<?php foreach([
 ['Pack & shipping','التعبئة والشحن',['sku','gtin','weight','units','case_net','case_gross','size','pallet','moq','docs']],
 ['Storage & preparation','التخزين والتحضير',['life','storage','prep']],
 ['Ingredients & nutrition','المكونات والقيم الغذائية',['ingredients','allergens','nutrition','protein','sugar','carbs']]
] as [$eng,$ara,$keys]):?>
<div class="specGroup"><h3><?=dtr($eng,$ara)?></h3><dl>
<?php $missing=[];foreach($keys as $k){
 $v=deli_value($id,$k);
 if($v===''){if(in_array($k,['units','pallet','moq','life','storage','ingredients','allergens']))$missing[]=$spec[$k][(int)da()];continue;}?>
<div><dt><?=esc_html($spec[$k][(int)da()])?></dt><dd dir="auto"><?=nl2br(esc_html($v))?></dd></div>
<?php } if($missing):?><div class="ask"><dt><?=esc_html(implode(dtr(', ','، '),$missing))?></dt><dd><a href="<?=esc_url(add_query_arg('details',$keys[0],deli_rfq($id)))?>"><?=dtr('Request details','اطلب التفاصيل')?> ↗</a></dd></div><?php endif;?>
</dl></div><?php endforeach;?></div>
<div class="printFoot"><b><?=dtr('Sales enquiries','طلبات الأسعار')?></b>
<?php foreach(['email','phone'] as $k)if(dox($k))echo ' · '.esc_html(dox($k));?>
<?php if(wp_get_environment_type()!=='local'):?><br><?=esc_html(deli_rfq($id))?><?php endif;?>
<br><?=dtr('Confirm the current specification, ingredients and allergens with Delicosa before ordering.','يرجى التأكد من المواصفات الحالية والمكونات ومسببات الحساسية مع دليكوسا قبل الطلب.')?></div>
<?php $others=get_posts(['post_type'=>'d_product','post_status'=>'publish','posts_per_page'=>3,'post__not_in'=>[$id],'meta_key'=>'_d_cat','meta_value'=>$cat,'orderby'=>'menu_order','order'=>'ASC']);if($others):?>
<div class="other"><h2><?=dtr('More in this range','المزيد من نفس المجموعة')?></h2><div class="cards"><?php foreach($others as $p):?><a class="product" href="<?=esc_url(durl($p->ID))?>"><div class="tone<?=(int)dm($p->ID,'pack')?>"><?php deli_art($p->ID);?></div><h2><?=esc_html(dt($p->ID))?> ↗</h2></a><?php endforeach;?></div></div><?php endif;?>
