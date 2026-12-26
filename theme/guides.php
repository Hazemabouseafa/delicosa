<?php
defined('ABSPATH')||exit;
function deli_groups(){return [
 'products'=>['dough','pastry','bread','desserts','salads','sandwiches','ready-meals','ododo'],
 'foodservice'=>['b2b','cafes','hotels','takeaway'],
 'resources'=>['literature','recipes','seasonal','planner','faq'],
 'about'=>['home','quality','distribution','export','contact']
];}
function deli_guides_install(){
 if(get_option('deli_guides_version'))return;
 $ids=get_option('deli_ids',[]);if(empty($ids['export']))return;
 $rows=[
 'cafes'=>['Cafés & restaurants','الكافيهات والمطاعم','4','Build a menu around the busiest moments of your day.','اختر ما تقدمه في كل فترة حسب حركة الطلب.',
 'Morning coffee|Pair a plain croissant with the house coffee. Offer a sweet pastry as a second choice and track which pairing sells first.
 Lunch service|Use rolls for filled sandwiches and sliced toast for grilled options. Plan the number of portions by sandwich, then work back to the number of packs.
 Afternoon counter|Offer cake by the slice. Use the product sheet to confirm portion count and preparation before planning each batch.',
 'قهوة الصباح|قدّم كرواسون سادة مع قهوة، وأضف خيارًا من المعجنات الحلوة. سجّل أيهما ينفد أولًا.
 فترة الغداء|استخدم الخبز الصغير للسندويتشات والتوست للخيارات المحمّصة. احسب عدد السندويتشات المطلوبة ثم حوّلها إلى عدد عبوات.
 حلويات المساء|قدّم الكيك بالقطعة. راجع عدد الحصص وطريقة التحضير في مواصفات الصنف قبل تحديد الكمية.'],
 'hotels'=>['Hotels & catering','الفنادق والحفلات','5','Plan a breakfast buffet, a meeting break or a plated dessert around your guest count.','خطّط لبوفيه الإفطار واستراحات الاجتماعات والحلويات حسب عدد الضيوف.',
 'Breakfast buffet|Start with bread rolls, toast and a pastry. Use your guest list and expected take-up to plan each item separately.
 Meeting breaks|For a short break, set out individual pastries beside the coffee station. For longer events, plan a second service and count it separately.
 Dessert service|Choose one cake and a second dessert. Confirm portions per case and ask about allergens before sharing a menu with guests.',
 'بوفيه الإفطار|ابدأ بتشكيلة من الخبز الصغير والتوست والمعجنات. احسب احتياج كل صنف حسب عدد الضيوف ونسبة الإقبال المتوقعة.
 استراحة الاجتماعات|قدّم معجنات فردية بجوار ركن القهوة. للمناسبات الطويلة، خطّط لتقديم دفعة ثانية واحسب كميتها بشكل منفصل.
 تقديم الحلوى|اختر نوع كيك وحلوى إضافية. تحقّق من عدد الحصص في الكرتونة وبيانات الحساسية قبل مشاركة القائمة مع الضيوف.'],
 'takeaway'=>['Takeaway & delivery','الطلبات الخارجية والتوصيل','hero','Design a bakery selection that travels well from your counter to the customer.','اختبر تجربة وصول المخبوزات من مطبخك إلى العميل.',
 'Choose the format|Try a breakfast bag with a croissant, a sandwich box with a bread roll or an individually packed ODODO cookie.
 Test the journey|Pack a trial order and check it after a typical delivery journey. Note any movement, crushed edges or changes in texture.
 Set up the menu|Photograph the actual serving, describe the portion and check the current ingredient and allergen information for each item.',
 'اختر شكل الوجبة|جرّب حقيبة إفطار مع كرواسون أو علبة سندويتش بخبز صغير أو كوكيز أودودو بعبوة فردية.
 اختبر رحلة الطلب|جهّز طلبًا تجريبيًا وافحصه بعد رحلة توصيل معتادة. راقب تحرّك القطع داخل العبوة أو تأثر الأطراف والقوام.
 جهّز القائمة|صوّر الحصة الفعلية ووضّح حجمها وراجع بيانات المكونات والحساسية المحدّثة لكل صنف.'],
 'distribution'=>['Our Partners','شركاء النجاح','bread',DELI_PARTNER_EN,DELI_PARTNER_AR,'',''],
 'seasonal'=>['Seasonal menus','قوائم موسمية','6','Three ways to change the menu throughout the year using your bakery selection.','ثلاث أفكار لتجديد قائمتك مع تغيّر المواسم.',
 'Ramadan gatherings|Serve a selection of bread rolls alongside the main dishes. Finish with individual dessert portions and coffee.
 Summer afternoons|Turn two baked cookies into an ice cream sandwich. Try the cookie sandwich recipe and adjust the filling to your menu.
 Winter mornings|Pair a warm pastry with coffee, or serve toasted bread with tomato and basil at breakfast.',
 'تجمعات رمضان|قدّم سلة خبز صغير بجوار الأطباق الرئيسية، واختتم الوجبة بحصص حلوى فردية مع القهوة.
 أمسيات الصيف|استخدم قطعتين من الكوكيز المخبوز لإعداد ساندويتش آيس كريم. جرّب الوصفة واختر الحشوة المناسبة لقائمتك.
 صباح الشتاء|قدّم المعجنات الدافئة مع القهوة أو التوست المحمّص بالطماطم والريحان على الإفطار.'],
 'literature'=>['Product library','مكتبة المنتجات','bread','Download our bakery catalogue or open a product to print its details and check available documents.','حمّل كتالوج المخبوزات أو افتح أي منتج لطباعة بياناته ومراجعة ملفاته المتاحة.','',''],
 'planner'=>['Portion planner','حاسبة الكميات','hero','Estimate how many cases to request for one menu item. Enter the pack details confirmed by your supplier.','قدّر عدد الكراتين المطلوبة لصنف واحد حسب بيانات التعبئة المؤكدة من المورّد.','',''],
 'faq'=>['Common questions','الأسئلة الشائعة','ice','Find answers about ordering, product information and delivery.','إجابات عن الطلبات ومواصفات المنتجات والتسليم.',
 'Can I request multiple products?|Yes. Open Request a quote and select the products together. Include the expected quantity for each in the notes.
 Where can I find the shelf life?|Open the product and check Storage & preparation. If a value is missing, request the current specification from our team.
 What is the minimum order?|Send the product names, estimated volume and destination so the team can confirm the minimum order for your enquiry.
 Can I get a printable product sheet?|Open the product and select Print / Save PDF. For a manufacturer document, use the attached file when available or contact the team.
 Do you deliver to my location?|Add your country and delivery point to the request. Our team can review the route and confirm availability.',
 'هل يمكنني طلب أكثر من منتج؟|نعم. افتح طلب عرض سعر وحدّد المنتجات معًا. اكتب الكمية المطلوبة لكل منتج في الملاحظات.
 أين أجد مدة الصلاحية؟|افتح صفحة المنتج وراجع قسم التخزين والتحضير. إذا لم تظهر المدة، اطلب المواصفات المحدّثة من الفريق.
 ما الحد الأدنى للطلب؟|أرسل أسماء المنتجات والكمية المتوقعة ووجهة التسليم ليؤكد الفريق الحد الأدنى المناسب لطلبك.
 هل يمكنني طباعة بيانات المنتج؟|افتح المنتج واختر طباعة أو حفظ PDF. للحصول على ملف المصنع استخدم الملف المرفق إن وُجد أو تواصل مع الفريق.
 هل يتوفر التوصيل إلى منطقتي؟|أضف مكانك ونقطة التسليم في الطلب حتى يراجع الفريق إمكانية التوريد.']
 ];
 foreach($rows as $k=>[$en,$ar,$image,$intro,$intro_ar,$text,$text_ar]){
 if(isset($ids[$k]))continue;
 $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$k,'post_title'=>$en,'menu_order'=>count($ids)+10,'post_content'=>trim($intro."\n".$text)]);
 if(!$id)return;
 foreach(['arabic'=>$ar,'pic'=>$image,'key'=>$k,'body'=>trim($intro_ar."\n".$text_ar)] as $n=>$v)update_post_meta($id,'_d_'.$n,$v);
 $ids[$k]=$id;update_option('deli_ids',$ids);
 }
 foreach(['export'=>['Request a quote','طلب عرض سعر','request-a-quote'],'resources'=>['Resources','الموارد','resources'],'foodservice'=>['Foodservice','قطاع الضيافة','foodservice']] as $k=>[$en,$ar,$slug]){
 $id=$ids[$k];if(!$id)continue;
 if(in_array(get_the_title($id),['Export enquiry','Request a quote','Resources','Foodservice']))wp_update_post(['ID'=>$id,'post_title'=>$en,'post_name'=>$slug]);
 if(in_array(dm($id,'arabic'),['طلبات التصدير','الكتالوج','للمطاعم والفنادق']))update_post_meta($id,'_d_arabic',$ar);
 }
 update_option('deli_guides_version',1);
}
add_action('after_switch_theme','deli_guides_install',30);
add_action('admin_init',function(){if(current_user_can('manage_options'))deli_guides_install();},20);
function deli_nav_label($key){
 return $key==='cafes' && da()?'الكافيهات والمطاعم':dt($key);
}
function deli_nav_ids(){
 $navSet=[];
 foreach(['products','foodservice','ododo','about'] as $i=>$navKey)$navSet[]=dox('nav'.$i,did($navKey));
 $navSet=array_values(array_diff($navSet,[did('b2b')]));
 if(!in_array(did('resources'),$navSet))array_splice($navSet,3,0,[did('resources')]);
 if(did('b2b')){
    $aboutIndex=array_search(did('about'),$navSet);
    array_splice($navSet,$aboutIndex===false?count($navSet):$aboutIndex,0,[did('b2b')]);
 }
 return array_values(array_unique(array_filter(array_map('did',$navSet),fn($id)=>$id && get_post_status($id)==='publish')));
}
function deli_directory(){
 $groups=deli_groups();
 $groups['ododo']=[];
 $ids=deli_nav_ids();
 echo '<nav class="directoryList" aria-label="'.esc_attr(dtr('Menu','القائمة')).'">';
 foreach($ids as $id){
    $key=dm($id,'key');
    if(!isset($groups[$key])){dlink($id,'directoryDirect');continue;}
    $title=$key==='ododo'?'ODODO':dt($id);
    echo '<details name="directory-group"><summary>'.esc_html($title).'</summary><div class="directoryLinks">';
    dlink($id,'directoryOverview',$title.' ↗');
    if($key==='ododo')deli_retail_links();
    foreach($groups[$key] as $sub){
        if(!in_array(did($sub),$ids,true))dlink($sub,'',deli_nav_label($sub));
    }
    echo '</div></details>';
 }
 echo '</nav>';
}
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('guide',dasset('guide.css'),['d-trade'],filemtime(__DIR__.'/guide.css'));},30);


add_action('wp_enqueue_scripts',function(){wp_enqueue_style('deli-nav',dasset('nav.css'),['guide'],filemtime(__DIR__.'/nav.css'));},35);

function deli_cafe_title(){
 $id=did('cafes');
 if($id && dm($id,'arabic')==='المقاهي والمطاعم')update_post_meta($id,'_d_arabic','الكافيهات والمطاعم');
}
add_action('init','deli_cafe_title',250);

function deli_faq_location_84(){
 if(get_option('deli_faq_location_84') || !($id=did('faq')))return;
 $body=dm($id,'body');
 if(!$body)return;
 $updated=str_replace('هل يتوفر التوصيل إلى منطقتي؟|أضف بلدك','هل يتوفر التوصيل إلى منطقتي؟|أضف مكانك',$body);
 if($updated!==$body && !update_post_meta($id,'_d_body',wp_slash($updated)))return;
 update_option('deli_faq_location_84',1);
}
add_action('init','deli_faq_location_84',260);

add_action('init',function(){
 if(get_option('deli_recipes_ar_86') || !($id=did('recipes')))return;
 $body=dm($id,'body');
 if(!$body)return;
 $updated=str_replace('المقهى','الكافيهات',$body);
 if($body!==$updated && !update_post_meta($id,'_d_body',wp_slash($updated)))return;
 update_option('deli_recipes_ar_86',1);
},260);

function deli_cafe_copy_87(){
 if(get_option('deli_cafe_copy_87') || !get_option('deli_guides_version'))return;
 $terms=['مقهاك'=>'الكافيه الخاص بك','مقاهي'=>'كافيهات','مقهى'=>'كافيه','مقهي'=>'كافيه'];
 $ids=get_posts(['post_type'=>['page','d_product','d_recipe'],'post_status'=>['publish','draft','private','pending','future'],'posts_per_page'=>-1,'fields'=>'ids']);
 update_meta_cache('post',$ids);
 foreach($ids as $id){
    foreach(['_d_arabic','_d_body','_d_ingredients_ar'] as $field){
        $old=get_post_meta($id,$field,true);
        if(!is_string($old) || $old==='')continue;
        $new=strtr($old,$terms);
        if($new!==$old && !update_post_meta($id,$field,wp_slash($new),$old))return;
    }
 }
 $settings=get_option('deli_options',[]);
 $updated=$settings;
 foreach($settings as $name=>$value){
    if(is_string($value) && preg_match('/^(copy_[0-9]+_1|tag_ar|address)$/',$name))$updated[$name]=strtr($value,$terms);
 }
 if($updated!==$settings && !update_option('deli_options',$updated))return;
 update_option('deli_cafe_copy_87',1);
}
add_action('init','deli_cafe_copy_87',265);
add_action('after_switch_theme','deli_cafe_copy_87',210);

add_action('init',function(){
 if(get_option('deli_cafe_intro_88') || !($id=did('cafes')))return;
 $body=dm($id,'body');
 if(!$body)return;
 $new=strtr($body,[
   'حسب حركة الطلب في مطعمك أو الكافيه الخاص بك.'=>'حسب حركة الطلب.',
   'حسب حركة الطلب في مطعمك أو مقهاك.'=>'حسب حركة الطلب.',
   'قدّم كرواسون سادة مع قهوة الكافيه،'=>'قدّم كرواسون سادة مع قهوة،',
   'قدّم كرواسون سادة مع قهوة المقهى،'=>'قدّم كرواسون سادة مع قهوة،',
 ]);
 if($new!==$body && !update_post_meta($id,'_d_body',wp_slash($new),$body))return;
 update_option('deli_cafe_intro_88',1);
},270);
