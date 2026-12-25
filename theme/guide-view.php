<?php defined('ABSPATH')||exit;
$groups=deli_groups();$hub=isset($groups[$key]);$dept=$hub?'home':(in_array($key,$groups['foodservice'])?'foodservice':'resources');
$lines=array_values(array_filter(array_map('trim',explode("\n",wp_strip_all_tags($body)))));
$intro=array_shift($lines);
$targets=[
 'b2b'=>['products','planner','export'],'cafes'=>['range-frozen-baked-croissant','rolls','cakes'],'hotels'=>['rolls','pastry','cakes'],'takeaway'=>['range-frozen-baked-croissant','rolls','chocolate-chip'],'seasonal'=>['rolls','sandwich','tomato']];
?>
<?php if($key==='distribution'):?>
<div class="guideTitle partnerHead"><div>
<div class="crumb"><?php dlink('foodservice');?> / <?=esc_html(dt($id))?></div>
<h1><?=esc_html($intro)?></h1>
<p class="copy"><?=esc_html(array_shift($lines)??'')?></p>
</div>
<?php deli_scene($key,$id);?></div>
<?php deli_partners();?>
<article class="partnerStory">
<?php $closing=array_pop($lines);$listing=false;
foreach($lines as $i=>$line):
    if(str_starts_with($line,'* ')){
        if(!$listing)echo '<ul>';
        $listing=true;
        echo '<li>'.esc_html(substr($line,2)).'</li>';
        continue;
    }
    if($listing){echo '</ul>';$listing=false;}
    if(!$i):?><h2><?=esc_html($line)?></h2><?php else:?><p><?=esc_html($line)?></p><?php endif;
endforeach;
if($listing)echo '</ul>';?>
<strong><?=esc_html($closing??'')?></strong>
</article>
<?php return;endif;?>
<div class="guideTitle"><div>
<div class="crumb"><?php dlink($dept);?> &nbsp; / &nbsp; <?=esc_html(dt($id))?></div>
<h1><?=esc_html(dt($id))?></h1>
<p class="copy"><?=esc_html($intro)?></p>
<?php if(in_array($key,['resources','literature'])):?><a class="cta" download href="<?=esc_url(dfile('catalog'))?>"><?=dtr('Download bakery catalogue','تحميل كتالوج المخبوزات')?> PDF</a><?php endif;?>
</div><?php deli_scene($key,$id);?></div>
<?php if($hub):?>
<div class="guideCards"><?php foreach($groups[$key] as $sub):
$sid=did($sub);if(!$sid||get_post_status($sid)!=='publish')continue;
$summary=da()&&dm($sid,'body')?dm($sid,'body'):get_post_field('post_content',$sid);
if($sub==='distribution')$summary=preg_split('/\R\s*\R/u',trim($summary))[1]??$summary;
?>
<a href="<?=esc_url(durl($sid))?>"><div class="cover" data-guide="<?=esc_attr($sub)?>">
<?php if($sub==='distribution'):deli_partners(true);elseif($key==='resources'&&!has_post_thumbnail($sid)):deli_resource_art($sub,true);else:
$photo=($sub==='b2b'&&!has_post_thumbnail($sid))?dasset('partner-bakery.webp'):dpic($sid);?>
<img loading="lazy" decoding="async" <?=deli_src($photo)?> alt="">
<?php endif;?></div><h2><?=esc_html(dt($sid))?> ↗</h2><p><?=esc_html(trim(strtok(wp_strip_all_tags($summary),"\n")))?></p></a>
<?php endforeach;?></div>
<?php elseif($key==='planner'):?>
<form class="calculator" id="plan"><div>
<?php foreach([['guests','Guests','عدد الضيوف',100],['servings','Portions per guest','حصص لكل ضيف',2],['percase','Portions per case','حصص في الكرتونة',24]] as [$name,$en,$ar,$val]):?>
<label><?=dtr($en,$ar)?><input name="<?=$name?>" type="number" min="1" max="100000" step="1" value="<?=$val?>" required></label>
<?php endforeach;?><p><?=dtr('The starting numbers are examples. Cases are rounded up.','القيم الأولية أمثلة فقط. يتم التقريب لأعلى إلى كرتونة كاملة.')?></p>
</div><div><strong><?=dtr('Cases needed','عدد الكراتين')?></strong><output id="caseCount" aria-live="polite"></output><p id="units"></p><a class="cta" id="planLink" href="<?=esc_url(deli_rfq())?>"><?=dtr('Request a quote','طلب عرض سعر')?></a></div></form>
<script>
(()=>{const form=document.getElementById('plan'),link=document.getElementById('planLink'),base=link.href
function recalc(){const [g,s,c]=[...form.querySelectorAll('input')].map(i=>i.valueAsNumber),qty=Math.ceil(g*s/c),valid=form.checkValidity()
const display=document.querySelector('.planDisplay')
if(display)display.textContent=valid?qty:'—'
document.getElementById('caseCount').textContent=valid?qty:'—'
document.getElementById('units').textContent=valid?g*s+' <?=dtr('portions','حصة')?>':''
let u=new URL(base);if(valid)u.searchParams.set('volume',qty+' <?=dtr('cases','كرتونة')?>');link.href=u;link.hidden=!valid}
form.oninput=recalc;form.onsubmit=e=>e.preventDefault();recalc()})()
</script>
<?php elseif($key==='literature'):?>
<div class="library"><input type="search" placeholder="<?=dtr('Search by name or code','بحث بالاسم أو الكود')?>" aria-label="<?=dtr('Search','بحث')?>">
<?php foreach(deli_all_products() as $item):$i=$item->ID;?>
<div data-match="<?=esc_attr(get_the_title($i).' '.dm($i,'arabic').' '.dm($i,'sku').' '.dm($i,'gtin').' '.dm($i,'cat'))?>"><span class="tinyArt"><?php deli_art($i);?></span><small><?=esc_html(dt(dm($i,'cat')?:'products'))?></small><?php dlink($i);?><a href="<?=esc_url(deli_sheet($i)?:durl($i))?>"><?=deli_sheet($i)?dtr('Specification PDF ↓','ملف المواصفات ↓'):dtr('View details ↗','عرض التفاصيل ↗')?></a></div>
<?php endforeach;?><p hidden><?=dtr('No products found.','لا توجد منتجات مطابقة.')?></p></div>
<script>document.querySelector('.library input').oninput=function(){let list=[...document.querySelectorAll('[data-match]')];list.forEach(el=>el.hidden=!el.dataset.match.toLowerCase().includes(this.value.trim().toLowerCase()));document.querySelector('.library p').hidden=list.some(el=>!el.hidden)}</script>
<?php elseif($key==='faq'):?>
<div class="answers"><?php foreach($lines as $line):[$q,$a]=array_pad(explode('|',$line,2),2,'');?>
<details><summary><?=esc_html($q)?></summary><p><?=esc_html($a)?></p></details>
<?php endforeach;?></div>
<?php else:?>
<div class="guideStory"><div class="storyPhoto"><?php if($key==='b2b'):?>
<img class="horecaLogo" src="<?=esc_url(dasset('horeca-clear.webp'))?>" alt="HORECA">
<?php elseif($key==='seasonal'&&!has_post_thumbnail($id)):?>
<div class="seasonSpread" aria-hidden="true"><?php foreach(['fig','sandwich','tomato'] as $plate):?><div class="dish dish-<?=$plate?>"></div><?php endforeach;?></div>
<?php else:?><img <?=deli_src(dpic($id))?> alt=""><?php endif;?></div><div>
<?php foreach($lines as $i=>$line):[$heading,$desc]=array_pad(explode('|',$line,2),2,'');?>
<article><span class="chapter"><?=sprintf("%02d",$i+1)?></span><h2><?=esc_html($heading)?></h2><p><?=esc_html($desc)?></p><?php if(isset($targets[$key][$i])){$dest=$targets[$key][$i];dlink($dest,'',dt($dest).' ↗');}?></article>
<?php endforeach;?></div></div>
<?php endif;?>
<div class="guideMore"><?php foreach(['products','planner','literature','contact'] as $dest)if($dest!==$key)dlink($dest,'',dt($dest).' ↗');?></div>
