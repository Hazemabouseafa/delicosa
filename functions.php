<?php
defined('ABSPATH')||exit;
require __DIR__.'/seed.php';
require __DIR__.'/admin.php';
require __DIR__.'/trade.php';
require __DIR__.'/guides.php';
require __DIR__.'/interior.php';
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
function dfile($key){return dox('file_'.$key)?:dasset($key==='logo'?'logo-clear.png':$key.($key==='catalog'?'.pdf':'.webp'));}
// Responsive artwork only for theme assets. Keep uploaded artwork untouched.
function deli_src($url){
 $src='src="'.esc_url($url).'"';
 $file=basename($url);
 if($url!==dasset($file)||!str_ends_with($file,'.webp'))return $src;
 $small='m-'.$file;
 if(!is_file(__DIR__.'/'.$small))return $src;
 $full=wp_getimagesize(__DIR__.'/'.$file);
 $lite=wp_getimagesize(__DIR__.'/'.$small);
 if(!$full||!$lite)return $src;
 $width=(int)$lite[0];
 return $src.' srcset="'.esc_url(dasset($small)).' '.$width.'w, '.esc_url($url).' '.(int)$full[0].'w" sizes="(max-width: 740px) and (min-resolution: 3dppx) '.floor($width/4).'px, (max-width: 740px) '.floor($width/3).'px, 100vw"';
}
// Later scenes are fetched ahead of the visitor's scroll position.
function deli_later($key){
 return str_replace(['src="','srcset="'],['data-src="','data-srcset="'],deli_src(dfile($key)));
}
function dpic($id){return get_the_post_thumbnail_url($id,'large')?:dfile(dm($id,'pic')?:'hero');}
function dlink($name,$class='',$title=''){
 $id=did($name);if(!$id||get_post_status($id)!=='publish')return;
 echo '<a class="'.esc_attr($class).'" href="'.esc_url(durl($id)).'">'.esc_html($title?:dt($id)).'</a>';
}
add_filter('pre_get_document_title',function($s){return is_singular()?dt(get_queried_object_id()).' | Delicosa':$s;});
add_filter('get_canonical_url',function($u){return da()?add_query_arg('lang','ar',$u):$u;});
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('deli',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
 if(is_front_page()){wp_enqueue_style('stage',dasset('stage.css'),['deli'],filemtime(__DIR__.'/stage.css'));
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
 if(!$get('company')||!$get('country'))wp_die('Company and destination required. يرجى إدخال الشركة وبلد الوصول.',400);
 $items=deli_selection();
 $note="Request a quote\nCompany — ".$get('company')."\nDestination — ".$get('country')."\nPort — ".$get('port')."\nQuantity — ".$get('volume')."\nProducts — ".implode(' / ',$items)."\n".$note;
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
