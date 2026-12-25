<?php defined('ABSPATH')||exit;
$networks=[
'facebook'=>['Facebook','<path d="M14 22v-9h3l.5-3.5H14V7c0-1 .3-2 2-2h2V2.1C17.5 2 16 2 15 2c-3 0-5 1.8-5 5v2.5H7V13h3v9Z" fill="currentColor" stroke="none"/>'],
'instagram'=>['Instagram','<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.6" cy="6.5" r=".8" fill="currentColor"/>'],
'linkedin'=>['LinkedIn','<path d="M3 9h3.8v12H3zM9.5 9H13v1.6c2-3.1 8-3.1 8 3.2V21h-3.7v-6.2c0-3.7-4.1-3.7-4.1 0V21H9.5z" stroke="none" fill="currentColor"/><circle cx="4.9" cy="4.9" r="2.1" fill="currentColor" stroke="none"/>'],
'youtube'=>['YouTube','<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3Z" fill="currentColor"/>'],
'tiktok'=>['TikTok','<path d="M14 3v12a5 5 0 1 1-5-5M14 3c.3 4 3.5 6 7 6" stroke-width="3"/>'],
'x_social'=>['X','<path d="M4 3h4.5L21 21h-4.5ZM20 3l-6.6 7.6M3 21l7-8"/>']];
$wa=deli_whatsapp_number();
$address=dox(da()?'address':'address_en')?:dox(da()?'address_en':'address');
?>
<footer id="bakeryFooter">
<div class="footInner">
<div class="footLead">
<div><span class="footEyebrow">DELICOSA FOOD INDUSTRIES</span>
<?php $tag=trim(dox(da()?'tag_ar':'tag_en'));if($tag!==''):?><strong><?=esc_html($tag)?></strong><?php endif;?></div>
<div class="footActions"><?php dlink('export','primaryQuote');?><a href="<?=esc_url(dfile('catalog'))?>" download><?=dtr('Download catalogue','تحميل الكتالوج')?> <svg viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></svg></a></div>
</div>
<div class="footMain">
<div class="contactBlock">
<a href="<?=esc_url(durl('home'))?>" class="footLogo"><img src="<?=esc_url(dfile('logo'))?>" alt="Delicosa"></a>
<?php dlink('contact','contactLink',dt('contact').' ↗');?>
<?php if($wa):?><a href="https://wa.me/<?=esc_attr($wa)?>" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24"><path d="M4 17a9.5 9.5 0 1 1 3 3L2 22Z"/><path d="M8 8q0 6 8 8M8 7l2 2M15 14l2 2"/></svg><?=dtr('WhatsApp','واتساب')?></a><?php endif;?>
<?php if(dox('email')):?><a href="mailto:<?=esc_attr(dox('email'))?>"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg><bdi><?=esc_html(dox('email'))?></bdi></a><?php endif;?>
<?php if(dox('phone')):?><a href="tel:<?=esc_attr(preg_replace('/[^+0-9]/','',dox('phone')))?>"><svg viewBox="0 0 24 24"><path d="M5 3h4l2 5-3 3c1 2 3 4 5 5l3-3 5 2v4q0 3-4 2C10 20 4 14 3 7Q2 3 5 3Z"/></svg><bdi dir="ltr"><?=esc_html(dox('phone'))?></bdi></a><?php endif;?>
<?php if($address||dox('map_url')):?>
<address><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
<?php if(dox('map_url')):?><a target="_blank" rel="noopener noreferrer" href="<?=esc_url(dox('map_url'))?>"><?=esc_html($address?:dtr('View on map','عرض على الخريطة'))?></a><?php else:echo esc_html($address);endif;?></address>
<?php endif;?>
<div class="socialLinks"><?php foreach($networks as $key=>[$name,$icon])if(dox($key)):?><a href="<?=esc_url(dox($key))?>" target="_blank" rel="noopener noreferrer" aria-label="<?=$name?>" title="<?=$name?>"><svg viewBox="0 0 24 24" aria-hidden="true"><?=$icon?></svg></a><?php endif;?></div>
</div>
<?php foreach(deli_groups() as $title=>$children):?>
<div class="footCol"><?php
dlink($title,'footHeading');

foreach($children as $child)if($child!=='ododo')dlink($child,'',deli_nav_label($child));
?></div>
<?php if($title==='foodservice' && get_post_status(did('ododo'))==='publish'):?>
<div class="footCol footRetail"><?php dlink('ododo','footHeading','ODODO');deli_retail_links();?></div>
<?php endif;endforeach;?>
</div>
<div class="footBase"><span class="footCopyright"><bdi lang="en" dir="ltr">Delicosa Food Industries 2023&nbsp;©</bdi></span>
<?php $privacy=get_privacy_policy_url();if($privacy)echo '<a href="'.esc_url($privacy).'">'.dtr('Privacy policy','سياسة الخصوصية').'</a>';?>
<a href="<?=esc_url($swap)?>"><?=dtr('العربية','English')?></a>
<button type="button" id="toTop"><?=dtr('Back to top','أعلى الصفحة')?> <svg viewBox="0 0 24 24"><path d="M12 20V4m-7 7 7-7 7 7"/></svg></button></div>
</div></footer>
<?php if($email=is_email(dox('email'))):
$subject=is_singular('d_product')?dtr('Product enquiry','استفسار عن منتج').' – '.dt(get_queried_object_id()):dtr('Delicosa enquiry','استفسار عن منتجات ديليكوزا');?>
<a class="waFloat mailFloat <?=$wa?'withChat':''?>" href="<?=esc_attr('mailto:'.$email.'?subject='.rawurlencode($subject))?>" aria-label="<?=esc_attr(dtr('Email us','راسلنا بالبريد الإلكتروني').' · '.$email)?>">
<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4.5" width="20" height="15" rx="3"/><path d="m3 6 9 7 9-7"/></svg>
<span><bdi><?=esc_html($email)?></bdi></span></a>
<?php endif;?>
<?php if($wa):$message=is_singular('d_product')?dtr('Hello, I would like information about ','مرحبًا، أود الاستفسار عن ').dt(get_queried_object_id()):dtr('Hello Delicosa, I have a question about your products.','مرحبًا ديليكوزا، لدي استفسار عن منتجاتكم.');?>
<a class="waFloat" href="<?=esc_url('https://wa.me/'.$wa.'?text='.rawurlencode($message))?>" target="_blank" rel="noopener noreferrer" aria-label="<?=dtr('Customer service on WhatsApp','خدمة العملاء على واتساب')?>">
<svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.2" d="M5.6 22.3A12.7 12.7 0 1 1 10 27L3.5 29z"/><path fill="currentColor" d="M11 9c-1 0-2.5 2-2.5 3.6 0 3.4 5.9 10.5 11.4 10.5 2 0 3.7-1.7 3.7-3.4 0-.6-3.9-2.5-4.4-2.3l-1.8 2c-1.8-.6-4.3-2.8-5.1-4.7l1.5-2c.2-.5-1.5-3.7-1.8-3.7z"/></svg>
<span><?=dtr('Chat on WhatsApp','تواصل عبر واتساب')?></span></a><?php endif;?>
<script>document.getElementById('toTop').onclick=()=>{document.querySelector('#globalNav .logoLink').focus({preventScroll:true});window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'})}</script>
