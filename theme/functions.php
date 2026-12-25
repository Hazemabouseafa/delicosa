<?php
defined('ABSPATH')||exit;
require __DIR__.'/about.php';
require __DIR__.'/seed.php';
require __DIR__.'/admin.php';
if (is_admin()) require __DIR__.'/product-editor.php';
require __DIR__.'/trade.php';
require __DIR__.'/partners.php';
require __DIR__.'/guides.php';
require __DIR__.'/interior.php';
require __DIR__.'/collection.php';
require __DIR__.'/range.php';
require __DIR__.'/descriptions.php';
require __DIR__.'/retail.php';
require __DIR__.'/catalogue.php';
function deli_sheet($i){
 $attachment=dm($i,'sheet_id');
 if($attachment!==''){
    if((int)$attachment<=0||get_post_mime_type($attachment)!=='application/pdf'||get_post_status($attachment)==='trash')return '';
    return wp_get_attachment_url($attachment)?:'';
 }
 return dm($i,'sheet')?:(in_array(dm($i,'pdf'),['dates','baked','unbaked'],true)?dasset(dm($i,'pdf').'.pdf'):'');}
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');});
function deli_types(){
 foreach(['d_product'=>'المنتجات','d_recipe'=>'الوصفات','d_request'=>'الاستفسارات'] as $type=>$label){
 $inbox=$type==='d_request';
 register_post_type($type,['label'=>$label,'labels'=>['name'=>$label,'singular_name'=>$label,'add_new_item'=>$type==='d_product'?'إضافة منتج جديد':'إضافة وصفة جديدة','edit_item'=>$inbox?'قراءة الاستفسار':($type==='d_product'?'تعديل المنتج':'تعديل الوصفة'),'not_found'=>'لا توجد عناصر بعد'],'show_ui'=>true,'public'=>!$inbox,'rewrite'=>false,'menu_icon'=>$inbox?'dashicons-email':'dashicons-food','supports'=>$inbox?['title','editor']:['title','editor','thumbnail','page-attributes'],'capability_type'=>$inbox?'page':'post','capabilities'=>$inbox?['create_posts'=>'do_not_allow']:[],'map_meta_cap'=>true]);
 }}
add_action('init','deli_types');
function da(){return ($_GET['lang']??'')==='ar';}
function dtr($e,$a){return da()?$a:$e;}
function dm($id,$field){return get_post_meta($id,'_d_'.$field,true);}
function did($name){return is_numeric($name)?(int)$name:(get_option('deli_ids',[])[$name]??0);}
function durl($name,$ar=null){$id=did($name);$u=$id?get_permalink($id):home_url('/');return ($ar??da())?add_query_arg('lang','ar',$u):$u;}
function dt($id){$id=did($id);return da()&&dm($id,'arabic')?dm($id,'arabic'):get_the_title($id);}
function dox($key,$default=''){return get_option('deli_options',[])[$key]??$default;}
function dasset($file){return get_template_directory_uri().'/'.$file;}
function deli_hd_key($key){
 static $photos=['range-4'=>'food-46','range-7'=>'range-pie','range-21'=>'food-26','range-27'=>'food-8','range-29'=>'food-109','range-35'=>'food-88','range-42'=>'food-77'];
 $name=$photos[$key]??$key;
 if(preg_match('/^(?:food|range|illustration|sheet)-[a-z0-9]+$/D',$name)&&is_file(__DIR__.'/'.$name.'-hd.webp'))return $name.'-hd';
 return $key;
}
function deli_discover($key){
 $name=dt($key);
 return da()?'اكتشف تشكيلة '.$name:'Discover our '.$name.' range';
}
function dfile($key){
 if($key==='cheesecake'&&!dox('file_cheesecake'))return dasset('cake.webp');
 if($key==='scene-meal'&&!dox('file_scene-meal'))return dasset('meal-fries.webp');
 if(!dox('file_'.$key)&&($art=deli_hd_key($key))!==$key)return dasset($art.'.webp');
if($key==='ice'&&!dox('file_ice'))return dasset('raw-roll.webp');if($key==='2'&&!dox('file_2'))return dasset('ododo-mark.webp');return dox('file_'.$key)?:dasset($key==='logo'?'logo-clear.png':$key.($key==='catalog'?'.pdf':'.webp'));}
// Responsive artwork only for theme assets. Keep uploaded artwork untouched.
function deli_src($url,$sizes='100vw'){
 if(basename($url)==='raw-roll.webp')$sizes='(max-width: 740px) 145vw, 100vw';
 $src='src="'.esc_url($url).'"';
 $file=basename($url);
 if($url!==dasset($file)||!str_ends_with($file,'.webp'))return $src;
 $small='m-'.$file;
 if(!is_file(__DIR__.'/'.$small))return $src;
 $full=wp_getimagesize(__DIR__.'/'.$file);
 $lite=wp_getimagesize(__DIR__.'/'.$small);
 if(!$full||!$lite)return $src;
 $width=(int)$lite[0];
 return $src.' srcset="'.esc_url(dasset($small)).' '.$width.'w, '.esc_url($url).' '.(int)$full[0].'w" sizes="'.esc_attr($sizes).'"';
}
// Later scenes are fetched ahead of the visitor's scroll position.
function deli_later($key){
 return str_replace(['src="','srcset="'],['data-src="','data-srcset="'],deli_src(dfile($key)));
}
function dpic($id){return get_post_type($id)==='d_product'?deli_product_art($id):(get_the_post_thumbnail_url($id,'full')?:dfile(dm($id,'pic')?:'hero'));}
function dlink($name,$class='',$title=''){
 $id=did($name);if(!$id||get_post_status($id)!=='publish')return;
 echo '<a class="'.esc_attr($class).'" href="'.esc_url(durl($id)).'">'.esc_html($title?:dt($id)).'</a>';
}
add_filter('pre_get_document_title',function($s){return is_singular()?dt(get_queried_object_id()).' | Delicosa':$s;});
add_filter('get_canonical_url',function($u){return da()?add_query_arg('lang','ar',$u):$u;});
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('deli',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
 if(is_front_page()){wp_enqueue_style('stage',dasset('stage.css'),['deli'],filemtime(__DIR__.'/stage.css'));
 wp_enqueue_style('odo-story',dasset('odo-story.css'),['stage'],filemtime(__DIR__.'/odo-story.css'));
 wp_enqueue_script('gsap',dasset('g.js'),[],'3.13',true);wp_enqueue_script('scrolltrigger',dasset('s.js'),['gsap'],'3.13',true);wp_enqueue_script('deli',dasset('motion.js'),['scrolltrigger'],filemtime(__DIR__.'/motion.js'),true);}
});
add_action('admin_post_nopriv_deli_contact','deli_contact');
add_action('admin_post_deli_contact','deli_contact');
function deli_contact(){
 check_admin_referer('deli_contact');
 $get=fn($k)=>sanitize_text_field(wp_unslash($_POST[$k]??''));
 $email=sanitize_email($get('email'));$name=$get('person');$note=sanitize_textarea_field(wp_unslash($_POST['note']??''));
 $trade=$get('trade_form')==='1';
 if($trade){
 if(!$get('company')||!$get('country'))wp_die('Company and destination required. يرجى إدخال الشركة ومكان الوصول.',400);
 $items=deli_selection();
 $note="Request a quote\nCompany — ".$get('company')."\nDestination — ".$get('country')."\nDelivery point — ".$get('port')."\nQuantity — ".$get('volume')."\nProducts — ".implode(' / ',$items)."\n".$note;
 }
 $rate='deli_rate_'.md5($_SERVER['REMOTE_ADDR']??'');$count=(int)get_transient($rate);
 if(!is_email($email)||!$name||!$note||$get('url2')||strlen($note)>12000||$count>=10)wp_die('Please check your details or try again later. / راجع البيانات أو حاول لاحقًا.',400);
 $text=$name."\n".$email."\n".$get('phone')."\n".$note;
 $id=wp_insert_post(wp_slash(['post_type'=>'d_request','post_title'=>($trade?'Quote | ':'').$name.' — '.$email,'post_content'=>$text,'post_status'=>'private','comment_status'=>'closed']),true);
 if(is_wp_error($id))wp_die('Unable to save. تعذّر الحفظ.');
 set_transient($rate,$count+1,10*MINUTE_IN_SECONDS);
 if($trade)update_post_meta($id,'_d_trade','1');
 if(is_email(dox('notify')))wp_mail(dox('notify'),$trade?'Delicosa quote request':'Delicosa enquiry',$text);
 wp_safe_redirect(add_query_arg('sent','1',durl($trade?'export':'contact',$get('language')==='ar')));exit;
}


add_action('wp_enqueue_scripts',function(){wp_enqueue_style('deli-buttons',dasset('buttons.css'),['deli-nav'],filemtime(__DIR__.'/buttons.css'));},99);

add_action('wp_head',function(){
 if(dox('font')!=='Tahoma'&&dox('font')!=='Arial')
  echo '<link rel="preload" href="'.esc_url(dasset('Alexandria.woff2')).'" as="font" type="font/woff2" crossorigin>';
},1);
add_action('wp_enqueue_scripts',function(){
 if(!is_singular()||has_blocks())return;
 foreach(['wp-block-library','wp-block-library-theme','classic-theme-styles','global-styles'] as $style)wp_dequeue_style($style);
},110);
remove_action('wp_head','print_emoji_detection_script',7);
remove_action('wp_print_styles','print_emoji_styles');

add_action('wp_head',function(){
 if(!has_site_icon())echo '<link rel="icon" href="'.esc_url(dasset('logo-clear.png')).'">';
});

