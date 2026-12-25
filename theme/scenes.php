<?php
defined('ABSPATH')||exit;
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('delicosa-scenes',dasset('scenes.css'),['deli-nav'],filemtime(__DIR__.'/scenes.css'));
    if(dox('reduce')!=='less')wp_enqueue_script('delicosa-scenes',dasset('scenes.js'),['gsap'],filemtime(__DIR__.'/scenes.js'),true);
},110);

function deli_feature_scene($key,$small=false){
    $img=static function($file,$class='')use($small){
        printf('<img class="%s" src="%s" alt="" decoding="async"%s>',esc_attr($class),esc_url(dasset($file)), $small?' loading="lazy"':'');
    };
    ?>
    <div class="featureArt art-<?=esc_attr($key)?>" aria-hidden="true" dir="ltr">
    <?php if($key==='foodservice'):?>
        <div class="servePlate"></div>
        <?php $img('m-scene-sandwich.webp','serveMeal');?>
        <div class="serveSteam"><i></i><i></i><i></i></div>
        <?php $img('cloche.webp','serveLid');?>
    <?php elseif($key==='resources'):?>
        <div class="folio">
            <div class="folioPage leftLeaf"><?php $img('nav-foodservice.webp');?></div>
            <div class="folioPage rightLeaf"><?php $img('nav-resources.webp');?></div>
            <div class="turnLeaf">
                <div class="folioPage frontLeaf"><?php $img('logo-clear.png');$img('m-hero.webp');?></div>
                <div class="folioPage backLeaf"><?php $img('m-cake.webp');$img('m-cookie.webp');?></div>
            </div>
        </div>
    <?php else:?>
        <div class="rangeHalo"></div>
        <?php foreach(['hero','cake','scene-salad','scene-sandwich','cookie'] as $file)$img('m-'.$file.'.webp','rangeSample');?>
    <?php endif;?>
    </div>
    <?php
}
