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
"Our variety of pastry is special because we use exceptional ingredients. A mix of a devoted team, carefully selected ingredients as well as top-of-the-line equipment and expertise give the perfect result to the equation.

Using our automated system, you can rest assured you will always receive consistent quality that will support your business and elevate your bakery display to a mouth-watering presentation.",

"تتميّز تشكيلتنا من المعجنات بمكوّناتها الاستثنائية. وللوصول إلى النتيجة المثالية، نجمع بين خبرة فريقنا وتفانيه، ومكوّنات نختارها بعناية، وأحدث معدات التصنيع.

بفضل نظام الإنتاج الآلي، تحصل في كل مرة على جودة ثابتة تدعم عملك، وتمنح مخبوزاتك مظهرًا شهيًا يجذب الأنظار إلى واجهة العرض."],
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
    foreach($texts as $key=>[$en,$ar]){
        $id=did($key);
        if(!$id || get_post_type($id)!=='page')return;
        if(get_post_meta($id,'_d_text_imported_24',true))continue;
        add_post_meta($id,'_d_previous_text_24',[get_post_field('post_content',$id,'raw'),dm($id,'body')],true);
        if(!wp_update_post(['ID'=>$id,'post_content'=>wp_slash($en)]))return;
        update_post_meta($id,'_d_body',$ar);
        update_post_meta($id,'_d_text_imported_24',1);
    }
    update_option('deli_text_24',1);
}
add_action('init','deli_catalogue_text_import',120);
add_action('after_switch_theme','deli_catalogue_text_import',70);

function deli_cookie_description(){
    return dtr("Great Taste. Smart Nutrition.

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

نعيد تعريف متعة تناول الكوكيز.");
}

function deli_story($text){
    $parts=preg_split('/\R\s*\R/u',trim($text),2);
    echo wp_kses_post(wpautop($parts[0]));
    if(!empty($parts[1])){
        echo '<details class="storyMore"><summary><span>'.dtr('Read more','اقرأ المزيد').'</span><span>'.dtr('Show less','عرض أقل').'</span></summary>'.wp_kses_post(wpautop($parts[1])).'</details>';
    }
}
