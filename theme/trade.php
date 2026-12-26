<?php
defined('ABSPATH')||exit;
function deli_trade_install(){
 $ids=get_option('deli_ids',[]);
 if(!$ids||isset($ids['export']))return;
 $flavours=[
 ['double-chocolate','Double Chocolate Chip','دبل شوكولاتة شيبس','4'],
 ['chocolate-chip','Chocolate Chip','شوكولاتة شيبس','4'],
 ['peanut-butter','Peanut Butter','زبدة الفول السوداني','5'],
 ['peanut-chocolate','Peanut Butter Chocolate Chip','زبدة الفول السوداني وقطع الشوكولاتة','4']
 ];
 foreach($flavours as $i=>[$key,$en,$ar,$carb]){
 if(!empty($ids[$key]))continue;
 $id=wp_insert_post(['post_type'=>'d_product','post_status'=>'publish','post_title'=>'Protein Cookie · '.$en,'post_name'=>'ododo-'.$key,'menu_order'=>$i+1,'post_content'=>'A soft and chewy ODODO protein cookie in an individual 80 g pack.']);
 if(!$id)return;
 foreach(['arabic'=>'كوكيز بروتين · '.$ar,'key'=>$key,'cat'=>'ododo','body'=>'كوكيز بروتين أودودو بقوام طري في عبوة فردية وزنها ٨٠ جم.','pack'=>$i+1,'weight'=>'80 g','protein'=>'15 g','sugar'=>'<1 g','carbs'=>$carb.' g'] as $k=>$v)update_post_meta($id,'_d_'.$k,$v);
 $ids[$key]=$id;update_option('deli_ids',$ids);
 }
 if(!empty($ids['cookies'])&&!dm($ids['cookies'],'weight'))update_post_meta($ids['cookies'],'_d_weight','250 g');
 $id=wp_insert_post(['post_type'=>'page','post_title'=>'Request a quote','post_name'=>'request-a-quote','post_status'=>'publish','menu_order'=>12,'post_content'=>'Tell us which products you need and where they will ship. Request pricing, case quantities, pallet details or documents for your market.']);
 if(!$id)return;
 update_post_meta($id,'_d_key','export');update_post_meta($id,'_d_arabic','طلب عرض سعر');
 update_post_meta($id,'_d_body','حدّد المنتجات ومكان الوصول والكمية المتوقعة. يمكنك طلب الأسعار وتفاصيل المنتجات والمستندات اللازمة للسوق المستهدف.');
 $ids['export']=$id; update_option('deli_ids',$ids);
}
add_action('after_switch_theme','deli_trade_install',20);
add_action('admin_init',function(){if(current_user_can('manage_options'))deli_trade_install();});
add_action('init',function(){
 if(get_option('deli_quote_location_v1'))return;
 $id=get_option('deli_ids',[])['export']??0;
 if(!$id)return;
 $body=get_post_meta($id,'_d_body',true);
 $updated=str_replace('بلد الوصول','مكان الوصول',$body);
 if($updated!==$body&&!update_post_meta($id,'_d_body',wp_slash($updated),$body))return;
 update_option('deli_quote_location_v1',1);
},99);
function deli_specs(){
 return [
 'sku'=>['Product code','كود المنتج'],'gtin'=>['GTIN','الباركود GTIN'],'weight'=>['Net weight','وزن العبوة'],
 'protein'=>['Protein','البروتين'],'sugar'=>['Sugar','السكر'],'carbs'=>['Net carbs','صافي الكربوهيدرات'],
 'units'=>['Units per case','عدد العبوات في الكرتونة'],'case_net'=>['Case net weight','وزن الكرتونة الصافي'],'case_gross'=>['Case gross weight','وزن الكرتونة الإجمالي'],'size'=>['Case dimensions','أبعاد الكرتونة'],'pallet'=>['Cases per pallet','الكراتين لكل طبلية'],'moq'=>['Minimum order','الحد الأدنى للطلب'],
 'life'=>['Shelf life','مدة الصلاحية'],'storage'=>['Storage','طريقة التخزين'],'prep'=>['Preparation','طريقة التحضير'],'ingredients'=>['Ingredients','المكونات'],'allergens'=>['Allergens','مسببات الحساسية'],'nutrition'=>['Nutrition information','القيم الغذائية'],'docs'=>['Product documents','مستندات المنتج']];
}
function deli_value($i,$key){return (da()?dm($i,$key.'_ar'):'')?:dm($i,$key);}
function deli_art($i){
 $n=(int)dm($i,'pack');
 if($n>=1&&$n<=4&&!has_post_thumbnail($i)){
 echo '<span role="img" aria-label="'.esc_attr(dt($i)).'" class="packet pack'.$n.'"></span>';
 }else echo '<img '.deli_src(dpic($i),is_singular('d_product')&&get_queried_object_id()==$i?'(max-width: 800px) 98vw, 50vw':'(max-width: 740px) 94vw, (max-width: 1100px) 48vw, 32vw').(is_singular('d_product')&&get_queried_object_id()==$i?' fetchpriority="high"':' loading="lazy"').' decoding="async" alt="'.esc_attr(dt($i)).'">';
}
function deli_rfq($i=0){return $i?add_query_arg('product',$i,durl('export')):durl('export');}
function deli_all_products(){return get_posts(['post_type'=>'d_product','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>'menu_order title','order'=>'ASC']);}
add_action('add_meta_boxes',function(){
 add_meta_box('dtrade','بيانات المنتج والتوريد • Product specifications',function($post){
 wp_nonce_field('delitrade','trade_nonce');
 echo '<div class="dpanel" dir="rtl"><p>أدخل القيم المعتمدة مع وحدات القياس. اترك الحقول غير المتاحة فارغة. يُستخدم النص الإنجليزي عند غياب الترجمة.</p>';
 $specs=deli_specs();
 foreach(deli_spec_groups() as $tab=>[$title,$arabic,$keys]){
 echo '<details><summary style="padding:12px;background:#edf6ff;color:#075599;font-weight:bold;cursor:pointer">'.esc_html($arabic.' · '.$title).'</summary><div class="dgrid fields">';
 foreach(array_diff($keys,['sku','weight']) as $key){[$en,$ar]=$specs[$key];
 echo '<div><strong>'.esc_html($ar).' · '.esc_html($en).'</strong>';
 foreach(['','_ar'] as $suffix){$k=$key.$suffix;echo '<label>'.($suffix?'العربية':'EN').'</label><textarea dir="auto" rows="2" aria-label="'.esc_attr($suffix?$ar:$en).'" name="trade['.$k.']">'.esc_textarea(dm($post->ID,$k)).'</textarea>';}
 echo '</div>';}
 echo '</div></details>';}
 echo '</div>';
 },'d_product','normal','high');
});
add_action('save_post_d_product',function($id){
 if(!isset($_POST['trade_nonce'])||!wp_verify_nonce($_POST['trade_nonce'],'delitrade')||!current_user_can('edit_post',$id)||wp_is_post_autosave($id)||wp_is_post_revision($id))return;
 $data=wp_unslash($_POST['trade']??[]);
 foreach(deli_specs() as $k=>$labels)foreach([$k,$k.'_ar'] as $field)if(isset($data[$field]))update_post_meta($id,'_d_'.$field,sanitize_textarea_field($data[$field]));
 if(!current_user_can('upload_files') || !isset($data['sheet_id']) || !is_string($data['sheet_id']))return;
 $value=$data['sheet_id'];
 if($value==='')return; // Leave existing links and bundled files untouched.
 if($value==='0'){
    update_post_meta($id,'_d_sheet_id',0);
    return;
 }
 $file=absint($value);
 if(!ctype_digit($value)||get_post_type($file)!=='attachment'||get_post_mime_type($file)!=='application/pdf'
    ||get_post_status($file)==='trash'||!current_user_can('read_post',$file)||!wp_get_attachment_url($file))return;
 update_post_meta($id,'_d_sheet_id',$file);
});
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('d-trade',dasset('trade.css'),[is_front_page()?'stage':'deli'],filemtime(__DIR__.'/trade.css'));
},25);
function deli_selection(){
 $ids=array_map('absint',(array)($_POST['items']??[]));$names=[];
 foreach(deli_all_products() as $p)if(in_array($p->ID,$ids,true))$names[]=$p->post_title.' (#'.$p->ID.') '.dm($p->ID,'sku');
 return $names;
}

add_action('pre_get_posts',function($q){
 if(is_admin()&&$q->is_main_query()&&$q->get('post_type')==='d_request'&&!empty($_GET['d_export'])){
 $q->set('meta_key','_d_trade');$q->set('meta_value','1');
 }
});

add_action('init',function(){
 if(get_option('deli_quote_details_ar_85') || !($id=did('export')))return;
 $body=dm($id,'body');
 if(!$body)return;
 $updated=str_replace('وتفاصيل الكراتين والطبالي','وتفاصيل المنتجات',$body);
 if($body!==$updated && !update_post_meta($id,'_d_body',wp_slash($updated)))return;
 update_option('deli_quote_details_ar_85',1);
},260);
