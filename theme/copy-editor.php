<?php
defined('ABSPATH')||exit;

function deli_copy_url($id=0){
    return admin_url('admin.php?page=deli-copy'.($id?'&item='.(int)$id:''));
}
add_action('admin_menu',function(){
    add_submenu_page('delicosa','تعديل الأوصاف','تعديل الأوصاف','edit_pages','deli-copy','deli_copy_screen');
},20);
add_action('admin_enqueue_scripts',function(){
    if(($_GET['page']??'')==='deli-copy')
        wp_enqueue_style('deli-copy',dasset('copy-editor.css'),['deli-admin'],filemtime(__DIR__.'/copy-editor.css'));
});
function deli_copy_allowed($post){
    return $post && in_array($post->post_type,['page','d_product','d_recipe'],true)
        && in_array($post->post_status,['publish','draft','private','pending','future'],true)
        && current_user_can('edit_post',$post->ID);
}
function deli_copy_screen(){
    $id=absint($_GET['item']??0);
    echo '<div class="dpanel copyDesk" dir="rtl">';
    if($id){
        $item=get_post($id);
        if(!deli_copy_allowed($item))wp_die('لا يمكن تعديل هذا المحتوى.');
        deli_copy_form($item);
    }else deli_copy_list();
    echo '</div>';
}
function deli_copy_list(){
    $groups=deli_groups()['products'];
    $items=get_posts(['post_type'=>['page','d_product','d_recipe'],'post_status'=>['publish','draft','pending','future','private'],'posts_per_page'=>-1,'orderby'=>'menu_order title','order'=>'ASC']);
    $buckets=['category'=>[],'page'=>[],'product'=>[],'recipe'=>[]];
    foreach($items as $item){
        if(!deli_copy_allowed($item))continue;
        $type=$item->post_type==='page'?(in_array(dm($item->ID,'key'),$groups,true)?'category':'page'):substr($item->post_type,2);
        $buckets[$type][]=$item;
    }
    usort($buckets['category'],fn($a,$b)=>array_search(dm($a->ID,'key'),$groups)<=>array_search(dm($b->ID,'key'),$groups));
    $labels=['category'=>'الأقسام','page'=>'الصفحات','product'=>'المنتجات','recipe'=>'الوصفات'];
    ?>
    <div class="dbanner"><div><small>DELICOSA</small><h1>تعديل الأوصاف</h1><p>اختر صفحة أو منتجًا لتعديل النص بالعربية والإنجليزية معًا.</p></div><a href="<?=esc_url(admin_url('admin.php?page=delicosa'))?>">نظرة عامة</a></div>
    <div class="copyTools">
    <input type="search" id="copySearch" aria-label="بحث" placeholder="ابحث بالاسم العربي أو الإنجليزي أو كود المنتج">
    <select id="copyType" aria-label="نوع المحتوى"><option value="">كل المحتوى</option><?php foreach($labels as $v=>$label):?><option value="<?=$v?>"><?=$label?></option><?php endforeach;?></select>
    <select id="copyGroup" aria-label="قسم المنتج"><option value="">كل الأقسام</option><?php foreach($groups as $g):?><option value="<?=esc_attr($g)?>"><?=esc_html(dm(did($g),'arabic'))?></option><?php endforeach;?></select>
    <b id="copyCount" role="status"></b></div>
    <?php foreach($buckets as $type=>$rows):if(!$rows)continue;?>
    <section data-kind="<?=$type?>"><h2><?=$labels[$type]?></h2><div class="copyRows">
    <?php foreach($rows as $item):
        $id=$item->ID;$cat=dm($id,$type==='category'?'key':'cat');
        $ar=dm($id,'arabic');$en=$item->post_title;
        $tag=$item->post_status==='publish'?'':get_post_status_object($item->post_status)->label;
        if($type==='product')$tag=trim($tag.' '.dm(did($cat),'arabic').' '.($cat==='ododo'?strtoupper(deli_retail_line($id)):''));
    ?>
    <a href="<?=esc_url(deli_copy_url($id))?>" data-group="<?=esc_attr($cat)?>" data-sku="<?=esc_attr(dm($id,'sku'))?>">
    <span><strong><?=esc_html($ar?:'بدون اسم عربي')?></strong><bdi dir="ltr"><?=esc_html($en)?></bdi></span>
    <small><?=esc_html($tag)?></small><i class="dashicons dashicons-edit" aria-hidden="true"></i></a>
    <?php endforeach;?></div></section><?php endforeach;?>
    <p id="copyEmpty" hidden>لا توجد نتائج. جرّب اسمًا آخر أو غيّر القسم.</p>
    <script>
    (()=>{
      const root=document.querySelector('.copyDesk'),q=root.querySelector('#copySearch'),kind=root.querySelector('#copyType'),group=root.querySelector('#copyGroup')
      const normalize=s=>s.toLowerCase().replace(/[أإآ]/g,'ا').replace(/[٠-٩]/g,n=>'٠١٢٣٤٥٦٧٨٩'.indexOf(n)).replace(/[\u064b-\u065f]/g,'')
      function filter(){
        let count=0
        const words=normalize(q.value.trim()).split(/\s+/)
        root.querySelectorAll('section[data-kind]').forEach(section=>{
          const before=count
          section.querySelectorAll('[data-group]').forEach(a=>{
            const text=normalize(a.textContent+' '+a.dataset.sku)
            a.hidden=!!((kind.value&&kind.value!==section.dataset.kind)||(group.value&&group.value!==a.dataset.group)||!words.every(w=>text.includes(w)))
            if(!a.hidden)count++
          })
          section.hidden=before===count
        })
        root.querySelector('#copyCount').textContent=count+' نتيجة'
        root.querySelector('#copyEmpty').hidden=!!count
      }
      q.oninput=filter
      kind.onchange=()=>{if(['page','recipe'].includes(kind.value))group.value='';filter()}
      group.onchange=()=>{if(group.value&&['page','recipe'].includes(kind.value))kind.value='';filter()}
      filter()
    })()
    </script>
    <?php
}
// Only expose the introduction for pages whose remaining lines encode guide cards.
function deli_copy_parts($post,$lang){
    $key=dm($post->ID,'key');
    $raw=$lang==='ar'?dm($post->ID,'body'):$post->post_content;
    if(in_array($key,['resources','foodservice','b2b','cafes','hotels','takeaway','distribution','seasonal','planner','literature','faq'],true)){
        $parts=explode("\n",$raw,2);
        return ['intro'=>trim($parts[0]),'tail'=>isset($parts[1])?"\n".$parts[1]:''];
    }
    if(in_array($key,['about','quality'],true)){
        $parts=preg_split('/\R\s*\R/u',trim($raw));
        if(count($parts)>=4 && $key==='quality' && $lang==='ar')return ['headline'=>array_shift($parts),'signature'=>array_pop($parts),'body'=>implode("\n\n",$parts)];
        if(count($parts)>=4)return ['headline'=>array_shift($parts),'subtitle'=>array_shift($parts),'signature'=>array_pop($parts),'body'=>implode("\n\n",$parts)];
    }
    $fields=[$key==='home'?'headline':'body'=>$raw];
    if($key==='ododo')$fields['dry']=deli_cookie_description($lang==='ar');
    return $fields;
}
function deli_copy_version($post){
    return hash('sha256',serialize([deli_copy_parts($post,'ar'),deli_copy_parts($post,'en')]));
}
function deli_copy_form($item){
    $id=$item->ID;
    $labels=['headline'=>'العنوان الرئيسي','subtitle'=>'العنوان الفرعي','intro'=>'مقدمة الصفحة','body'=>'الوصف','signature'=>'الخاتمة','dry'=>'وصف كوكيز البروتين · DRY'];
    ?>
    <a href="<?=esc_url(deli_copy_url())?>">← كل الأوصاف</a>
    <h1><?=esc_html(dm($id,'arabic'))?> <bdi><?=esc_html($item->post_title)?></bdi></h1>
    <?php if(isset($_GET['saved'])):?><div class="copyDone" role="status">تم حفظ النصين. يمكنك معاينة التعديلات من روابط العرض.</div><?php endif;?>
    <div class="copyLinks">
    <?php if($item->post_status==='publish'):?>
    <a target="_blank" rel="noopener" href="<?=esc_url(durl($id,true))?>">عرض العربي ↗</a>
    <a target="_blank" rel="noopener" href="<?=esc_url(durl($id,false))?>">عرض الإنجليزي ↗</a>
    <?php else:?>الحالة الحالية · <?=esc_html(get_post_status_object($item->post_status)->label)?><?php endif;?>
    <a href="<?=esc_url(get_edit_post_link($id,'raw'))?>">التعديل الكامل والصور</a></div>
    <?php if(in_array(dm($id,'key'),deli_groups()['products'],true)||dm($id,'key')==='products'):?>
    <p>اترك سطرًا فارغًا بين الفقرات. تظهر الفقرة الأولى مباشرة، والباقي تحت «اقرأ المزيد».</p>
    <?php endif;?>
    <form method="post" id="copyForm" action="<?=esc_url(admin_url('admin-post.php'))?>">
    <?php wp_nonce_field('deli_copy_'.$id);?>
    <input type="hidden" name="action" value="deli_save_copy"><input type="hidden" name="item" value="<?=$id?>">
    <input type="hidden" name="version" value="<?=esc_attr(deli_copy_version($item))?>">
    <div class="copyPair">
    <?php foreach(['ar'=>'العربية','en'=>'English'] as $lang=>$title):?>
    <section><h2><?=$title?></h2>
    <?php $parts=deli_copy_parts($item,$lang);
    foreach(['headline','subtitle','intro','body','signature','dry'] as $field):
        if(!isset($parts[$field]))continue;
        $short=in_array($field,['headline','subtitle','intro']);
        $rows=$short?2:($field==='signature'?3:($item->post_type==='d_product'?7:12));?>
        <label><?=esc_html($labels[$field])?>
        <textarea name="<?=$lang?>[<?=$field?>]" lang="<?=$lang?>" dir="<?=$lang==='ar'?'rtl':'ltr'?>" rows="<?=$rows?>" <?=($field==='body'&&!isset($parts['signature']))||$field==='dry'?'':'required'?>><?=esc_textarea($parts[$field])?></textarea></label>
    <?php endforeach;?></section><?php endforeach;?></div>
    <div class="copySave"><button class="button button-primary">حفظ التعديلات باللغتين</button><span role="status"></span></div>
    </form>
    <script>
    (()=>{
      const form=document.querySelector('#copyForm')
      let changed=false
      form.oninput=()=>{changed=true;form.querySelector('.copySave span').textContent='تعديلات غير محفوظة'}
      window.addEventListener('beforeunload',e=>{if(changed){e.preventDefault();e.returnValue=''}})
      form.onsubmit=()=>{changed=false}
    })()
    </script>
    <?php
}
add_action('admin_post_deli_save_copy',function(){
    $id=absint($_POST['item']??0);
    $post=$id?get_post($id):null;
    if(!current_user_can('edit_pages')||!deli_copy_allowed($post))wp_die('غير مسموح بالتعديل.');
    check_admin_referer('deli_copy_'.$id);
    if(deli_copy_version($post)!==($_POST['version']??''))wp_die('تم تعديل المحتوى أثناء فتح الصفحة. انسخ تعديلاتك ثم أعد تحميل الصفحة.','',['back_link'=>true]);
    $texts=$dry=[];
    foreach(['ar','en'] as $lang){
        $fields=deli_copy_parts($post,$lang);
        foreach($fields as $key=>$value){
            if($key==='tail')continue;
            $input=$_POST[$lang][$key]??null;
            if(!is_string($input))wp_die('البيانات غير مكتملة.');
            $value=trim(str_replace(["\r\n","\r"],"\n",wp_unslash($input)));
            if(in_array($key,['intro','headline','subtitle'],true))$value=sanitize_text_field($value);
            else $value=wp_kses_post($value);
            if($value===''&&($key!=='body'||isset($fields['signature'])))wp_die('أكمل الحقول المطلوبة.','',['back_link'=>true]);
            $fields[$key]=$value;
        }
        if(isset($fields['dry']))$dry[$lang]=$fields['dry'];
        if(isset($fields['intro']))$text=$fields['intro'].$fields['tail'];
        elseif(isset($fields['signature']))$text=implode("\n\n",array_filter([$fields['headline'],$fields['subtitle']??null,$fields['body'],$fields['signature']], 'is_string'));
        else $text=$fields['headline']??$fields['body'];
        $texts[$lang]=$text;
    }
    $result=wp_update_post(['ID'=>$id,'post_content'=>wp_slash($texts['en'])],true);
    if(is_wp_error($result))wp_die(esc_html($result->get_error_message()));
    update_post_meta($id,'_d_body',wp_slash($texts['ar']));
    foreach($dry as $lang=>$text)update_post_meta($id,'_d_dry_'.$lang,wp_slash($text));
    wp_safe_redirect(add_query_arg('saved',1,deli_copy_url($id)));
    exit;
});
