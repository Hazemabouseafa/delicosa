<?php
defined('ABSPATH') || exit;

add_filter('post_type_labels_d_product', function($labels){
    $labels->search_items = 'بحث المنتجات';
    $labels->not_found = 'لم نجد منتجات مطابقة. جرّب قسمًا آخر أو غيّر كلمة البحث.';
    return $labels;
});
function deli_editor_category() {
    $key = sanitize_key($_GET['d_section'] ?? '');
    return in_array($key, deli_groups()['products'], true) ? $key : '';
}
function deli_editor_name($cat) {
    return dm(did($cat),'arabic') ?: dt($cat);
}
add_action('admin_enqueue_scripts', function(){
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'd_product') return;
    wp_enqueue_style('deli-packets',dasset('packets.css'),[],filemtime(__DIR__.'/packets.css'));
    wp_enqueue_style('deli-editor', dasset('product-editor.css'), [], filemtime(__DIR__.'/product-editor.css'));
    if ($screen->base !== 'post') return;
    wp_enqueue_media();
    wp_enqueue_script('deli-editor', dasset('product-editor.js'), ['media-editor'], filemtime(__DIR__.'/product-editor.js'), true);
});

add_action('all_admin_notices', function(){
    if (get_current_screen()->id !== 'edit-d_product') return;
    $selected = deli_editor_category();
    $list = admin_url('edit.php?post_type=d_product');
    $new = admin_url('post-new.php?post_type=d_product');
    ?>
    <div class="dcLibrary" dir="rtl">
      <div class="dcLine"><h2>إدارة المنتجات</h2>
      <?php if(current_user_can('edit_posts')): ?><a class="dcAction" href="<?=esc_url(add_query_arg('d_section',$selected,$new))?>"><span class="dashicons dashicons-plus-alt2"></span> إضافة منتج <?= $selected ? 'في '.esc_html(deli_editor_name($selected)) : '' ?></a><?php endif;?></div>
      <nav aria-label="تصفية المنتجات حسب القسم">
      <?php foreach(array_merge([''],deli_groups()['products']) as $cat): ?>
        <a <?= $selected===$cat?'aria-current="page"':'' ?> href="<?=esc_url($cat?add_query_arg('d_section',$cat,$list):$list)?>"><?=esc_html($cat?deli_editor_name($cat):'كل الأقسام')?></a>
      <?php endforeach; ?>
      </nav>
      <small>ابحث بالاسم العربي أو الإنجليزي أو كود المنتج أو الباركود. اضغط على الاسم أو الصورة للتعديل.</small>
    </div>
    <?php
});
add_action('restrict_manage_posts',function($type,$where){
    if ($type==='d_product' && $where==='top' && deli_editor_category())
        echo '<input type="hidden" name="d_section" value="'.esc_attr(deli_editor_category()).'">';
},10,2);
add_action('pre_get_posts',function($q){
    if (!$q->is_main_query() || $q->get('post_type')!=='d_product' || ($GLOBALS['pagenow']??'')!=='edit.php') return;
    if ($cat=deli_editor_category()) $q->set('meta_query',[['key'=>'_d_cat','value'=>$cat]]);
});
add_filter('posts_search', function($sql,$q){
    if (!$q->is_main_query() || $q->get('post_type')!=='d_product' || ($GLOBALS['pagenow']??'')!=='edit.php' || !$q->get('s')) return $sql;
    global $wpdb;
    $like='%'.$wpdb->esc_like($q->get('s')).'%';
    return $wpdb->prepare(" AND ({$wpdb->posts}.post_title LIKE %s OR EXISTS
        (SELECT 1 FROM {$wpdb->postmeta} dm WHERE dm.post_id={$wpdb->posts}.ID
         AND dm.meta_key IN ('_d_arabic','_d_sku','_d_sku_ar','_d_gtin') AND dm.meta_value LIKE %s)) ",$like,$like);
},10,2);
add_filter('manage_d_product_posts_columns',function($columns){
    return ['cb'=>$columns['cb'],'dc_pic'=>'الصورة','title'=>'Product name','dc_ar'=>'الاسم بالعربية','dc_cat'=>'القسم','dc_sku'=>'SKU','date'=>$columns['date']];
});
add_action('manage_d_product_posts_custom_column', function($col,$id){
    $cat=dm($id,'cat');
    if($col==='dc_pic') echo '<a href="'.esc_url(get_edit_post_link($id)).'" aria-label="تعديل الصورة">'.deli_editor_preview($id).'</a>';
    if($col==='dc_ar') echo '<a dir="rtl" href="'.esc_url(get_edit_post_link($id)).'">'.esc_html(dm($id,'arabic')?:'إضافة الترجمة').'</a>';
    if($col==='dc_cat' && $cat) echo '<a href="'.esc_url(add_query_arg('d_section',$cat,admin_url('edit.php?post_type=d_product'))).'">'.esc_html(deli_editor_name($cat)).'</a>';
    if($col==='dc_sku') echo esc_html(dm($id,'sku')?:'—');
},10,2);

function deli_editor_preview($id, $fallback=false) {
    if(!$fallback && has_post_thumbnail($id)) return get_the_post_thumbnail($id,'medium');
    if($pack=(int)dm($id,'pack')) return '<span class="packet pack'.$pack.'"></span>';
    if(dm($id,'pic')) return '<img src="'.esc_url(deli_product_art($id,true)).'" alt="" loading="lazy">';
    return '<span class="dashicons dashicons-format-image"></span>';
}
add_action('add_meta_boxes_d_product',function(){
    remove_meta_box('postimagediv','d_product','side');
    remove_meta_box('pageparentdiv','d_product','side');
},99);
add_action('edit_form_top', function($post){
    if ($post->post_type!=='d_product') return;
    remove_post_type_support('d_product','editor');
    remove_post_type_support('d_product','title');
});
add_action('edit_form_after_title',function($post){
    if ($post->post_type!=='d_product') return;
    $id=$post->ID;
    $cat=dm($id,'cat') ?: deli_editor_category();
    $thumb=get_post_thumbnail_id($id);
    wp_nonce_field('dedit','dnonce');
    ?>
    <div class="dcEditor" dir="rtl">
      <div class="dcLine"><h2>بيانات المنتج</h2>
      <?php if ($post->post_status==='publish'): ?><div><a href="<?=esc_url(durl($id,true))?>" target="_blank" rel="noopener">معاينة بالعربية ↗</a> · <a href="<?=esc_url(durl($id,false))?>" target="_blank" rel="noopener">English ↗</a></div><?php endif; ?></div>
      <fieldset><legend>القسم</legend><div class="dcSections">
      <?php foreach(deli_groups()['products'] as $key): ?>
        <label><input type="radio" name="dcat" value="<?=esc_attr($key)?>" <?php checked($key,$cat);?>><span><?=esc_html(deli_editor_name($key))?></span></label>
      <?php endforeach; ?></div></fieldset>
      <label id="dcRetail" <?=$cat==='ododo'?'':'hidden'?>>مجموعة أودودو
        <select name="deli_line">
          <option value="dry" <?php selected(deli_retail_line($id),'dry');?>>PROTEIN COOKIES · كوكيز البروتين</option>
          <option value="dough" <?php selected(deli_retail_line($id),'dough');?>>DOUGH COOKIES · عجينة الكوكيز</option>
        </select>
      </label>
      <div class="dcMain">
        <div class="dcPhoto">
          <strong>صورة المنتج</strong>
          <div id="dcPreview"><?=deli_editor_preview($id)?></div>
          <template id="dcOriginal"><?=deli_editor_preview($id,true)?></template>
          <input type="hidden" name="_thumbnail_id" id="_thumbnail_id" value="<?=esc_attr($thumb?:-1)?>">
          <?php if(current_user_can('upload_files')):?>
          <button id="dcPick" type="button" class="dcAction">رفع أو اختيار صورة</button>
          <button id="dcReset" type="button" class="button-link" <?=$thumb?'':'hidden'?>><?=dm($id,'pic')||dm($id,'pack')?'استعادة الصورة الأصلية':'إزالة الصورة'?></button>
          <small>يفضّل عرض ١٢٠٠ بكسل أو أكثر.</small>
          <?php endif; ?>
        </div>
        <div class="dcLanguages">
          <div lang="ar" dir="rtl">
            <label>اسم المنتج بالعربية<input name="darabic" value="<?=esc_attr(dm($id,'arabic'))?>" placeholder="مثال — كرواسون بالجبن"></label>
            <label>الوصف بالعربية<textarea name="dbody" rows="5"><?=esc_textarea(dm($id,'body'))?></textarea></label>
          </div>
          <div lang="en" dir="ltr">
            <label>Product name<input id="title" name="post_title" value="<?=esc_attr($post->post_title)?>" placeholder="Cheese croissant"></label>
            <label>English description<textarea name="content" id="content" rows="5"><?=esc_textarea($post->post_content)?></textarea></label>
          </div>
        </div>
      </div>
      <div class="dcFacts">
      <?php foreach(['sku'=>'كود المنتج SKU','sku_ar'=>'الكود بالعربية إن اختلف','weight'=>'Net weight','weight_ar'=>'وزن العبوة بالعربية'] as $key=>$label):?>
        <label><?=esc_html($label)?><input dir="auto" name="trade[<?=$key?>]" value="<?=esc_attr(dm($id,$key))?>"></label>
      <?php endforeach; ?>
      <label>ترتيب العرض<input type="number" name="menu_order" value="<?=(int)$post->menu_order?>"></label>
      </div>
      <?php if(current_user_can('upload_files')):$sheet=deli_sheet($id);?>
      <div class="dcSheet">
        <strong>ملف المواصفات PDF</strong>
        <input id="dcSheetId" type="hidden" name="trade[sheet_id]" value="">
        <button type="button" class="dcAction" id="dcSheetPick"><span class="dashicons dashicons-upload"></span> رفع أو اختيار PDF</button>
        <a href="<?=esc_url($sheet)?>" target="_blank" rel="noopener" id="dcSheetFile" dir="auto" <?=$sheet?'':'hidden'?>><?=esc_html(rawurldecode(wp_basename((string)wp_parse_url($sheet,PHP_URL_PATH))))?></a>
        <button type="button" class="button-link-delete" id="dcSheetRemove" <?=$sheet?'':'hidden'?>>إزالة من المنتج</button>
        <small id="dcSheetNote" role="status">ملف واحد للنسختين العربية والإنجليزية. احفظ المنتج لتأكيد التغييرات.</small>
      </div>
      <?php endif;?>
      <p id="dcStatus" role="status"></p>
      <div class="dcLine"><small>المواصفات التفصيلية بالأسفل.</small><button class="dcAction" type="button" id="dcSave"><?=in_array($post->post_status,['publish','private','future'],true)?'حفظ التعديلات':'نشر المنتج'?></button></div>
    </div>
    <?php
});
