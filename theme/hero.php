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
<div id="shop">
<div class="item" style="background:#0861ad"><h2 class="mid"><?=esc_html(dcopy(6))?></h2><img class="mid" <?=deli_src(dfile('hero'))?>  alt="Croissant"><p><a href="<?=esc_url(durl('pastry'))?>"><?=esc_html(dcopy(7))?> ↗</a></p></div>
<div class="item" style="background:#ab5520"><h2 class="mid"><?=esc_html(dcopy(8))?></h2><img class="mid" <?=deli_later('bread')?>  alt="Bread"><p><a href="<?=esc_url(durl('bread'))?>"><?=esc_html(dcopy(9))?> ↗</a></p></div>
<div class="item" style="background:#721f39"><h2 class="mid"><?=esc_html(dcopy(10))?></h2><img class="mid" <?=deli_later('cheesecake')?>  alt="<?=dtr('Classic cheesecake slice','شريحة تشيز كيك سادة')?>" ><p><a href="<?=esc_url(durl('desserts'))?>"><?=esc_html(dcopy(11))?> ↗</a></p></div>
<small class="mid"><?=esc_html(dcopy(12))?></small>
<div id="tabs"><button><?=esc_html(dcopy(13))?></button><button><?=esc_html(dcopy(14))?></button><button><?=esc_html(dcopy(15))?></button></div>
</div>
<div id="retail">
<img class="mid" id="brand" <?=deli_later('2')?>  alt="ODODO">
<div class="mid" id="shade"></div>
<div class="mid" id="camera"><div id="pack"><div class="back"></div><div class="side"></div><div class="side r"></div><div class="floor"></div><div class="front"></div><div class="lid inside"></div><div class="lid"></div></div></div>
<img class="mid ball" <?=deli_later('ball')?>  alt=""><img class="mid ball" <?=deli_later('ball')?>  alt=""><img class="mid ball" <?=deli_later('ball')?>  alt="">
<img class="mid" id="whole" <?=deli_later('cookie')?>  alt="Chocolate chip cookie">
<div class="pair mid" id="halves"><img <?=deli_later('left')?>  alt=""><img <?=deli_later('right')?>  alt=""></div>
<p id="caption"><a href="<?=esc_url(durl('ododo'))?>"></a></p><button id="replay" class="mid"><?=esc_html(dcopy(16))?></button>
</div>
<canvas id="dust"></canvas><button id="next" aria-label="<?=dtr('Next scene','المشهد التالي')?>">↓</button><div id="meter"></div></main>
