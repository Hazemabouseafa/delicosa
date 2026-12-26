<?php defined('ABSPATH')||exit;
add_action('wp_enqueue_scripts',function(){
 if(is_front_page())return;
 wp_enqueue_style('deli-interior',dasset('interior.css'),['deli-nav'],filemtime(__DIR__.'/interior.css'));
 if(dox('reduce')==='less')return;
 wp_enqueue_script('gsap',dasset('g.js'),[],'3.13',true);
 wp_enqueue_script('scrolltrigger',dasset('s.js'),['gsap'],'3.13',true);
 wp_enqueue_script('inner-motion',dasset('interior.js'),['scrolltrigger'],filemtime(__DIR__.'/interior.js'),true);
},40);
require_once __DIR__.'/scenes.php';
function deli_scene($key,$id){
 if(in_array($key,['products','foodservice','resources'],true)&&!has_post_thumbnail($id)){
    deli_feature_scene($key);
    return;
 }
 if(in_array($key,deli_groups()['resources'],true) && !has_post_thumbnail($id)){
    deli_resource_art($key);
    return;
 }
 $cutouts=['desserts'=>'cake','salads'=>'scene-salad','sandwiches'=>'scene-sandwich'];
 if(isset($cutouts[$key])){
    echo '<div class="foodScene" aria-hidden="true"><img class="piece piece0" '.deli_src(dasset($cutouts[$key].'.webp'),'(max-width:740px) 85vw, 42vw').' alt=""></div>';
    return;
 }
 if(in_array($key,['cafes','hotels','takeaway','distribution'],true)){
    deli_service_art($key);
    return;
 }
 if($key==='b2b'){
   $products=['bread','scene-sandwich','cake','scene-salad','cookie','meal-fries'];
   echo '<div class="horecaOrbit" dir="ltr" aria-hidden="true"><div class="orbitCore"><img '.deli_src(dfile('hero'),'240px').' alt=""></div><div class="orbitWheel">';
   foreach($products as $i=>$art){
      $angle=2*M_PI*$i/count($products);
      printf('<img style="left:%.3F%%;top:%.3F%%" %s alt="">',50+50*cos($angle),50+50*sin($angle),deli_src(dfile($art),'130px'));
   }
   echo '</div></div>';
   return;
 }
 $map=['products'=>['hero','cookie','bread'],'pastry'=>['hero','b','a'],'bread'=>['bread'],'ready-meals'=>['scene-meal'],'dough'=>['raw-roll'],'recipes'=>['cookie','hero'],'foodservice'=>['bread','hero'],'resources'=>['hero','cookie'],'literature'=>['bread'],'faq'=>['cookie','ball'],'planner'=>['bread'],'seasonal'=>['cake'],'export'=>['bread'],'ododo'=>['box']];
 $images=$map[$key]??['hero'];
 if(has_post_thumbnail($id))$images=['custom'];
 echo '<div class="foodScene" aria-hidden="true">';
 if(!in_array($key,deli_groups()['products'],true) && $key!=='products')echo '<div class="sunDisc"></div>';
 if($key==='ododo'&&!has_post_thumbnail($id)){
 foreach([1,2,3,4] as $n)echo '<span class="packet pack'.$n.'"></span>';
 }else foreach($images as $n=>$image)echo '<img class="piece piece'.$n.'" alt="" '.deli_src($image==='custom'?dpic($id):dfile($image)).' >';
 echo '</div>';
}
function deli_dish($id){
 $k=dm($id,'key');
 if(in_array($k,['fig','tomato','sandwich'])&&!has_post_thumbnail($id))echo '<div class="dish dish-'.esc_attr($k).'" role="img" aria-label="'.esc_attr(dt($id)).'"></div>';
 else deli_art($id);
}
function deli_recipe_page($id,$body){
 $steps=array_values(array_filter(array_map('trim',explode("\n",wp_strip_all_tags($body)))));
 $ingredient=array_shift($steps);$product=['fig'=>'range-frozen-baked-croissant','tomato'=>'loaves','sandwich'=>'cookies'][dm($id,'key')]??'products';
 ?>
 <div class="dishLayout"><div class="dishPhoto"><?php deli_dish($id);?></div>
 <div><div class="crumb"><?php dlink('recipes');?> / <?=esc_html(dt($id))?></div>
 <h1><?=esc_html(dt($id))?></h1>
 <h2><?=dtr('Ingredients','المكونات')?></h2><p class="copy"><?=esc_html($ingredient)?></p>
 <?php if($steps):?><h2><?=dtr('Method','الطريقة')?></h2>
 <ol><?php foreach($steps as $step):?><li><?=esc_html(preg_replace('/^[0-9٠-٩]+[.،)]\s*/u','',$step))?></li><?php endforeach;?></ol><?php endif;?>
 <div class="actions"><?php dlink($product,'cta',dt($product).' ↗');?><button class="outline" onclick="print()"><?=dtr('Print recipe','طباعة الوصفة')?></button></div>
 </div></div>
 <?php
}

function deli_service_art($key){
 $photo=static function($file){
    printf('<img class="servicePhoto" %s alt="">',deli_src(dfile($file),'240px'));
 };
 ?>
 <div class="serviceArt" dir="ltr" aria-hidden="true">
 <?php if($key==='cafes'):?>
    <div class="saucer"><div class="latte">
      <svg viewBox="0 0 100 100" fill="#fff2d5">
        <path d="M50 79C39 65 12 55 19 34Q29 15 50 36Q71 15 81 34C88 55 61 65 50 79" />
        <path fill="#ba702e" d="M50 73Q11 34 50 42Q89 34 50 73"/>
        <path d="M50 66Q20 32 50 46Q80 32 50 66"/>
      </svg>
    </div></div>
    <?php $photo('hero');$photo('cookie');?>
 <?php elseif($key==='hotels'):?>
    <div class="tierStem"></div>
    <div class="tier highTier"><?php $photo('cake');?></div>
    <div class="tier lowTier"><?php $photo('hero');$photo('bread');?></div>
 <?php elseif($key==='takeaway'):?>
    <div class="carry"><i></i><?php $photo('scene-sandwich');$photo('cookie');?>
      <div class="bagFace"><?php $photo('logo');?></div>
    </div>
 <?php else:
    $marks=[];
    foreach(get_option('deli_partner_list',deli_partner_defaults()) as $item){
      if($url=deli_partner_src($item['image']))$marks[]=$url;
      if(count($marks)===12)break;
    }
    foreach($marks as $i=>$url):
      $angle=2*M_PI*$i/count($marks)-M_PI/2;?>
      <span class="spoke" style="rotate:<?=$angle?>rad"><b></b></span>
      <span class="brandNode" style="left:<?=50+38*cos($angle)?>%;top:<?=50+38*sin($angle)?>%"><img src="<?=esc_url($url)?>" alt=""></span>
    <?php endforeach;?>
    <div class="brandHub"><?php $photo('logo');?></div>
 <?php endif;?>
 </div>
 <?php
}

function deli_resource_art($key,$preview=false){
 $img=static function($file)use($preview){
   printf('<img src="%s" alt="" decoding="async"%s>',esc_url(dasset($file)),$preview?' loading="lazy"':'');
 };
 ?>
 <div class="resourceArt res-<?=esc_attr($key)?>" aria-hidden="true" dir="ltr">
 <?php if($key==='literature'):?>
   <?php foreach(['5','6','4'] as $cover):?><div class="catalogBook"><?php $img('m-'.$cover.'.webp');$img('logo-clear.png');?></div><?php endforeach;?>
 <?php elseif($key==='recipes'):?>
   <?php foreach(['fig','sandwich','tomato'] as $dish):?><div class="recipePrint"><div class="dish dish-<?=$dish?>"></div></div><?php endforeach;?>
 <?php elseif($key==='seasonal'):?>
   <div class="seasonBook">
    <div class="seasonTabs"><i></i><i></i><i></i><i></i><i></i></div>
    <?php $img('m-6.webp');?>
    <svg viewBox="0 0 300 70" fill="none" stroke="#0861ad" stroke-width="4" stroke-linecap="round">
     <path fill="#0861ad" d="M57 14a21 21 0 1 0 14 34A24 24 0 0 1 57 14Z"/>
     <circle cx="150" cy="35" r="14" fill="#efbb64" stroke="#df9620"/>
     <g stroke="#df9620"><?php for($i=0;$i<8;$i++):?><path transform="rotate(<?=$i*45?> 150 35)" d="M150 10v4"/><?php endfor;?></g>
     <?php for($i=0;$i<6;$i++):?><path transform="rotate(<?=$i*60?> 245 35)" d="M245 35V10m-6 5 6 6 6-6"/><?php endfor;?>
    </svg>
   </div>
 <?php elseif($key==='planner'):?>
   <div class="caseCalc"><div class="planDisplay">9</div><div class="calcKeys"><?php foreach(['7','8','9','÷','4','5','6','×','1','2','3','−','0','.','=','+'] as $val):?><span><?=$val?></span><?php endforeach;?></div></div>

 <?php elseif($key==='faq'):?>
   <div class="questionCloud"><?=dtr('?','؟')?></div>
   <div class="answerCloud"><i></i><i></i><i></i></div>

 <?php endif;?>
 </div>
 <?php
}

function deli_contact_scene(){ ?>
<svg class="contactScene" viewBox="36 -10 424 325" aria-hidden="true" focusable="false">
 <defs>
  <linearGradient id="headsetBlue" x2=".7" y2="1"><stop stop-color="#2898e7"/><stop offset=".55" stop-color="#0861ad"/><stop offset="1" stop-color="#073669"/></linearGradient>
  <g id="earPad">
   <rect x="-21" y="-35" width="40" height="70" rx="18" fill="url(#headsetBlue)"/>
   <rect x="-10" y="-47" width="44" height="94" rx="18" fill="#072f59"/>
   <rect x="8" y="-48" width="27" height="96" rx="13" fill="url(#headsetBlue)"/>
   <rect x="-11" y="-43" width="22" height="84" rx="11" fill="url(#headsetBlue)"/>
   <rect x="-5" y="-32" width="4" height="62" rx="2" fill="#efbb64"/>
  </g>
 </defs>
 <ellipse class="agentShadow" cx="248" cy="296" rx="106" ry="9" fill="#164874" opacity=".1"/>
 <g class="contactAgent">
  <path d="M128 168C117 -20 380 -20 368 168" fill="none" stroke="#062f59" stroke-width="15"/>
  <path d="M128 165C117 -25 380 -25 368 165" fill="none" stroke="url(#headsetBlue)" stroke-width="12"/>
  <image href="<?=esc_url(dasset('m-cookie.webp'))?>" x="128" y="63" width="245" height="225"/>
  <use href="#earPad" transform="translate(132 175) rotate(-8)"/>
  <use href="#earPad" transform="translate(364 175) rotate(8) scale(-1 1)"/>
  <path d="M365 198Q358 253 278 250" fill="none" stroke="#072f59" stroke-width="8"/>
  <rect x="250" y="237" width="50" height="25" rx="12" fill="url(#headsetBlue)"/>
  <circle cx="263" cy="249" r="4" fill="#efbb64"/>
 </g>
</svg>
<?php }
