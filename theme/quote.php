<?php defined('ABSPATH')||exit;
$which=['nutrition'=>dtr('Please send the nutrition facts and serving size.','أرجو إرسال القيم الغذائية وحجم الحصة.'),'allergens'=>dtr('Please send the current allergen statement.','أرجو إرسال بيان مسببات الحساسية المعتمد.'),'sku'=>dtr('Please provide case and pallet quantities, minimum order and shipping details.','أرجو إرسال تفاصيل الكراتين والطبالي والحد الأدنى للطلب والشحن.'),'life'=>dtr('Please provide shelf life, storage and preparation details.','أرجو إرسال تفاصيل الصلاحية والتخزين والتحضير.'),'ingredients'=>dtr('Please provide ingredients, allergens and nutrition information.','أرجو إرسال المكونات ومسببات الحساسية والقيم الغذائية.')];
?>
<div class="rfq">
<div><div class="crumb"><?php dlink('products');?> / <?=esc_html(dt($id))?></div><h1><?=esc_html(dt($id))?></h1>
<div class="copy"><?=wp_kses_post(wpautop($body))?></div>
<a class="sheet" href="<?=esc_url(dfile('catalog'))?>" download><?=dtr('Bakery catalogue','كتالوج المخبوزات')?> ↓ PDF</a>
<?php if(dox('email')):?><p><a href="mailto:<?=esc_attr(dox('email'))?>"><?=esc_html(dox('email'))?></a></p><?php endif;?>
<svg class="quoteArt" viewBox="0 0 460 290" aria-hidden="true" focusable="false">
 <defs>
  <linearGradient id="quoteBlue" x2="1" y2="1"><stop stop-color="#2185ce"/><stop offset="1" stop-color="#06478e"/></linearGradient>
  <linearGradient id="quoteGold" x2="0" y2="1"><stop stop-color="#ffda86"/><stop offset="1" stop-color="#e8a137"/></linearGradient>
 </defs>
 <path d="M217 197C304 277 397 203 347 167S291 231 402 139" stroke="#0861ad" stroke-width="2.5" stroke-dasharray="5 7" fill="none" opacity=".5"/>
 <circle class="routeDot" r="5" fill="#0861ad" cx="217" cy="197"/>
 <ellipse cx="402" cy="140" rx="26" ry="6" fill="#0861ad" opacity=".13"/>
 <g class="quotePin">
  <path d="M402 140C387 122 365 101 365 80a37 37 0 1 1 74 0c0 21-22 42-37 60Z" fill="url(#quoteGold)"/>
  <circle cx="402" cy="80" r="17" fill="#fff"/>
  <circle cx="402" cy="80" r="9" fill="#0861ad"/>
 </g>
 <g transform="rotate(-7 160 150)">
  <path d="M33 131L145 54Q158 46 171 54L283 131V245H33Z" fill="#083e79"/>
  <g class="quoteSheet">
   <rect x="54" y="20" width="208" height="164" rx="13" fill="white" stroke="#d2e6f6"/>
   <image href="<?=esc_url(dfile('logo'))?>" x="70" y="28" width="72" height="45"/>
   <path d="M164 49H242" stroke="#efbb64" stroke-width="6" stroke-linecap="round"/>
   <?php foreach(['hero','scene-sandwich','cookie'] as $n=>$pic):?>
    <g transform="translate(72 <?=77+32*$n?>)">
     <image href="<?=esc_url(dasset('m-'.$pic.'.webp'))?>" width="38" height="28"/>
     <path d="M50 10H133M50 20H104" stroke="#c7deef" stroke-width="5" stroke-linecap="round"/>
     <path class="quoteTick" d="M151 13l6 6 12-13" stroke="#0861ad" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    </g>
   <?php endforeach;?>
  </g>
  <path d="M33 131L158 212L283 131V246Q283 260 269 260H47Q33 260 33 246Z" fill="url(#quoteBlue)"/>
  <path d="M36 255L145 184Q158 176 171 184L280 255Q276 260 269 260H47Q40 260 36 255Z" fill="url(#quoteBlue)"/>
  <circle cx="158" cy="198" r="18" fill="url(#quoteGold)"/>
  <path d="M149 198l6 6 12-13" stroke="white" stroke-width="4" stroke-linecap="round" fill="none"/>
 </g>
</svg></div>
<?php if(isset($_GET['sent'])):?><div role="status" class="inquiry"><h2><?=dtr('Enquiry received','استلمنا طلبك')?></h2><p><?=dtr('Thank you. Your quote request has been saved for the Delicosa team.','شكرًا، تم حفظ طلب عرض السعر لفريق ديليكوزا.')?></p><?php dlink('products','cta');?></div>
<?php else:?>
<form class="inquiry" method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
<input type="hidden" name="action" value="deli_contact"><input type="hidden" name="trade_form" value="1">
<input type="hidden" name="language" value="<?=dtr('en','ar')?>"><?php wp_nonce_field('deli_contact');?>
<input hidden name="url2" autocomplete="off">
<h2><?=dtr('Your order','تفاصيل الطلب')?></h2>
<details class="chooser" <?=!$selected_product?'open':''?>><summary><?=dtr('Choose products','اختر المنتجات')?> <span id="total"></span></summary>
<input type="search" id="chooseSearch" placeholder="<?=dtr('Search products','ابحث عن منتج')?>" aria-label="<?=dtr('Search products','ابحث عن منتج')?>">
<div class="chooseGrid"><?php foreach(deli_all_products() as $p):?><label data-names="<?=esc_attr(dt($p->ID).' '.get_the_title($p->ID).' '.dm($p->ID,'sku').' '.dm($p->ID,'cat'))?>"><span class="tinyArt"><?php deli_art($p->ID);?></span><input type="checkbox" name="items[]" value="<?=$p->ID?>" <?=checked($selected_product,$p->ID,false)?>> <?=esc_html(dt($p->ID))?></label><?php endforeach;?></div><p hidden id="noMatch"><?=dtr('No products found.','لا توجد نتائج.')?></p></details>
<div id="chosen"></div>
<script>(()=>{let boxes=[...document.querySelectorAll('.chooser input[type=checkbox]')],summary=document.querySelector('#chosen');function update(){let chosen=boxes.filter(b=>b.checked);document.querySelector('#total').textContent='('+chosen.length+')';summary.textContent=chosen.map(b=>b.parentElement.textContent.trim()).join(' · ')}boxes.forEach(b=>b.onchange=update);update()
 const search=document.getElementById('chooseSearch')
 search.onkeydown=e=>{if(e.key==='Enter')e.preventDefault()}
 search.oninput=()=>{const term=search.value.trim().toLowerCase();for(const b of boxes)b.parentElement.hidden=!b.parentElement.dataset.names.toLowerCase().includes(term);document.getElementById('noMatch').hidden=boxes.some(b=>!b.parentElement.hidden)}})()</script>
<div class="two">
<?php foreach([['country','Destination country','مكان الوصول'],['port','Delivery point','مكان التسليم'],['volume','Estimated volume & unit','الكمية المتوقعة والوحدة'],['company','Company','الشركة'],['person','Full name','الاسم الكامل'],['email','Business email','بريد العمل'],['phone','Phone / WhatsApp','الهاتف أو واتساب']] as [$field,$en,$ar]):
$req=!in_array($field,['port','volume','phone']);?>
<label><?=dtr($en,$ar)?> <?=$req?'*':''?><input name="<?=$field?>" type="<?=$field==='email'?'email':($field==='phone'?'tel':'text')?>" maxlength="150" value="<?=esc_attr($field==='volume'?sanitize_text_field($_GET['volume']??''):'')?>" <?=$req?'required':''?>></label>
<?php endforeach;?></div>
<label><?=dtr('Additional requirements','متطلبات إضافية')?><textarea rows="3" name="note" maxlength="2500"><?=esc_textarea($which[sanitize_key($_GET['details']??'')]??'')?></textarea></label>
<small><?=dtr('Your details will be used to respond to this enquiry.','تستخدم بياناتك للرد على هذا الطلب.')?></small><br>
<button class="cta"><?=dtr('Send request','إرسال الطلب')?></button></form>
<?php endif;?></div>
