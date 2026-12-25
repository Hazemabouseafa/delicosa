<main id="top">
<div id="heat"></div>

<h1><?=esc_html(da()?dm(did('home'),'body'):get_post_field('post_content',did('home')))?></h1>

<div id="bun"><img fetchpriority="high" <?=deli_src(dfile('ice'))?>  alt="<?=dtr('Unbaked croissant dough','عجينة كرواسون قبل الخَبز')?>"></div>
<svg id="stamp" viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="59" fill="#efbb64"/><defs><path id="ring" d="M60 60m-43 0a43 43 0 1 1 86 0a43 43 0 1 1 -86 0"/><path id="arm" d="M60 60V30M51 37l9 8 9-8"/></defs><text style="direction:ltr;font: bold 11px Arial;letter-spacing:2px"><textPath href="#ring" textLength="269">DELICOSA • FROZEN BAKERY • </textPath></text><g fill="none" stroke="#073e71" stroke-width="3" stroke-linecap="round"><use href="#arm"/><use href="#arm" transform="rotate(60 60 60)"/><use href="#arm" transform="rotate(120 60 60)"/><use href="#arm" transform="rotate(180 60 60)"/><use href="#arm" transform="rotate(240 60 60)"/><use href="#arm" transform="rotate(300 60 60)"/></g></svg>
<footer><p><?=esc_html(dcopy(1))?></p><a href="#range" id="explore"><i>↓</i><b><?=esc_html(dcopy(2))?></b></a><div><a class="pill" href="<?=esc_url(durl('products'))?>"><b><?=esc_html(dcopy(3))?></b><span>↗</span></a></div></footer>
<h2 class="mid" id="hot"><?=esc_html(dcopy(4))?></h2>
<img class="mid" id="bake" <?=deli_src(dfile('hero'))?>  alt="Baked croissant">
<div class="pair mid" id="torn"><img fetchpriority="low" <?=deli_src(dfile('a'))?>  alt=""><img fetchpriority="low" <?=deli_src(dfile('b'))?>  alt=""></div>
<h2 class="mid" id="break"><?=esc_html(dcopy(5))?></h2>
<?php
$scenes=[
 'dough'=>['#356380','ice',19,19],
 'pastry'=>['#0861ad','hero',6,13],
 'bread'=>['#ab5520','bread',8,14],
 'desserts'=>['#721f39','cheesecake',10,15],
 'salads'=>['#246247','scene-salad',21,21],
 'sandwiches'=>['#993921','scene-sandwich',23,23],
 'ready-meals'=>['#164865','scene-meal',25,25]
];
$journey=array_values(array_filter($categories,fn($c)=>get_post_status(did($c))==='publish' && (isset($scenes[$c])||$c==='ododo')));
?>
<div id="shop">
<?php foreach($journey as $c):if($c==='ododo')continue;[$color,$art,$title]=$scenes[$c];?>
<div class="item" data-scene="<?=$c?>" style="background:<?=$color?>">
<h2 class="mid"><?=esc_html(dcopy($title))?></h2>
<img class="mid" <?=deli_later($art)?> alt="">
<p><a href="<?=esc_url(durl($c))?>"><?=esc_html(deli_discover($c))?></a></p></div>
<?php endforeach;?>
<small class="mid"><?=esc_html(dcopy(12))?></small>
<div id="tabs" role="group" aria-label="<?=esc_attr(dt('products'))?>">
<?php foreach($journey as $c):?><button data-step="<?=$c?>"><?=esc_html($c==='ododo'?'ODODO':dcopy($scenes[$c][3]))?></button><?php endforeach;?>
</div>
</div>
<div id="retail" role="region" aria-label="ODODO" inert>
<div id="oPurple"></div>
<div class="oOrbit" aria-hidden="true"></div>
<div id="oChips" aria-hidden="true"></div>
<div class="oProducts" aria-hidden="true">
<?php foreach(['chip-250','chip-500','double-250','double-500'] as $box):?>
<div class="oBox" data-box="<?=$box?>"><img <?=deli_later('ododo-dough-'.$box)?> alt="" decoding="async"></div>
<?php endforeach;?>
<?php foreach([1,2,3,4] as $n):?><div class="oBag"><span class="packet pack<?=$n?>"></span></div><?php endforeach;?>
</div>
<div class="oHeading" id="oDough" dir="ltr">DOUGH <em>COOKIES</em></div>
<div class="oHeading" id="oProtein" dir="ltr">PROTEIN <em>COOKIES</em></div>
<img class="mid" id="brand" <?=deli_later('2')?>  alt="ODODO">
<div id="oHeat" class="mid"></div>
<div class="mid" id="shade"></div>
<div class="mid" id="camera"><div id="pack"><div class="back"></div><div class="side"></div><div class="side r"></div><div class="floor"></div><div class="front"></div><div class="oFill" aria-hidden="true"></div><div class="lid inside"></div><div class="lid"></div></div></div>
<img class="mid ball" <?=deli_later('ball')?>  alt=""><img class="mid ball" <?=deli_later('ball')?>  alt=""><img class="mid ball" <?=deli_later('ball')?>  alt="">
<img class="mid" id="whole" <?=deli_later('cookie')?>  alt="Chocolate chip cookie">
<div class="pair mid" id="halves"><img <?=deli_later('left')?>  alt=""><img <?=deli_later('right')?>  alt=""></div>
<img id="oSnack" class="mid" <?=deli_later('cookie')?> alt="">
<div id="oBadge" class="mid"><strong dir="ltr">15g</strong><span><?=dtr('PROTEIN','بروتين')?></span></div>
<div id="oLinks">
<?php foreach(['dough','dry'] as $line):?>
<a class="oLink" aria-label="<?=esc_attr(dtr('Discover ','اكتشف تشكيلة ').deli_line_label($line))?>" href="<?=esc_url(durl('ododo-'.$line))?>" dir="ltr"><span class="oVerb"><?=dtr('Discover','اكتشف')?></span><?=esc_html(deli_line_label($line))?><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></a>
<?php endforeach;?>
</div>
<div id="oWipe" class="mid" aria-hidden="true"></div>
<button id="replay" class="mid"><?=esc_html(dcopy(16))?></button>
</div>
<canvas id="dust"></canvas><button id="next" aria-label="<?=dtr('Next scene','المشهد التالي')?>">↓</button><div id="meter"></div></main>
