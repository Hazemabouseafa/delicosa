<?php
defined('ABSPATH')||exit;
if(is_admin())require __DIR__.'/copy-editor.php';

function deli_public_contact_26(){
 if(get_option('deli_contact_26'))return;
 $opts=get_option('deli_options',[]);
 $opts['email']='info@delicosa.com.eg';
 $opts['whatsapp']='+201009911770';
 update_option('deli_options',$opts);
 update_option('deli_contact_26',1);
}
add_action('init','deli_public_contact_26',140);
add_action('after_switch_theme','deli_public_contact_26',90);

function dcopy($n){$k=(int)da();return dox("copy_{$n}_$k")?:json_decode(file_get_contents(__DIR__.'/copy.json'),true)[$n][$k];}
function deli_sections(){
 return [
 'motion'=>['controls-play','الرئيسية والحركة','نصوص المشاهد وأسلوب التمرير'],
 'pictures'=>['format-gallery','صور الموقع','المخبوزات ومراحل الحركة والعبوة'],
 'identity'=>['art','الهوية البصرية','الشعارات والألوان والخط العربي'],
 'contact'=>['phone','الفوتر والتواصل','بيانات الشركة والسوشيال ميديا'],
 'files'=>['pdf','ملفات التحميل','تغيير كتالوج المنتجات'],
 'links'=>['menu','شريط التنقّل','اختيار الروابط الرئيسية وترتيبها']
 ];}
function dboard(){
 if(!current_user_can('manage_options'))return;
 $a=admin_url();$links=[
 [$a.'admin.php?page=deli-partners','groups','شركاء النجاح','إضافة الشعارات والأسماء وترتيبها'],
 [deli_copy_url(),'edit-page','تعديل الأوصاف','الصفحات والأقسام والمنتجات بالعربي والإنجليزي'],
 [$a.'edit.php?post_type=d_product','food','المنتجات','تعديل الأصناف والصور والفئات'],
 [$a.'post-new.php?post_type=d_product','plus-alt','إضافة منتج','إضافة صنف بالعربية والإنجليزية'],
 [$a.'edit.php?post_type=d_recipe','book','الوصفات','تعديل الوصفات أو إضافة وصفة'],
 [$a.'edit.php?post_type=d_request','email-alt','الاستفسارات','الرسائل المحفوظة · '.(int)wp_count_posts('d_request')->private],
 [$a.'edit.php?post_type=page','admin-page','كل الصفحات','محتوى الصفحات باللغتين'],
 [$a.'upload.php','admin-media','مكتبة الوسائط','الصور والملفات المرفوعة']
 ];
 $links[]=[$a.'edit.php?post_type=d_request&d_export=1','admin-site-alt3','طلبات الأسعار','الشركات وبلاد الوصول والكميات'];
 $links[]=[$a.'edit.php?post_type=d_product','media-spreadsheet','مواصفات المنتجات','اختر المنتج ثم بيانات المنتج والتوريد'];
 $links[]=[get_edit_post_link(did('export'),'raw'),'edit','صفحة طلب السعر','تعديل عنوان ومقدمة النموذج'];
 $links[]=[durl('export',true),'visibility','معاينة الطلب','عرض نموذج عرض السعر'];
 foreach(deli_sections() as $key=>$v)$links[]=array_merge([$a.'admin.php?page=delicosa&tab='.$key],$v);
 echo '<div class="dpanel" dir="rtl"><div class="dbanner"><div><small>DELICOSA FOOD INDUSTRIES</small><h1>نظرة عامة</h1><p>اختر ما تريد تعديله في الموقع</p></div><a target="_blank" href="'.esc_url(durl('home',true)).'">عرض الموقع ↗</a></div><h2>إدارة الموقع</h2><div class="dgrid">';
 foreach($links as [$u,$icon,$title,$desc])echo '<a href="'.esc_url($u).'"><span class="dashicons dashicons-'.esc_attr($icon).'"></span><strong>'.esc_html($title).'</strong><small>'.esc_html($desc).'</small></a>';
 echo '</div><h2>تعديل صفحة مباشرة</h2><div class="dgrid quick">';
 foreach(get_option('deli_ids',[]) as $key=>$id)if(get_post_type($id)==='page')echo '<a href="'.esc_url(deli_copy_url($id)).'"><span class="dashicons dashicons-edit"></span>'.esc_html(dm($id,'arabic')).'</a>';
 echo '</div></div>';
}
add_action('admin_menu',function(){add_menu_page('Delicosa Overview','Delicosa • نظرة عامة','manage_options','delicosa','dadmin','dashicons-screenoptions',2);});
add_action('all_admin_notices',function(){if(get_current_screen()->id==='dashboard')dboard();});
add_action('admin_enqueue_scripts',function(){wp_enqueue_style('deli-admin',dasset('admin.css'),[],filemtime(__DIR__.'/admin.css'));if(($_GET['page']??'')==='delicosa'&&in_array($_GET['tab']??'',['identity','pictures','files']))wp_enqueue_media();});
function dfields($tab){
 $pics=['scene-salad'=>'مشهد السلاط','scene-sandwich'=>'مشهد الساندويتش','scene-meal'=>'مشهد الوجبات الجاهزة','cheesecake'=>'تشيز كيك • مشهد الحلويات','ice'=>'العجين المجمّد','hero'=>'الكرواسون','a'=>'الكرواسون الأيسر','b'=>'الكرواسون الأيمن','bread'=>'الخبز','cake'=>'الكيك','4'=>'المعجنات','5'=>'سلة الخبز','6'=>'الحلويات','box'=>'صورة العبوة','lid'=>'غطاء العبوة','face'=>'واجهة العبوة','ball'=>'كرة العجين','cookie'=>'الكوكيز','left'=>'نصف الكوكيز الأيسر','right'=>'نصف الكوكيز الأيمن'];
 $fields=[];
 if($tab==='pictures')foreach($pics as $k=>$title)$fields['file_'.$k]=[$title,'image',''];
 if($tab==='identity')$fields=['file_logo'=>['شعار ديليكوزا','image',''],'file_2'=>['شعار ODODO','image',''],'blue'=>['اللون الأساسي','color','#0861ad'],'gold'=>['لون التفاصيل','color','#efbb64'],'font'=>['الخط العربي','select','Alexandria',['Alexandria'=>'Alexandria','Tahoma'=>'Tahoma','Arial'=>'Arial']]];
 if($tab==='contact')$fields=['phone'=>['رقم الهاتف','text',''],'email'=>['البريد المعروض للزوار وأيقونة الإيميل العائمة','email',''],'address'=>['العنوان بالعربية','text',''],'address_en'=>['العنوان بالإنجليزية','text',''],'notify'=>['بريد إشعارات الاستفسارات (اختياري، يتطلب إعداد البريد على الاستضافة)','email','']];
 if($tab==='contact'){
 $fields+=['whatsapp'=>['واتساب خدمة العملاء مع كود الدولة مثل +20 • يظهر الزر العائم بعد الحفظ','tel',''],'map_url'=>['رابط الموقع على الخريطة','url',''],'tag_ar'=>['عنوان الفوتر بالعربية','text',''],'tag_en'=>['عنوان الفوتر بالإنجليزية','text','']];
 foreach(['facebook'=>'Facebook','instagram'=>'Instagram','linkedin'=>'LinkedIn','youtube'=>'YouTube','tiktok'=>'TikTok','x_social'=>'X'] as $k=>$name)$fields[$k]=['رابط '.$name,'url',''];
 }
 if($tab==='files')$fields=['file_catalog'=>['الكتالوج PDF','pdf','']];
 if($tab==='motion'){
 $fields['reduce']=['حركة الصفحة','select','full',['full'=>'الحركة الكاملة','less'=>'انتقال مباشر بين اللقطات']];
 foreach(json_decode(file_get_contents(__DIR__.'/copy.json'),true) as $n=>$row)if($n&&!in_array($n,[7,9,11,17,18,20,22,24,26],true))foreach($row as $k=>$v)$fields["copy_{$n}_$k"]=[$row[1].($k?' · عربي':' · EN'),'text',$v];}
 if($tab==='links'){
 $pages=['none'=>'إخفاء'];
 foreach(get_pages() as $pg)$pages[$pg->ID]=dm($pg->ID,'arabic')?:$pg->post_title;
 foreach(['products','foodservice','ododo','about'] as $n=>$name)$fields['nav'.$n]=['الرابط '.($n+1),'select',did($name),$pages];}
 return $fields;
}
function dadmin(){
 $tab=sanitize_key($_GET['tab']??'');$sections=deli_sections();
 if(!isset($sections[$tab])){dboard();return;}
 $fields=dfields($tab);
 if(isset($_POST['d_save'])&&current_user_can('manage_options')){
 check_admin_referer('deli_'.$tab);
 $opts=get_option('deli_options',[]);
 foreach($fields as $key=>$f){
 $v=sanitize_text_field(wp_unslash($_POST[$key]??''));
 switch($f[1]){
 case 'color':$v=sanitize_hex_color($v)?:$f[2];break;
 case 'select':if(!isset($f[3][$v]))continue 2;break;
 case 'email':$v=sanitize_email($v);break;
 case 'url':case 'image':case 'pdf':$v=esc_url_raw($v,['http','https']);break;
 }
 $opts[$key]=$v;
 }
 update_option('deli_options',$opts);echo '<div class="notice notice-success"><p>تم حفظ التغييرات</p></div>';
 }
 echo '<div class="dpanel" dir="rtl"><a href="'.esc_url(admin_url('admin.php?page=delicosa')).'">← نظرة عامة</a><h1>'.esc_html($sections[$tab][1]).'</h1><form method="post">';
 if($tab==='contact')echo '<p>أدخل رابط كل حساب كاملًا بداية من https:// ثم احفظ التغييرات. تظهر الأيقونات وبيانات الاتصال عند تعبئة الحقول فقط. بريد الإشعارات لا يظهر للزوار.</p>';
 if($tab==='pictures')echo '<p>للمشاهد المتحركة اختر صورًا بخلفية شفافة وحافظ على أبعاد الصور الأصلية. أبعاد غطاء العبوة ١٠٠٠ × ٣٩٠ وواجهتها ١٠٠٠ × ٢٤٥.</p>';
 if($tab==='motion')echo '<p><a href="'.esc_url(get_edit_post_link(did('home'))).'">تعديل عنوان المشهد الرئيسي باللغتين</a> · استخدم عبارات قصيرة لتناسب شاشة الهاتف.</p>';
 wp_nonce_field('deli_'.$tab);
 echo '<div class="dgrid fields">';
 foreach($fields as $k=>$f){
 [$name,$type,$def]=$f;$val=dox($k,$def);
 echo '<div><label for="'.$k.'">'.esc_html($name).'</label>';
 if($type==='select'){echo '<select name="'.$k.'" id="'.$k.'">';foreach($f[3] as $opt=>$txt)echo '<option value="'.esc_attr($opt).'" '.selected($opt,$val,false).'>'.esc_html($txt).'</option>';echo '</select>';}
 else{
 $media=in_array($type,['image','pdf']);
 if($type==='image')echo '<img src="'.esc_url(dfile(substr($k,5))).'" alt="">';
 echo '<input dir="auto" type="'.($media?'url':$type).'" id="'.$k.'" name="'.$k.'" value="'.esc_attr($val).'">';
 if($media)echo '<button class="button pick" data-kind="'.$type.'" type="button">اختيار من المكتبة</button> <button type="button" class="button reset">استعادة الأصل</button>';
 }
 echo '</div>';
 }
 echo '</div><button class="button button-primary dsave" name="d_save">حفظ التغييرات</button></form></div>';?>
 <script>document.querySelectorAll('.pick').forEach(btn=>{
 const box=btn.parentElement, input=box.querySelector('input'),img=box.querySelector('img');
 btn.onclick=()=>{let media=wp.media({multiple:false,library:{type:btn.dataset.kind==='pdf'?'application/pdf':'image'}});media.on('select',()=>{input.value=media.state().get('selection').first().get('url');if(img)img.src=input.value});media.open()};
 box.querySelector('.reset').onclick=()=>{input.value='';if(img)img.removeAttribute('src')}
 })</script><?php
}
add_filter('use_block_editor_for_post_type',function($on,$type){return in_array($type,['page','d_recipe','d_product'])?false:$on;},10,2);
add_action('add_meta_boxes',function(){
 add_meta_box('dlang','Delicosa • المحتوى العربي والتصنيف',function($post){
 wp_nonce_field('dedit','dnonce');$id=$post->ID;
 echo '<div class="dpanel" dir="rtl"><p>اكتب الاسم والنص الإنجليزي في المحرّر بالأعلى، والعربي هنا. اختر الصورة من «الصورة البارزة».</p>';
 echo '<label>العنوان بالعربية</label><input class="widefat" name="darabic" value="'.esc_attr(dm($id,'arabic')).'"><label>النص بالعربية</label><textarea class="widefat" name="dbody" rows="7">'.esc_textarea(dm($id,'body')).'</textarea></div>';
 },['page','d_recipe'],'normal','high');
});
add_action('save_post',function($id){
 if(!isset($_POST['dnonce'])||!wp_verify_nonce($_POST['dnonce'],'dedit')||!current_user_can('edit_post',$id)||wp_is_post_revision($id)||wp_is_post_autosave($id))return;
 if(get_post_type($id)==='d_product'&&($_POST['dcat']??'')==='ododo'&&in_array($_POST['deli_line']??'',['dry','dough'],true))
    update_post_meta($id,'_d_line',$_POST['deli_line']);
 foreach(['arabic','body','cat'] as $k)if(isset($_POST['d'.$k])){
  $value=sanitize_textarea_field(wp_unslash($_POST['d'.$k]));
  if($k==='cat'&&!in_array($value,deli_groups()['products'],true))continue;
  update_post_meta($id,'_d_'.$k,wp_slash($value));
 }
});
