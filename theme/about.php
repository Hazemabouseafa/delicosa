<?php
defined('ABSPATH') || exit;

function deli_about_text($arabic) {
    return $arabic ? <<<'AR'
ديليكوزا للصناعات الغذائية

حلول متكاملة للتصنيع الغذائي

تأسست ديليكوزا® للصناعات الغذائية عام 2023، وهي شركة متكاملة متخصصة في تطوير وإنتاج تشكيلة متنوعة من المنتجات الغذائية عالية الجودة، تشمل المخبوزات والمعجنات والحلويات والمخبوزات المجمدة والحلول الغذائية الجاهزة للتحضير.

يدفعنا شغفنا بالابتكار ورؤيتنا الواضحة إلى طرح فئات جديدة من المنتجات، واستثمار فرص لم تُستغل بعد في السوق، وإرساء معايير جديدة في صناعة الأغذية في مصر.

نعتمد على تقنيات تصنيع متطورة، وخامات عالية الجودة نختارها بعناية، وخبرة تسويقية واسعة، وأنظمة متينة لإدارة الجودة. وبفضل هذه المقومات، نلتزم بتقديم منتجات مبتكرة تجمع بين الجودة الاستثنائية وسهولة الاستخدام والقيمة الحقيقية.

في ديليكوزا®، يمتد عملنا إلى ما هو أبعد من التصنيع. نطوّر المنتجات، ونبني علامات تجارية رائدة، ونبتكر حلولًا غذائية متكاملة تواكب احتياجات المستهلكين المتغيّرة وتحقق قيمة مستدامة لعملائنا وشركائنا.

ديليكوزا للصناعات الغذائية
الابتكار في كل منتج. والتميّز في كل تفصيلة.
AR
    : <<<'EN'
DELICOSA FOOD INDUSTRIES

Integrated Food Manufacturing Solutions

Established in 2023, Delicosa® Food Industries is an integrated food manufacturing company specializing in the development and production of a diverse range of high-quality food products, from bakery and pastry to desserts, frozen bakery, and ready-to-prepare food solutions.

Driven by passion, innovation, and a clear vision, we strive to introduce new product categories, develop untapped market opportunities, and set new benchmarks in the Egyptian food industry.

Through advanced manufacturing technologies, carefully selected premium raw materials, strong marketing expertise, and robust quality management systems, we are committed to delivering innovative products that combine exceptional quality, convenience, and value.

At Delicosa®, we go beyond manufacturing. We develop products, build leading brands, and create integrated food solutions that meet evolving consumer needs and bring lasting value to our customers and partners.

DELICOSA FOOD INDUSTRIES – Innovation in Every Product. Excellence in Every Detail.
EN;
}

// Migrate each language independently, only if it still matches the 2.0 starter copy.
function deli_company_update() {
    if (get_option('deli_company_21') || !($id = did('about')) || !get_post($id)) return;
    $english = get_post_field('post_content', $id, 'raw');
    $arabic = dm($id, 'body');
    if (md5($english) === '2282a7b282e0e5ed206e11caf28ce1ea' && !wp_update_post(['ID'=>$id, 'post_content'=>deli_about_text(false)])) return;
    if (md5($arabic) === 'f89af0eacfb2c9a339ef8f5016221d5f') update_post_meta($id, '_d_body', deli_about_text(true));
    foreach (get_posts(['post_type'=>['page','d_product','d_recipe'], 'posts_per_page'=>-1, 'post_status'=>'any',
        'meta_query'=>[['key'=>['_d_arabic','_d_body','_d_ingredients_ar'], 'compare_key'=>'IN', 'value'=>'دليكوسا', 'compare'=>'LIKE']]]) as $post) {
        foreach (['arabic','body','ingredients_ar'] as $key) {
            $value = dm($post->ID, $key);
            if (is_string($value) && str_contains($value, 'دليكوسا')) {
                update_post_meta($post->ID, '_d_'.$key, wp_slash(str_replace('دليكوسا','ديليكوزا',$value)));
            }
        }
    }
    update_option('deli_company_21', 1);
}
add_action('init','deli_company_update',100);
