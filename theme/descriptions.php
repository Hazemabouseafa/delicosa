<?php
defined('ABSPATH') || exit;

// Import once into the bilingual page editor, retaining the previous copy.
function deli_catalogue_text_import(){
    if(get_option('deli_text_24') || !get_option('deli_range_23')) return;
    $texts=[
'products'=>[
"We provide our customers with the convenience of a one-stop-shop, as we are constantly engaged in developing new products and ideas. Anything related to bakery or convenience is fertile ground for our creativity.

The essence lies in preparing our products to deliver maximum convenience to our customers, while empowering them to offer the highest quality to their consumers.",

"نجمع لعملائنا كل ما يحتاجونه في مكان واحد، ونواصل تطوير منتجات وأفكار جديدة. فكل ما يتعلق بالمخبوزات أو بتسهيل تحضير الطعام يفتح أمامنا مجالًا للإبداع.

نُعِدّ منتجاتنا لتوفير أكبر قدر من الراحة لعملائنا، ومساعدتهم على تقديم أعلى مستويات الجودة لزبائنهم."],
'pastry'=>[
"Our variety of pastry is special because we use exceptional ingredients. A mix of a devoted team, carefully selected ingredients as well as top-of-the-line equipment and expertise give the perfect result to the equation.",

"تتميّز تشكيلتنا من المعجنات بمكوّناتها الاستثنائية. وللوصول إلى النتيجة المثالية، نجمع بين خبرة فريقنا وتفانيه، ومكوّنات نختارها بعناية، وأحدث معدات التصنيع."],
'bread'=>[
"As bread is so essential, we like to keep it as natural as possible. By not using any preservatives or chemicals, we can easily claim our bread to be healthy and clean-labelled besides the fact that it is enjoyed as any freshly baked bread.

Allow yourself to present an indulgent experience for your consumers without having to go through the hassle of making it from scratch.

At Delicosa®, we present to you a wide variety of breads, loaves and tin toast to allow you to get creative and always keep your customers engaged.",

"لأن الخبز أساسي على كل مائدة، نحرص على أن يظل طبيعيًا قدر الإمكان. نُعدّه دون مواد حافظة أو إضافات كيميائية، لنقدّم خبزًا صحيًا بمكوّنات بسيطة وواضحة، يحتفظ بمذاق الخبز الطازج الخارج من الفرن.

قدّم لعملائك متعة تناول الخبز الطازج دون عناء تحضيره من الصفر.

في ديليكوزا، نقدّم لك تشكيلة واسعة من أنواع الخبز والأرغفة وخبز التوست، لتبدع في التقديم وتفاجئ عملاءك دائمًا بالجديد."],
'desserts'=>[
"Just two steps… no third needed! Serving our desserts and sweets is as simple as thaw and serve. No effort required, yet you’ll deliver the same fresh-made experience every time—thanks to our advanced freezing technology. Effortless service. Guaranteed quality. Irresistible presentation.",

"خطوتان فقط لا ثالث لهما! اترك الحلويات لتذوب من التجميد، ثم قدّمها. بفضل تقنيات التجميد المتطورة لدينا، يستمتع عملاؤك في كل مرة بمذاق الحلويات وكأنها أُعدّت للتو. تقديم سهل، وجودة مضمونة، ومظهر لا يُقاوم."],
'ododo'=>[
"We proudly introduce our retail brand, ODODO®. With ODODO®’s retail range, the bakery experience is no longer limited to shops—it now lives in your home. Imagine the aroma of a fresh bakery straight from your oven, unmatched by any store.

Our products are designed not only to deliver ultimate freshness and convenience, but also to inspire creativity. With ODODO®, you can transform every bake into a masterpiece, presenting our products in unique ways that showcase your talent and passion.

At ODODO®, we believe freshness, innovation, and quality should be accessible to every household—redefining what bakery truly means.",

"نقدّم بفخر أودودو، علامتنا التجارية لمنتجات التجزئة. مع تشكيلة أودودو، تنتقل تجربة المخبز إلى بيتك. تخيّل رائحة المخبوزات الطازجة وهي تخرج من فرنك، برائحة لا يضاهيها أي مخبز.

صمّمنا منتجاتنا لتمنحك الطزاجة وسهولة التحضير وتلهمك الإبداع. مع أودودو، يمكنك تحويل كل قطعة إلى تحفة وتقديمها بأسلوبك الخاص الذي يعكس موهبتك وشغفك.

في أودودو، نؤمن بأن الطزاجة والابتكار والجودة يجب أن تكون في متناول كل بيت، لنقدّم مفهومًا جديدًا لتجربة الخَبز."],
'dough'=>[
"Let your creativity flourish and focus on the finished product without worrying about the work that goes into preparation.

We make the laminated dough sheets for you, saving you time and effort and giving you room to create something distinctive.

With Delicosa’s laminated dough sheets, you can shape, size and fill each product to suit your own standards and production needs.

Leave the dough preparation to us and focus on creating a memorable experience for your customers.",

"أطلق العنان لإبداعك، وركّز على المنتج النهائي دون الحاجة إلى القلق بشأن أعباء التحضير والتجهيز.

نحن نتولى عنك تصنيع رقائق العجين المورّق، لنوفر عليك الوقت والجهد، ونترك لك مساحة الإبداع والتميز.

باستخدام رقائق العجين المورّق من ديليكوزا، يمكنك تشكيل المنتجات وتحديد أحجامها وحشوها وفقًا لمعاييرك الخاصة ومتطلباتك الإنتاجية.

لا تشغل بالك بتجهيز العجين، بل ركّز على ابتكار تجربة مميزة يستمتع بها عملاؤك."]
    ];
    if(!deli_write_descriptions($texts,'24'))return;
    update_option('deli_text_24',1);
}
add_action('init','deli_catalogue_text_import',120);
add_action('after_switch_theme','deli_catalogue_text_import',70);

function deli_cookie_description($ar=null){
    $ar=$ar??da();
    $custom=dm(did('ododo'),$ar?'dry_ar':'dry_en');
    if($custom!=='')return $custom;
    return ["Great Taste. Smart Nutrition.

At DELICOSA FOOD INDUSTRIES, we believe that better nutrition should never come at the expense of great taste.

Our Protein Cookies are developed to combine the delicious experience of traditional cookies with the added nutritional value of protein.

Crafted with carefully selected ingredients and developed through specialized formulations, our protein cookies deliver an enjoyable taste, satisfying texture, and a convenient protein-enriched snack.

With a variety of flavors and innovative product concepts, we aim to bring together taste, quality, and nutrition in every bite.

DELICOSA FOOD INDUSTRIES
Redefining the Way You Enjoy Cookies.",
"مذاق رائع وتغذية ذكية.

في ديليكوزا للصناعات الغذائية، نؤمن بأن التغذية الأفضل يجب ألا تأتي أبدًا على حساب المذاق المميز.

تم تطوير كوكيز البروتين لدينا ليجمع بين متعة تناول الكوكيز التقليدي والقيمة الغذائية الإضافية للبروتين.

ومن خلال تركيبات مدروسة ومكونات مختارة بعناية، نقدم كوكيز يتميز بمذاق شهي وقوام ممتع، ليكون وجبة خفيفة غنية بالبروتين ومناسبة لأنماط الحياة العصرية.

ومع تنوع النكهات والأفكار المبتكرة، نسعى إلى الجمع بين المذاق والجودة والقيمة الغذائية في كل قطعة.

نعيد تعريف متعة تناول الكوكيز."][(int)$ar];
}

function deli_story($text){
    $parts=preg_split('/\R\s*\R/u',trim($text),2);
    echo wp_kses_post(wpautop($parts[0]));
    if(!empty($parts[1])){
        echo '<details class="storyMore"><summary><span>'.dtr('Read more','اقرأ المزيد').'</span><span>'.dtr('Show less','عرض أقل').'</span></summary>'.wp_kses_post(wpautop($parts[1])).'</details>';
    }
}

function deli_write_descriptions($texts,$version){
    foreach($texts as $key=>[$en,$ar]){
        $id=did($key);
        if(!$id || get_post_type($id)!=='page')return false;
        if(get_post_meta($id,'_d_text_imported_'. $version,true))continue;
        add_post_meta($id,'_d_previous_text_'. $version,[get_post_field('post_content',$id,'raw'),dm($id,'body')],true);
        $page=['ID'=>$id,'post_content'=>wp_slash($en)];
        if($key==='sandwiches' && get_post_field('post_title',$id,'raw')==='Sandwich')$page['post_title']='Sandwiches';
        if(!wp_update_post($page))return false;
        update_post_meta($id,'_d_body',$ar);
        update_post_meta($id,'_d_text_imported_'. $version,1);
    }
    return true;
}

function deli_food_range_25(){
    if(get_option('deli_food_range_25') || !get_option('deli_text_24'))return;
    $texts=[
'sandwiches'=>[
"CONVENIENCE MEETS CULINARY CREATIVITY.

More than a sandwich. A complete food experience.

At DELICOSA FOOD INDUSTRIES, we combine quality ingredients, creative fillings, and expert food manufacturing to develop a diverse range of sandwiches designed for today’s fast-paced lifestyle.

From classic combinations to distinctive flavor creations, our sandwich range brings together carefully selected breads, delicious fillings, and consistent product quality.

With flexible product development and customized manufacturing solutions, we create sandwich concepts that meet different market needs, customer preferences, and business requirements.

CRAFTED FOR CONVENIENCE. CREATED FOR GREAT TASTE.",
"سهولة التناول تلتقي بإبداع الطهي.

أكثر من مجرد ساندويتش. تجربة طعام متكاملة.

في ديليكوزا للصناعات الغذائية، نجمع بين المكونات عالية الجودة والحشوات المبتكرة وخبرتنا في التصنيع الغذائي لنطوّر تشكيلة متنوعة من الساندويتشات تناسب إيقاع الحياة السريع.

من التوليفات الكلاسيكية إلى النكهات المبتكرة، تجمع ساندويتشاتنا بين أنواع الخبز المختارة بعناية والحشوات الشهية والجودة الثابتة في كل مرة.

بفضل مرونتنا في تطوير المنتجات وقدرتنا على تخصيص حلول التصنيع، نبتكر ساندويتشات تلبي احتياجات الأسواق المختلفة وتفضيلات العملاء ومتطلبات كل نشاط تجاري.

صنعناها لسهولة التناول، وأبدعناها لمذاق رائع."],
'ready-meals'=>[
"ENGINEERED FOR QUALITY. CREATED FOR CONVENIENCE.

Transforming Food Innovation into Complete Meal Solutions.

At DELICOSA FOOD INDUSTRIES, we redefine modern food manufacturing through the development of innovative ready-meal solutions that combine culinary excellence, manufacturing precision, and exceptional product quality.

From concept development and recipe formulation to production and packaging, we bring together the expertise and capabilities required to transform food concepts into commercially successful products.

Our approach is driven by a deep understanding of consumer expectations, evolving food trends, and the growing demand for convenient, reliable, and high-quality meal solutions.

Through innovation, manufacturing flexibility, and uncompromising attention to detail, we create products that deliver more than convenience — they deliver consistency, value, and an exceptional food experience.

FROM FOOD CONCEPTS TO MARKET-READY SOLUTIONS.",
"هندسة للجودة.. وابتكار لسهولة الحياة.

نحوّل الابتكار الغذائي إلى حلول متكاملة للوجبات.

في ديليكوزا للصناعات الغذائية، نعيد تعريف مفهوم التصنيع الغذائي الحديث من خلال تطوير حلول مبتكرة للوجبات الجاهزة، تجمع بين التميز في إعداد الطعام ودقة التصنيع والارتقاء بجودة المنتجات.

بدءًا من تطوير الأفكار وتصميم التركيبات والوصفات، وصولًا إلى التصنيع والتعبئة والتغليف، نوظف خبراتنا وقدراتنا لتحويل المفاهيم الغذائية إلى منتجات ذات قيمة تجارية وتنافسية.

ينطلق نهجنا من فهم عميق لتطلعات المستهلكين، واتجاهات صناعة الأغذية المتطورة، والطلب المتزايد على حلول غذائية عملية وموثوقة وعالية الجودة.

ومن خلال الابتكار ومرونة التصنيع والاهتمام بأدق التفاصيل، نقدم منتجات تتجاوز مفهوم سهولة التناول، لتصنع قيمة حقيقية وتجربة غذائية متميزة.

من الفكرة الغذائية إلى المنتج الجاهز للمنافسة في السوق."]
    ];
    if(!deli_write_descriptions($texts,'25'))return;
    $order=5;
    foreach(['chip'=>['Chocolate Chip','بقطع الشوكولاتة'],'double'=>['Double Chocolate','بالشوكولاتة المزدوجة']] as $flavour=>[$en,$ar]){
        foreach([250=>'٢٥٠',500=>'٥٠٠'] as $grams=>$arabic){
            $slug="ododo-dough-$flavour-$grams";
            $position=$order++;
            if(get_page_by_path($slug,OBJECT,'d_product'))continue;
            $id=wp_insert_post([
                'post_type'=>'d_product','post_status'=>'publish','post_name'=>$slug,'menu_order'=>$position,
                'post_title'=>"$en Cookie Dough · $grams g",
                'post_content'=>"ODODO frozen $en cookie dough in a $grams g pack.",
                'meta_input'=>[
                    '_d_key'=>$slug,'_d_cat'=>'ododo','_d_line'=>'dough','_d_pic'=>$slug,
                    '_d_arabic'=>"عجينة كوكيز $ar · $arabic جم",
                    '_d_body'=>"عجينة كوكيز أودودو المجمدة $ar في عبوة وزنها $arabic جم.",
                    '_d_weight'=>"$grams g",'_d_weight_ar'=>"$arabic جم"
                ]
            ]);
            if(!$id)return;
        }
    }
    update_option('deli_food_range_25',1);
}
add_action('init','deli_food_range_25',130);
add_action('after_switch_theme','deli_food_range_25',80);

function deli_quality_text_27(){
    if(get_option('deli_quality_text_27') || !did('quality'))return;
    $en="QUALITY IS BUILT INTO EVERYTHING WE DO

Beyond Standards. Driven by Excellence.

At DELICOSA FOOD INDUSTRIES, quality is not simply a requirement; it is the foundation of our identity and the driving force behind everything we create.

We believe that exceptional food products are the result of uncompromising standards, precision, and responsibility at every stage of production.

From raw material selection and supplier evaluation to manufacturing processes, quality control, packaging, and final product delivery, every step is carefully managed to ensure consistency, reliability, and food safety.

Through continuous improvement, advanced manufacturing technologies, and a strong quality-focused culture, we strive to exceed expectations and deliver products that earn the trust of our customers and partners.

Our commitment is simple: to never compromise on the standards that define who we are.

DELICOSA FOOD INDUSTRIES
Excellence Is Not What We Promise. It Is What We Deliver.";
    $ar="الجودة جزء من كل ما نقوم به

في ديليكوزا للصناعات الغذائية، الجودة ليست مجرد متطلب، بل هي أساس هويتنا والقوة المحركة لكل ما نبتكره ونقدمه.

نؤمن بأن المنتجات الغذائية الاستثنائية هي نتاج معايير لا تقبل التهاون، ودقة في التنفيذ، ومسؤولية في كل مرحلة من مراحل التصنيع.

بدءًا من اختيار الخامات وتقييم الموردين، مرورًا بعمليات التصنيع والرقابة على الجودة والتعبئة والتغليف، وصولًا إلى تسليم المنتج النهائي، تتم إدارة كل خطوة بعناية لضمان ثبات الجودة والموثوقية وسلامة الغذاء.

ومن خلال التطوير المستمر، وتوظيف تقنيات التصنيع الحديثة، وترسيخ ثقافة مؤسسية قائمة على الجودة، نسعى دائمًا إلى تجاوز التوقعات واكتساب ثقة عملائنا وشركائنا.

التزامنا واضح: لا مساومة على المعايير التي تحدد هويتنا.

ديليكوزا للصناعات الغذائية
التميز ليس مجرد وعد نقدمه، بل حقيقة نلتزم بتقديمها.";
    if(deli_write_descriptions(['quality'=>[$en,$ar]],'27'))update_option('deli_quality_text_27',1);
}
add_action('init','deli_quality_text_27',150);
add_action('after_switch_theme','deli_quality_text_27',100);

// Apply catalogue changes once. Later edits and republished meals remain intact.
function deli_update_dough_29(){
    if(get_option('deli_dough_29') || !get_option('deli_retail_28'))return;
    $id=did('pastry');
    if(!$id)return;
    $english=get_post_field('post_content',$id,'raw');
    $arabic=dm($id,'body');
    $en=trim(preg_replace('/Using our automated system,[^\r\n]*?mouth-watering presentation\./u','',$english));
    $ar=trim(preg_replace('/بفضل نظام الإنتاج الآلي،[^\r\n]*?إلى واجهة العرض\./u','',$arabic));
    if($en!==$english && !wp_update_post(['ID'=>$id,'post_content'=>wp_slash($en)]))return;
    if($ar!==$arabic)update_post_meta($id,'_d_body',wp_slash($ar));

    foreach(['light'=>['White Cookie Dough','عجينة كوكيز بيضاء',901],'dark'=>['Dark Cookie Dough','عجينة كوكيز سوداء',902]] as $tone=>[$title,$name,$order]){
        $slug='cookie-dough-'.$tone;
        if(get_page_by_path($slug,OBJECT,'d_product'))continue;
        if(!wp_insert_post(['post_type'=>'d_product','post_status'=>'publish','post_title'=>$title,
            'post_name'=>$slug,'menu_order'=>$order,'meta_input'=>['_d_key'=>$slug,'_d_cat'=>'dough',
                '_d_arabic'=>$name,'_d_pic'=>'white-cookie-'.$tone,'_d_illustrated'=>1]]))return;
    }
    $meals=get_posts(['post_type'=>'d_product','post_status'=>'publish','posts_per_page'=>-1,
        'meta_key'=>'_d_cat','meta_value'=>'ready-meals','fields'=>'ids']);
    foreach($meals as $meal){
        if(!wp_update_post(['ID'=>$meal,'post_status'=>'draft']))return;
    }
    update_option('deli_dough_29',1);
}
add_action('init','deli_update_dough_29',170);
add_action('after_switch_theme','deli_update_dough_29',120);

function deli_catalogue_31(){
    if(get_option('deli_catalogue_31') || !get_option('deli_retail_30'))return;
    $dough=[
        'dark'=>['Double Chocolate Cookie Dough - 50 g','عجينة كوكيز دبل شوكولاتة - 50 جم'],
        'light'=>['Chocolate Chip Cookie Dough - 50 g','عجينة كوكيز بقطع الشوكولاتة - 50 جم']
    ];
    foreach($dough as $tone=>[$title,$arabic]){
        $item=get_page_by_path('cookie-dough-'.$tone,OBJECT,'d_product');
        if(!$item || dm($item->ID,'cat')!=='dough')continue;
        if(!wp_update_post(['ID'=>$item->ID,'post_title'=>$title,'meta_input'=>[
            '_d_arabic'=>$arabic,'_d_weight'=>'50 g','_d_weight_ar'=>'50 جم'
        ]]))return;
    }
    $slug='ready-meal';
    if(!get_page_by_path($slug,OBJECT,'d_product')){
        if(!wp_insert_post([
            'post_type'=>'d_product','post_status'=>'publish','post_name'=>$slug,'post_title'=>'Ready Meal',
            'meta_input'=>['_d_key'=>$slug,'_d_cat'=>'ready-meals','_d_arabic'=>'وجبة جاهزة','_d_pic'=>'cat-blank']
        ]))return;
    }
    if(dm(did('ready-meals'),'pic')==='illustration-24')update_post_meta(did('ready-meals'),'_d_pic','cat-blank');
    update_option('deli_catalogue_31',1);
}
add_action('init','deli_catalogue_31',200);
add_action('after_switch_theme','deli_catalogue_31',150);

function deli_pastry_32(){
    if(get_option('deli_pastry_32') || !get_option('deli_catalogue_31'))return;
    $names=[
        'range-danish-mesh'=>['Danish','دانش'],
        'range-raspberry-fold'=>['Berry Pie','فطيرة توت'],
        'range-chelsea-bun'=>['Chelsea Bun','تشيلسي بان'],
        'range-frozen-baked-croissant'=>['Plain Croissant','كرواسون سادة']
    ];
    $ids=get_option('deli_ids',[]);
    foreach($names as $slug=>[$en,$ar]){
        $item=get_page_by_path($slug,OBJECT,'d_product');
        if(!$item || dm($item->ID,'cat')!=='pastry')continue;
        if(!wp_update_post(['ID'=>$item->ID,'post_title'=>$en,'meta_input'=>['_d_arabic'=>$ar]]))return;
        if($slug==='range-frozen-baked-croissant')$ids[$slug]=$item->ID;
    }
    update_option('deli_ids',$ids);
    foreach(['sweet','croissant'] as $key){
        $id=did($key);
        if($id && get_post_type($id)==='d_product' && dm($id,'cat')==='pastry' && get_post_status($id)==='publish'){
            if(!wp_update_post(['ID'=>$id,'post_status'=>'draft']))return;
        }
    }
    update_option('deli_pastry_32',1);
}
add_action('init','deli_pastry_32',210);
add_action('after_switch_theme','deli_pastry_32',160);

function deli_ready_meals_33(){
    if(get_option('deli_ready_meals_33') || !get_option('deli_pastry_32'))return;
    $meals=[
        'gratin'=>['Baked Chicken with Potato Gratin','دجاج بالفرن مع جراتان البطاطس'],
        'fries'=>['Grilled Chicken Strips with Fries','شرائح دجاج مشوية مع بطاطس مقلية'],
        'rice'=>['Chicken in Red Sauce with Rice','دجاج بالصلصة الحمراء مع الأرز'],
        'cutlet'=>['Breaded Chicken with Mashed Potatoes','دجاج بانيه مع بطاطس مهروسة']
    ];
    $order=0;
    foreach($meals as $key=>[$title,$name]){
        $order++;
        $slug='meal-'.$key;
        if(get_page_by_path($slug,OBJECT,'d_product'))continue;
        if(!wp_insert_post(['post_type'=>'d_product','post_status'=>'publish','menu_order'=>$order,
            'post_name'=>$slug,'post_title'=>$title,'meta_input'=>['_d_key'=>$slug,'_d_pic'=>$slug,
            '_d_arabic'=>$name,'_d_cat'=>'ready-meals','_d_illustrated'=>1]]))return;
    }
    $old=get_page_by_path('ready-meal',OBJECT,'d_product');
    if($old && $old->post_status==='publish' && $old->post_title==='Ready Meal' && dm($old->ID,'arabic')==='وجبة جاهزة'
        && dm($old->ID,'cat')==='ready-meals' && dm($old->ID,'pic')==='cat-blank' && !has_post_thumbnail($old->ID)){
        if(!wp_update_post(['ID'=>$old->ID,'post_status'=>'draft']))return;
    }
    if(dm(did('ready-meals'),'pic')==='cat-blank')update_post_meta(did('ready-meals'),'_d_pic','meal-fries');
    update_option('deli_ready_meals_33',1);
}
add_action('init','deli_ready_meals_33',220);
add_action('after_switch_theme','deli_ready_meals_33',170);


function deli_filled_cookie_dough_44(){
    if(get_option('deli_filled_dough_44') || !get_option('deli_ready_meals_33'))return;
    $croissant=get_page_by_path('range-croissant-dough',OBJECT,'d_product');
    if($croissant && dm($croissant->ID,'cat')==='dough'){
        if(!wp_update_post(['ID'=>$croissant->ID,'post_title'=>'Croissant','meta_input'=>['_d_arabic'=>'كرواسون']]))return;
    }
    $light=get_page_by_path('cookie-dough-light',OBJECT,'d_product');
    $image=$light?get_post_thumbnail_id($light):0;
    $pic=($light?dm($light->ID,'pic'):'')?:'white-cookie-light';
    foreach(['nutella'=>['Nutella','نوتيلا',903],'lotus'=>['Lotus','لوتس',904]] as $key=>[$en,$ar,$order]){
        $slug='cookie-dough-'.$key;
        if(get_page_by_path($slug,OBJECT,'d_product'))continue;
        $meta=['_d_key'=>$slug,'_d_cat'=>'dough','_d_pic'=>$pic,'_d_illustrated'=>1,
            '_d_weight'=>'50 g','_d_weight_ar'=>'50 جم',
            '_d_arabic'=>"عجينة كوكيز بقطع الشوكولاتة - 50 جم (حشو $ar)"];
        if($image)$meta['_thumbnail_id']=$image;
        if(!wp_insert_post(['post_type'=>'d_product','post_status'=>'publish','post_name'=>$slug,
            'post_title'=>"Chocolate Chip Cookie Dough - 50 g ($en Filling)",'menu_order'=>$order,'meta_input'=>$meta]))return;
    }
    update_option('deli_filled_dough_44',1);
}
add_action('init','deli_filled_cookie_dough_44',230);
add_action('after_switch_theme','deli_filled_cookie_dough_44',180);

function deli_quality_ar_74(){
    if(get_option('deli_quality_ar_74') || !get_option('deli_quality_text_27'))return;
    $id=did('quality');
    if(!$id)return;
    $text=<<<'AR'
الجودة جزء من كل ما نقوم به

نتجاوز المعايير، ويقودنا التميّز.

في ديليكوزا للصناعات الغذائية، تتجاوز الجودة كونها متطلبًا. فهي أساس هويتنا والقوة التي تدفعنا في كل ما نبتكره.

نؤمن بأن المنتجات الغذائية الاستثنائية ثمرة معايير لا نقبل المساومة عليها، ودقة في التنفيذ، وشعور بالمسؤولية في كل مرحلة من مراحل الإنتاج.

ندير كل خطوة بعناية لضمان ثبات الجودة والموثوقية وسلامة الغذاء، بدءًا من اختيار الخامات وتقييم الموردين، مرورًا بالتصنيع ومراقبة الجودة والتعبئة والتغليف، وصولًا إلى تسليم المنتج النهائي.

ومن خلال التحسين المستمر، واستخدام تقنيات التصنيع المتقدمة، وترسيخ ثقافة تضع الجودة في صميم عملنا، نسعى إلى تجاوز التوقعات وتقديم منتجات تكسب ثقة عملائنا وشركائنا.

التزامنا واضح، فلا نساوم أبدًا على المعايير التي تحدد هويتنا.

ديليكوزا للصناعات الغذائية
التميّز ليس مجرد وعد نقطعه، بل هو ما نقدّمه.
AR;
    $old=dm($id,'body');
    if($old!==$text){
        add_post_meta($id,'_d_previous_ar_74',wp_slash($old),true);
        if(!update_post_meta($id,'_d_body',wp_slash($text)))return;
    }
    update_option('deli_quality_ar_74',1);
}
add_action('init','deli_quality_ar_74',255);
add_action('after_switch_theme','deli_quality_ar_74',205);

function deli_translate_company_retail_77(){
    if(get_option('deli_company_retail_ar_77') || !get_option('deli_retail_28'))return;
    $copy=[
        'about'=>deli_about_text(true),
        'ododo'=><<<'AR'
نقدّم بفخر أودودو®، علامتنا التجارية لقطاع التجزئة. مع تشكيلة أودودو®، أصبح بإمكانك أن تعيش تجربة المخبز في منزلك. تخيّل رائحة المخبوزات الطازجة وهي تخرج من فرنك، رائحة لا يضاهيها ما تجده في أي متجر.

صمّمنا منتجاتنا لتمنحك أقصى درجات الطزاجة وسهولة التحضير، وتُلهمك الإبداع في الوقت نفسه. مع أودودو®، يمكنك أن تحوّل كل ما تخبزه إلى تحفة فنية، وأن تقدّم منتجاتنا بطرق مبتكرة تُبرز موهبتك وشغفك.

في أودودو®، نؤمن بأن الطزاجة والابتكار والجودة يجب أن تكون في متناول كل أسرة. وهكذا نعيد تعريف تجربة الخَبز.
AR,
        'ododo-dry'=><<<'AR'
مذاق رائع. تغذية ذكية.

في ديليكوزا للصناعات الغذائية، نؤمن بأن التغذية الأفضل يجب ألّا تأتي أبدًا على حساب المذاق الرائع.

طوّرنا بروتين كوكيز لنجمع بين متعة تناول الكوكيز التقليدي والقيمة الغذائية الإضافية التي يمنحها البروتين.

نختار المكوّنات بعناية ونطوّر تركيبات خاصة تمنح الكوكيز مذاقًا شهيًا وقوامًا مُرضيًا، لتستمتع بوجبة خفيفة معزّزة بالبروتين يسهل تناولها في أي وقت.

ومن خلال نكهات متنوعة وأفكار مبتكرة للمنتجات، نسعى إلى الجمع بين المذاق والجودة والقيمة الغذائية في كل قضمة.

ديليكوزا للصناعات الغذائية
نعيد تعريف متعة تناول الكوكيز.
AR,
        'ododo-dough'=>'اختر عجينة الكوكيز المجمدة بقطع الشوكولاتة أو عجينة الدبل شوكولاتة. تتوفّر كل نكهة في عبوتين، 250 جم و500 جم.'
    ];
    foreach($copy as $key=>$text){
        $id=did($key);
        if(!$id)return;
        $old=dm($id,'body');
        if($old===$text)continue;
        add_post_meta($id,'_d_previous_ar_77',wp_slash($old),true);
        if(!update_post_meta($id,'_d_body',wp_slash($text)))return;
    }
    update_option('deli_company_retail_ar_77',1);
}
add_action('init','deli_translate_company_retail_77',260);
add_action('after_switch_theme','deli_translate_company_retail_77',210);
