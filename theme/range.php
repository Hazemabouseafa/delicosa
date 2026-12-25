<?php
defined('ABSPATH') || exit;

// Run once, after both a fresh seed and upgrades of existing catalogues.
function deli_range_upgrade(){
    if(get_option('deli_range_23') || !get_option('deli_collection_version')) return;
    $ids=get_option('deli_ids',[]);
    if(empty($ids['salads'])){
        $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>'salads','post_title'=>'Salads',
            'post_content'=>'Explore our selection of salads, from chicken Caesar to Greek salad.',
            'meta_input'=>['_d_key'=>'salads','_d_pic'=>'white-illustration-24','_d_arabic'=>'السلاط','_d_body'=>'اكتشف تشكيلتنا من السلطات، من سيزر الدجاج إلى السلطة اليونانية.']]);
        if(!$id)return;
        $ids['salads']=$id;
        update_option('deli_ids',$ids);
    }
    foreach(['distribution'=>'شركاء النجاح','sandwiches'=>'الساندويتش','dough'=>'العجائن','ododo'=>'أودودو'] as $key=>$label){
        if(!empty($ids[$key]))update_post_meta($ids[$key],'_d_arabic',$label);
    }
    foreach(['ready-meals'=>['Explore our range of ready meals and pizzas.','اكتشف تشكيلتنا من الوجبات الجاهزة والبيتزا.'],
             'ododo'=>['Discover the ODODO Dough and Dry ranges.','اكتشف مجموعتي أودودو للعجائن والمنتجات الجافة.']] as $key=>[$en,$ar]){
        $id=$ids[$key]??0;
        if(!$id)continue;
        if(preg_match('/^(Fresh cookies at home|Choose from our pizzas and salads)/',get_post_field('post_content',$id,'raw')))wp_update_post(['ID'=>$id,'post_content'=>$en]);
        if(preg_match('/^(كوكيز دافئة من فرنك|اختر من البيتزا والسلطات)/u',dm($id,'body')))update_post_meta($id,'_d_body',$ar);
    }
    foreach(deli_all_products() as $product){
        $id=$product->ID;
        $pic=dm($id,'pic');
        $cat=dm($id,'cat');
        if($cat==='ready-meals' && preg_match('/^illustration-2[4-8]$/',$pic)) update_post_meta($id,'_d_cat','salads');
        if($cat==='ododo') update_post_meta($id,'_d_line',dm($id,'pack')?'dry':'dough');
        if(in_array($pic,['range-5','range-6','range-7','range-8','range-9','range-55','range-56','range-57','sheet-dates'],true) || $id===($ids['cookies']??0)){
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
        }
    }
    update_option('deli_range_23',1);
}
add_action('init','deli_range_upgrade',110);
add_action('after_switch_theme','deli_range_upgrade',60);

function deli_product_art($id,$original=false){
    if(!$original&&has_post_thumbnail($id))return get_the_post_thumbnail_url($id,'full');
    if(dm($id,'key')==='range-croissant-dough')return dfile('ice');
    $map=['sweet'=>'white-pastries','rolls'=>'white-rolls','toast'=>'white-toast','sweets'=>'white-assorted'];
    $pic=dm($id,'pic');
    $name=$map[dm($id,'key')]??('white-'.$pic);
    return is_file(__DIR__.'/'.$name.'.webp')?dfile($name):dfile($pic?:'hero');
}
function deli_retail_line($id){
    return dm($id,'line')==='dough'?'dough':'dry';
}
function deli_line_nav($items,$filter=false){
    $counts=['dough'=>0,'dry'=>0];
    foreach($items as $item)if(dm($item->ID,'cat')==='ododo')$counts[deli_retail_line($item->ID)]++;
    echo '<nav class="retailLines" aria-label="ODODO" '.($filter?'hidden':'').'>';
    foreach(['dry','dough'] as $line){
        $current=!$filter && deli_active_line()===$line;
        echo '<a '.($current?'aria-current="page"':'').' href="'.esc_url(durl('ododo-'.$line)).'"><b dir="ltr">'.deli_line_label($line).'</b> · '.esc_html($counts[$line]?:dtr('Coming soon','قريبًا')).'</a>';
    }
    echo '</nav>';
}
function deli_active_line(){
    return is_page(did('ododo-dough'))?'dough':'dry';
}
function deli_retail_links(){
    foreach(['dough'=>'عجائن الكوكيز','dry'=>'بروتين كوكيز'] as $line=>$arabic){
        echo '<a class="subLink" href="'.esc_url(durl('ododo-'.$line)).'">'.esc_html(dtr(deli_line_label($line),$arabic)).'</a>';
    }
}
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('deli-packets',dasset('packets.css'),[],filemtime(__DIR__.'/packets.css'));
    wp_enqueue_style('deli-range',dasset('range.css'),[],filemtime(__DIR__.'/range.css'));
},100);

// Retire the original generic toast listing once, preserving the two named varieties.
function deli_retire_generic_toast(){
    if(get_option('deli_toast_retired') || !get_option('deli_collection_version'))return;
    $id=did('toast');
    if(!$id || get_post_type($id)!=='d_product')return;
    if(dm($id,'cat')!=='bread' || trim(dm($id,'arabic'))!=='توست')return;
    if(get_post_status($id)==='publish' && !wp_update_post(['ID'=>$id,'post_status'=>'draft']))return;
    update_option('deli_toast_retired',1);
}
add_action('init','deli_retire_generic_toast',180);
add_action('after_switch_theme','deli_retire_generic_toast',130);

function deli_salad_label_35(){
    if(get_option('deli_salad_label_35') || !did('salads'))return;
    update_post_meta(did('salads'),'_d_arabic','السلاط');
    $options=get_option('deli_options',[]);
    if(($options['copy_21_1']??'')==='السلاطة'){
        $options['copy_21_1']='السلاط';
        update_option('deli_options',$options);
    }
    update_option('deli_salad_label_35',1);
}
add_action('init','deli_salad_label_35',230);
add_action('after_switch_theme','deli_salad_label_35',180);
