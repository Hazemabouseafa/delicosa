<?php
defined('ABSPATH')||exit;

function deli_retail_pages_28(){
    if(get_option('deli_retail_28')||!get_option('deli_food_range_25'))return;
    $ids=get_option('deli_ids',[]);
    if(empty($ids['ododo'])||empty($ids['salads']))return;
    $salad=$ids['salads'];
    $en=get_post_field('post_content',$salad,'raw');
    $ar=dm($salad,'body');
    if($en==='Explore our selection of salads, from chicken Caesar to Greek salad.')
        $en="From a light mix of greens to a hearty bowl of chicken and quinoa, Delicosa salads give you a choice of flavours and textures for a meal or a side.\n\nChoose a classic chicken Caesar or Greek salad, pair a sandwich with mixed greens, or try our chicken and quinoa or pasta and bean salads for a more filling option.";
    if($ar==='اكتشف تشكيلتنا من السلطات، من سيزر الدجاج إلى السلطة اليونانية.')
        $ar="من السلطة الخضراء الخفيفة إلى سلطة الدجاج بالكينوا، تجمع تشكيلة ديليكوزا بين نكهات متنوعة ومكوّنات مختلفة القوام لتختار منها ما يناسب وجبتك، سواء كطبق جانبي أو كوجبة بحد ذاتها.\n\nاستمتع بالمذاق الكلاسيكي لسلطة السيزر بالدجاج أو السلطة اليونانية، وقدّم السلطة الخضراء المشكّلة إلى جانب الساندويتش. ولخيار أكثر إشباعًا، جرّب سلطة الدجاج بالكينوا أو سلطة المكرونة والفاصوليا.";
    if(!deli_write_descriptions(['salads'=>[$en,$ar]],'28'))return;
    foreach(['dry','dough'] as $line){
        $key='ododo-'.$line;
        if(!empty($ids[$key]))continue;
        $dry=$line==='dry';
        $existing=get_page_by_path(get_page_uri($ids['ododo']).'/'.$line);
        if($existing && dm($existing->ID,'key')!==$key)return;
        $id=$existing?$existing->ID:wp_insert_post(wp_slash([
            'post_type'=>'page','post_status'=>'publish','post_parent'=>$ids['ododo'],'post_name'=>$line,
            'post_title'=>'ODODO '.deli_line_label($line),
            'post_content'=>$dry?deli_cookie_description(false):'Choose Chocolate Chip or Double Chocolate frozen cookie dough, each available in 250 g and 500 g packs.',
            'meta_input'=>['_d_key'=>$key,'_d_arabic'=>$dry?'أودودو · كوكيز البروتين':'أودودو · عجينة الكوكيز',
                '_d_pic'=>$dry?'fast-protein':'ododo-dough-chip-500',
                '_d_body'=>$dry?deli_cookie_description(true):'اختر عجينة الكوكيز المجمدة بقطع الشوكولاتة أو بالشوكولاتة المزدوجة. تتوفر كل نكهة بوزن ٢٥٠ جم و٥٠٠ جم.']
        ]));
        if(!$id)return;
        $ids[$key]=$id;
        update_option('deli_ids',$ids);
    }
    update_option('deli_retail_28',1);
}
add_action('init','deli_retail_pages_28',160);
add_action('after_switch_theme','deli_retail_pages_28',110);
add_action('template_redirect',function(){
    $line=$_GET['line']??'';
    if(is_page(did('ododo')) && in_array($line,['dry','dough'],true) && did('ododo-'.$line)){
        wp_safe_redirect(durl('ododo-'.$line),301);
        exit;
    }
});

function deli_ododo_heading($line,$body){
    $labels=['dry'=>dtr('Protein cookies','بروتين كوكيز'),'dough'=>dtr('Frozen cookie dough','عجينة الكوكيز المجمدة')];
    ?>
    <div class="odoHead">
    <div class="crumb"><?php dlink('products');?> / <?php if($line)dlink('ododo','','ODODO');else echo 'ODODO';?><?= $line?' / '.deli_local_line_label($line):''?></div>
    <?php if($line):?>
        <h1><?=esc_html($labels[$line])?></h1>
        <div class="rangeStory"><?php deli_story($body);?></div>
    <?php else:?>
        <h1><img <?=deli_src(dfile('2'))?> alt="ODODO"></h1>
        <p><?=dtr('Choose a range','اختر المجموعة')?></p>
        <div class="odoChoices">
        <?php foreach($labels as $slug=>$label):?>
            <a href="<?=esc_url(durl('ododo-'.$slug))?>" class="odoChoice">
            <div class="odoArt" aria-hidden="true">
            <?php if(has_post_thumbnail(did('ododo-'.$slug))):?>
              <img src="<?=esc_url(dpic(did('ododo-'.$slug)))?>" alt="">
            <?php elseif($slug==='dry'):?>
              <?php foreach([1,2,3,4] as $n):?><span class="packet pack<?=$n?>"></span><?php endforeach;?>
            <?php else:?>
              <div class="odoDuo" dir="ltr">
                <?php foreach(['chip','double'] as $flavour):?>
                  <img <?=deli_src(dfile('ododo-dough-'.$flavour.'-500'))?> alt="">
                <?php endforeach;?>
              </div>
            <?php endif;?></div>
            <div class="odoCaption"><div><strong><?=esc_html(deli_local_line_label($slug))?></strong></div>
            <svg width="44" height="44" viewBox="0 0 44 44" aria-hidden="true"><path d="M12 22h20m-8-8 8 8-8 8" fill="none" stroke="currentColor" stroke-width="2"/></svg></div>
            </a>
        <?php endforeach;?></div>
        <div class="rangeStory"><?php deli_story($body);?></div>
    <?php endif;?></div>
    <?php
}

function deli_local_line_label($line){
    return dtr(deli_line_label($line),$line==='dry'?'بروتين كوكيز':'عجائن الكوكيز');
}

function deli_line_label($line){
    return $line==='dry'?'PROTEIN COOKIES':'DOUGH COOKIES';
}

function deli_retail_catalogue_30(){
    if(get_option('deli_retail_30') || !get_option('deli_dough_29'))return;
    foreach(['dry','dough'] as $line){
        $id=did('ododo-'.$line);
        if($id && get_post_field('post_title',$id,'raw')==='ODODO '.strtoupper($line)){
            if(!wp_update_post(['ID'=>$id,'post_title'=>'ODODO '.deli_line_label($line)]))return;
        }
    }
    $retired=[
        'desserts'=>['range-chocolate-spread'],
        'sandwiches'=>['range-tricky-emmental','range-sriracha-chicken','range-brisket','range-beef-cheeseburger']
    ];
    foreach($retired as $category=>$slugs){
        foreach($slugs as $slug){
            $item=get_page_by_path($slug,OBJECT,'d_product');
            if(!$item || $item->post_status!=='publish' || dm($item->ID,'cat')!==$category)continue;
            if(!wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']))return;
        }
    }
    update_option('deli_retail_30',1);
}
add_action('init','deli_retail_catalogue_30',190);
add_action('after_switch_theme','deli_retail_catalogue_30',140);
