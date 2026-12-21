<?php
defined('ABSPATH')||exit;
function deli_collection_install(){
 if(get_option('deli_collection_version')||!did('home'))return;
 $ids=get_option('deli_ids',[]);
 $pages=[
 'dough'=>['Dough','العجائن','raw-roll','From rolled croissants to pastry sheets and pizza bases, choose the dough that fits your kitchen.','من لفائف الكرواسون إلى رقائق العجين وقواعد البيتزا، اختر العجينة المناسبة لمطبخك.'],
 'sandwiches'=>['Sandwich','الساندوتشات','illustration-0','Explore our sandwiches, from roast beef and cheddar to grilled halloumi and chicken baguettes.','اكتشف تشكيلتنا من الروست بيف بالشيدر والحلومي المشوي إلى باجيت الدجاج.'],
 'ready-meals'=>['Ready Meals','الوجبات الجاهزة','illustration-24','Choose from our pizzas and salads for your lunch menu.','اختر من البيتزا والسلطات لقائمة الغداء.'],
 'b2b'=>['B2B','قطاع الأعمال B2B','food-107',"Supply for cafés, hotels, retail buyers and distributors. Build a shortlist and request a quote for your market.\nSelect your range|Explore the products and review available pack sizes and specification sheets.\nPlan your order|Estimate cases based on the number of servings you need.\nTalk to our team|Share your destination, selected products and expected volume for a tailored quote.","توريد للمقاهي والفنادق وتجار التجزئة والموزعين. اختر المنتجات واطلب عرض سعر يناسب سوقك.\nاختر المنتجات|تصفح الأصناف وأحجام العبوات وملفات المواصفات المتاحة.\nخطط للطلب|قدّر عدد الكراتين حسب عدد الحصص المطلوبة.\nتواصل معنا|حدّد وجهة التوريد والمنتجات والكميات المتوقعة للحصول على عرض سعر."]
 ];
 foreach($pages as $key=>[$title,$arabic,$pic,$en,$body]){
 if(isset($ids[$key]))continue;
 $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$key,'post_title'=>$title,'post_content'=>$en,'meta_input'=>['_d_key'=>$key,'_d_arabic'=>$arabic,'_d_pic'=>$pic,'_d_body'=>$body]]);
 if(!$id)return;
 $ids[$key]=$id;update_option('deli_ids',$ids);
 }
 $rows=json_decode(file_get_contents(__DIR__.'/collection.json'),true);
 if(!$rows)return;
 $existing=[];
 foreach(deli_all_products() as $product)$existing[$product->post_name]=$product->ID;
 foreach($rows as $row){
 $key='range-'.sanitize_title($row['title']);
 if(isset($existing[$key]))continue;
 $meta=['_d_key'=>$key];
 foreach(['arabic','cat','pic','weight','pdf','illustrated'] as $field)if(isset($row[$field]))$meta['_d_'.$field]=$row[$field];
 $id=wp_insert_post(['post_type'=>'d_product','post_status'=>'publish','post_title'=>$row['title'],'post_name'=>$key,'menu_order'=>$row['order'],'meta_input'=>$meta]);
 if(!$id)return;
 }
 update_option('deli_collection_version',1);
}
add_action('after_switch_theme','deli_collection_install',40);
add_action('admin_init',function(){if(current_user_can('manage_options'))deli_collection_install();},40);
function deli_photo_library($key){
 $collections=['bread'=>[0,1,2,3,4,5,8,9,10,11,12,13,16,26,28,...range(95,114)],'pastry'=>[6,7,20,21,23,24,27,30,...range(33,38),...range(44,58),61,69,70,71,72,...range(90,94)],'dough'=>[25,29,31,32,39,40,41,42,43,59,60,...range(62,68)],'desserts'=>[...range(73,89),...range(116,123)]];
 if(!isset($collections[$key]))return;
 echo '<details class="rangeGallery"><summary>'.dtr('View product photography','عرض صور المنتجات').' · '.count($collections[$key]).'</summary><div>';
 foreach($collections[$key] as $i){
 $u=esc_url(dfile('food-'.$i));
 echo '<a href="'.$u.'" target="_blank" rel="noopener"><img width="480" height="360" loading="lazy" decoding="async" '.deli_src($u,'(max-width: 740px) 50vw, 25vw').' alt="'.esc_attr(dt($key).' · '.($i+1)).'"></a>';
 }
 echo '</div></details>';
}
function deli_product_views($id){
 $photos=[
 'croissant'=>[6,7,20,21,23,24],
 'range-frozen-baked-croissant'=>[6,20],
 'range-croissant-dough'=>[65,67,68],
 'range-cheesecake'=>[77,74,82,120],
 'range-blueberry-cheesecake'=>[74,79],
 'range-chocolate-layer-cake'=>[76,78,80,81],
 'range-lava-cake'=>[87,116,118],
 'range-pain-au-chocolat'=>[46,49,53],
 'range-danish-sheets'=>[25,29],
 'range-puff-pastry-sheets'=>[25,29],
 'range-baguette'=>[5,8,9],
 'range-bun'=>[109,112,113,114],
 'range-multicereal-bread'=>[26,28,96,98],
 'range-brown-toast'=>[88,89]
 ];
 $key=dm($id,'key');if(empty($photos[$key]))return;
 $views=array_unique(array_merge([dpic($id)],array_map(fn($i)=>dfile('food-'.$i),$photos[$key])));
 echo '<div class="foodViews" role="group" aria-label="'.esc_attr(dtr('Product photos','صور المنتج')).'">';
 foreach(array_values($views) as $n=>$url){
 echo '<button type="button" aria-pressed="'.($n?'false':'true').'" aria-label="'.esc_attr(dtr('Photo ','صورة ').($n+1)).'"><img alt="" loading="lazy" decoding="async" src="'.esc_url($url).'"></button>';
 }
 echo '</div>';
}
