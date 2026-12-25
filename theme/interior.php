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
 $map=['products'=>['hero','cookie','bread'],'pastry'=>['hero','b','a'],'bread'=>['bread'],'ready-meals'=>['scene-meal'],'dough'=>['raw-roll'],'recipes'=>['cookie','hero'],'foodservice'=>['bread','hero'],'resources'=>['hero','cookie'],'literature'=>['bread'],'faq'=>['cookie','ball'],'planner'=>['bread'],'seasonal'=>['cake'],'contact'=>['hero'],'export'=>['bread'],'ododo'=>['box']];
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
      if(count($marks)===8)break;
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
