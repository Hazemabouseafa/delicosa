<?php
defined('ABSPATH') || exit;

function deli_partner_defaults(){
    return [
        ['image'=>'partner-talabat.svg','en'=>'talabat','ar'=>'طلبات'],
        ['image'=>'partner-subway.svg','en'=>'Subway','ar'=>'صب واي'],
        ['image'=>'partner-ikea.svg','en'=>'IKEA','ar'=>'إيكيا'],
        ['image'=>'partner-pasta.webp','en'=>'Pastaweesy','ar'=>'بسطاويسي'],
        ['image'=>'partner-ora.webp','en'=>'ORA','ar'=>'أورا'],
        ['image'=>'partner-maynz.webp','en'=>'Café MAYNZ','ar'=>'ماينز'],
        ['image'=>'partner-coffee.jpg','en'=>'Abu Keif Coffee','ar'=>'بن أبوكيف'],
        ['image'=>'partner-eru.png','en'=>'Egyptian Russian University','ar'=>'الجامعة المصرية الروسية']
    ];
}
function deli_partner_src($image){
    if(is_numeric($image))return wp_get_attachment_image_url((int)$image,'medium_large');
    return in_array($image,array_column(deli_partner_defaults(),'image'),true)?dasset($image):'';
}
function deli_partners($preview=false){
    $partners=get_option('deli_partner_list',deli_partner_defaults());
    if(!$partners)return;
    echo '<div class="'.($preview?'partnerPreview':'partnerGrid').'">';
    $shown=0;
    foreach($partners as $item){
        $src=deli_partner_src($item['image']);
        if(!$src)continue;
        $name=$item[da()?'ar':'en']?:($item['en']?:$item['ar']);
        echo '<figure><img alt="" decoding="async" src="'.esc_url($src).'">';
        if(!$preview)echo '<figcaption>'.esc_html($name).'</figcaption>';
        echo '</figure>';
        if($preview && ++$shown===8)break;
    }
    echo '</div>';
}
function deli_partner_title(){
    if(get_option('deli_partner_title_52') || !($id=did('distribution')))return;
    if(preg_match('/^distr(?:i|u)bution partners$/i',trim(get_the_title($id))) &&
       !wp_update_post(['ID'=>$id,'post_title'=>'Our Partners']))return;
    update_option('deli_partner_title_52',1);
}
add_action('init','deli_partner_title',241);
add_action('after_switch_theme','deli_partner_title',191);

function deli_partner_strip(){
    if(get_post_status(did('distribution'))!=='publish')return;
    $logos=[];
    foreach(get_option('deli_partner_list',deli_partner_defaults()) as $item){
        $src=deli_partner_src($item['image']);
        if($src)$logos[]=[$src,$item[da()?'ar':'en']?:($item['en']?:$item['ar'])];
    }
    if(!$logos)return;
    ?>
    <div role="region" id="partnerStrip" aria-labelledby="partnerTitle">
      <div class="stripHeading">
        <h2 id="partnerTitle"><a href="<?=esc_url(durl('distribution'))?>"><?=esc_html(dt('distribution'))?> <span aria-hidden="true">↗</span></a></h2>
      </div>
      <div class="stripWindow"><div class="stripTrack"><div class="stripSet">
        <?php foreach($logos as [$src,$name]):?><span><img loading="lazy" decoding="async" src="<?=esc_url($src)?>" alt="<?=esc_attr($name)?>"></span><?php endforeach;?>
      </div></div></div>
    </div>
<?php }
function deli_partner_page_update(){
    if(get_option('deli_partner_page_54') || !did('distribution'))return;
    if(deli_write_descriptions(['distribution'=>[DELI_PARTNER_EN,DELI_PARTNER_AR]],'partners54'))
        update_option('deli_partner_page_54',1);
}
const DELI_PARTNER_AR='شركاؤنا

نعزز الشراكات.. نربط الأسواق.. ونصنع القيمة.

شبكة قوية. رؤية مشتركة. ومستقبل من النمو.

في ديليكوزا للصناعات الغذائية، تتجاوز الشراكات مجرد العلاقات التجارية؛ فهي روابط استراتيجية تقوم على الثقة والأداء والطموحات المشتركة.

نتعاون مع مختلف قطاعات صناعة الأغذية، ونخدم شرائح متنوعة من الأسواق من خلال محفظة متكاملة من المنتجات الغذائية وحلول التصنيع.

تمتد شبكة شركائنا لتشمل الفنادق ومجموعات الضيافة، والمطاعم وسلاسل المطاعم، والكافيهات، والسوبر ماركت والهايبر ماركت، وشبكات التجزئة، وشركات خدمات الأغذية والإعاشة، والموزعين وتجار الجملة، بالإضافة إلى الشركات والمؤسسات.

ومن خلال حضورنا في قطاعي الأعمال والمستهلكين (B2B & B2C)، نربط قدراتنا التصنيعية بفرص الأسواق، لنقدم قيمة حقيقية لشركائنا ومنتجات متميزة للمستهلكين.

نؤمن بأن كل شراكة ناجحة تفتح آفاقًا جديدة، وتعزز الحضور في الأسواق، وتدفع عجلة النمو المستدام.

رؤية واحدة.. شراكات أقوى.. وإمكانات أكبر';
const DELI_PARTNER_EN='OUR PARTNERS

POWERING PARTNERSHIPS. CONNECTING MARKETS. CREATING VALUE.

A Strong Network. A Shared Vision. A Future of Growth.

At DELICOSA FOOD INDUSTRIES, partnerships are more than business relationships — they are strategic connections built on trust, performance, and shared ambitions.

We collaborate with businesses across the entire food industry, serving diverse market segments through a comprehensive portfolio of food products and manufacturing solutions.

Our partner network spans:

* Hotels & International Hospitality Groups
* Restaurants & Major Restaurant Chains
* Cafés & Coffee Shop Chains
* Supermarkets & Hypermarkets
* Retail & Convenience Store Networks
* Food Service & Catering Operators
* Distributors & Wholesale Partners
* Corporate & Institutional Clients

Through our presence across B2B and B2C markets, we connect manufacturing capabilities with market opportunities, delivering value to businesses and exceptional products to consumers.

We believe that every successful partnership creates new opportunities, strengthens market presence, and drives sustainable growth.

ONE VISION. STRONGER PARTNERSHIPS. GREATER POSSIBILITIES.';

// Keep white lettering legible on a light background without changing the uploaded artwork.
function deli_eru_ink(){
    echo '<svg aria-hidden="true" width="0" height="0" style="position:absolute"><defs><filter id="eruInk" color-interpolation-filters="sRGB"><feColorMatrix values="1 -.93 0 0 0  0 .23 0 0 0  0 0 .38 0 0  0 0 0 1 0"/></filter></defs></svg>';
}
add_action('wp_body_open','deli_eru_ink');
add_action('init','deli_partner_page_update',240);
add_action('after_switch_theme','deli_partner_page_update',190);

add_action('admin_menu',function(){
    $hook=add_submenu_page('delicosa','شركاء النجاح','شركاء النجاح','manage_options','deli-partners','deli_partner_admin');
    add_action('load-'.$hook,function(){
        if(!current_user_can('manage_options'))wp_die('Unauthorized');
        if(isset($_POST['partner_save'])){
            check_admin_referer('deli_partner_save');
            $rows=json_decode(wp_unslash($_POST['partner_list']??''),true);
            if(!is_array($rows))wp_die('تعذر قراءة القائمة');
            $clean=[];
            foreach($rows as $row){
                $image=$row['image']??'';
                if(is_numeric($image)){
                    $image=absint($image);
                    if(!wp_attachment_is_image($image) || !current_user_can('read_post',$image))wp_die('اختر صورة من المكتبة');
                }
                if(!deli_partner_src($image))wp_die('اختر شعارًا لكل شريك');
                $ar=sanitize_text_field($row['ar']??'');
                $en=sanitize_text_field($row['en']??'');
                if(!$ar&&!$en)wp_die('أدخل اسم الشريك');
                $clean[]=compact('image','ar','en');
            }
            update_option('deli_partner_list',$clean,false);
            wp_safe_redirect(admin_url('admin.php?page=deli-partners&updated=1'));
            exit;
        }
        wp_enqueue_media();
    });
},30);

function deli_partner_admin(){
    deli_eru_ink();
    $partners=get_option('deli_partner_list',deli_partner_defaults());
    foreach($partners as &$item)$item['src']=deli_partner_src($item['image']);
    unset($item);
    ?>
    <div class="wrap" dir="rtl"><h1>شركاء النجاح</h1>
    <?php if(isset($_GET['updated'])): ?><div class="notice notice-success"><p>تم حفظ الشعارات.</p></div><?php endif;?>
    <p>اكتب اسم الشريك بإحدى اللغتين على الأقل. استخدم الأسهم لترتيب الشعارات، ثم احفظ التغييرات.</p>
    <form id="partnerEditor" method="post">
    <?php wp_nonce_field('deli_partner_save');?>
    <input type="hidden" name="partner_list">
    <button type="button" class="button button-primary" id="addPartner">+ إضافة شعار</button>
    <a class="button" href="<?=esc_url(durl('distribution',true))?>" target="_blank" rel="noopener">معاينة الصفحة</a>
    <div id="partnerRows"></div>
    <template id="partnerTemplate"><div class="partnerRow">
      <button type="button" class="button chooseLogo"><img alt="">تغيير الشعار</button>
      <label>الاسم بالعربي<input type="text" data-name="ar" dir="rtl"></label>
      <label>الاسم بالإنجليزي<input type="text" data-name="en" dir="ltr"></label>
      <div><button type="button" class="button up" aria-label="لأعلى">↑</button>
      <button type="button" class="button down" aria-label="لأسفل">↓</button>
      <button type="button" class="button-link-delete remove">إزالة</button></div>
    </div></template>
    <button class="button button-primary" name="partner_save" value="1">حفظ التغييرات</button>
    </form></div>
    <style>
    #partnerEditor{max-width:980px}
    .partnerRow{display:flex;align-items:center;flex-wrap:wrap;gap:16px;margin:12px 0;padding:16px;background:white;border-radius:12px}
    .partnerRow label{flex:1;min-width:145px}.partnerRow input{display:block;width:100%}
    .partnerRow img{width:110px;height:54px;display:block;object-fit:contain;margin-top:6px}
    .partnerRow img[src$="partner-eru.png"]{background:white;filter:url(#eruInk)}
    .partnerRow .remove{margin-inline-start:14px}
    </style>
    <script>
    (()=>{
      const form=document.querySelector('#partnerEditor'), rows=form.querySelector('#partnerRows')
      function choose(done){
        const picker=wp.media({title:'اختيار شعار',library:{type:'image'},multiple:false,button:{text:'استخدام الشعار'}})
        picker.on('select',()=>done(picker.state().get('selection').first().toJSON()))
        picker.open()
      }
      function add(item){
        const row=form.querySelector('template').content.firstElementChild.cloneNode(true)
        const show=(id,url)=>{row.dataset.image=id;row.querySelector('img').src=url||''}
        show(item.image,item.src)
        row.querySelectorAll('input').forEach(input=>input.value=item[input.dataset.name]||'')
        row.querySelector('.chooseLogo').onclick=()=>choose(img=>show(img.id,img.url))
        row.querySelector('.up').onclick=()=>{if(row.previousElementSibling)rows.insertBefore(row,row.previousElementSibling)}
        row.querySelector('.down').onclick=()=>{if(row.nextElementSibling)rows.insertBefore(row.nextElementSibling,row)}
        row.querySelector('.remove').onclick=()=>row.remove()
        rows.append(row)
        return row
      }
      const existing=<?=wp_json_encode($partners,JSON_HEX_TAG|JSON_HEX_AMP)?>;
      existing.forEach(add)
      form.querySelector('#addPartner').onclick=()=>choose(img=>add({image:img.id,src:img.url}).querySelector('input').focus())
      form.onsubmit=e=>{
        const items=[]
        for(const row of rows.children){
          const ar=row.querySelector('[data-name=ar]').value.trim(),en=row.querySelector('[data-name=en]').value.trim()
          if(!ar&&!en){e.preventDefault();row.querySelector('input').focus();alert('أدخل اسم الشريك');return}
          items.push({image:row.dataset.image,ar,en})
        }
        form.elements.partner_list.value=JSON.stringify(items)
      }
    })()
    </script>
<?php }
