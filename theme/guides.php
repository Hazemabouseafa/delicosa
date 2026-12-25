<?php
defined('ABSPATH')||exit;
function deli_groups(){return [
 'products'=>['dough','pastry','bread','desserts','salads','sandwiches','ready-meals','ododo'],
 'foodservice'=>['cafes','hotels','takeaway','distribution','dough','b2b'],
 'resources'=>['literature','recipes','seasonal','planner','faq'],
 'about'=>['quality','contact','export']
];}
function deli_navigation_groups(){
 $groups=deli_groups();
 $groups['foodservice']=array_merge(['b2b'],array_diff($groups['foodservice'],['b2b','dough']));
 return $groups;
}
function deli_guides_install(){
 if(get_option('deli_guides_version'))return;
 $ids=get_option('deli_ids',[]);if(empty($ids['export']))return;
 $rows=[
 'cafes'=>['Cafés & restaurants','المقاهي والمطاعم','4','Build a menu around the busiest moments of your day.','اختر ما تقدمه في كل فترة حسب حركة الطلب في مطعمك أو مقهاك.',
 'Morning coffee|Pair a plain croissant with the house coffee. Offer a sweet pastry as a second choice and track which pairing sells first.
 Lunch service|Use rolls for filled sandwiches and sliced toast for grilled options. Plan the number of portions by sandwich, then work back to the number of packs.
 Afternoon counter|Offer cake by the slice. Use the product sheet to confirm portion count and preparation before planning each batch.',
 'قهوة الصباح|قدّم كرواسون سادة مع قهوة المقهى، وأضف خيارًا من المعجنات الحلوة. سجّل أيهما ينفد أولًا.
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
 'distribution'=>['Distribution partners','شركاء النجاح','bread','Choosing a range for your market? Send your shortlist and delivery needs in one request.','تختار تشكيلة لسوقك؟ أرسل الأصناف واحتياجات التوريد في طلب واحد.',
 'Choose your range|Identify the products for retail shelves or professional kitchens. Include pack sizes and preferred flavours when relevant.
 Plan the shipment|Share the destination, estimated volume, order frequency and preferred delivery point. Ask for minimum quantities and pallet configuration.
 Confirm documentation|List any product sheets, labelling languages or market-specific documents you need. Confirm availability and terms with the team before ordering.',
 'اختر التشكيلة|حدّد أصناف التجزئة أو المطابخ المتخصصة، وأضف أحجام العبوات والنكهات المفضّلة عند الحاجة.
 خطّط للتوريد|أرسل وجهة التسليم والكمية المتوقعة وتكرار الطلب ومكان الاستلام. اطلب الحد الأدنى للكمية وتفاصيل رص الكراتين على الطبالي.
 راجع المستندات|حدّد أوراق المواصفات ولغات الملصقات والمستندات التي يتطلبها سوقك. تأكد من التوافر والشروط مع الفريق قبل الطلب.'],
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
 هل يتوفر التوصيل إلى منطقتي؟|أضف بلدك ونقطة التسليم في الطلب حتى يراجع الفريق إمكانية التوريد.']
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
function deli_directory($pages){
 $used=[];echo '<div class="directoryGrid">';
 foreach(deli_navigation_groups() as $k=>$group){
 echo '<section class="directoryColumn">';dlink($k,'groupName');$used[]=did($k);
 foreach($group as $sub){
  dlink($sub);$used[]=did($sub);
  if($sub==='ododo')deli_retail_links();
 }
 if($k==='about')foreach($pages as $p)if(!in_array($p->ID,$used))dlink($p->ID);
 echo '</section>';}
 echo '</div>';
}
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('guide',dasset('guide.css'),['d-trade'],filemtime(__DIR__.'/guide.css'));},30);


add_action('wp_enqueue_scripts',function(){wp_enqueue_style('deli-nav',dasset('nav.css'),['guide'],filemtime(__DIR__.'/nav.css'));},35);
