<?php
defined('ABSPATH') || exit;
function deli_seed(){
 if(get_option('deli_ids'))return;
 deli_types();
 $rows=[
 ['home','Home','الرئيسية','ice','Frozen Bakery','مخبوزات مجمّدة'],
 ['about','About Delicosa','عن دليكوسا','4','Delicosa Food Industries began in Egypt in 2023. Our first question was simple. How can a café serve a fresh batch at the busiest hour, and still bake only what it needs?\nWe make frozen bakery products for professional kitchens and bring the same idea home through ODODO.','تأسست دليكوسا للصناعات الغذائية في مصر عام ٢٠٢٣. بدأنا بسؤال بسيط. كيف يقدّم المقهى مخبوزات طازجة وقت الزحام، بالكمية التي يحتاجها فقط؟\nنصنع مخبوزات مجمّدة للمطابخ المتخصصة، ونقدّم تجربة الخَبز في البيت من خلال أودودو.'],
 ['products','Our products','منتجاتنا','hero','Find a bake for your breakfast basket, sandwich menu or dessert counter.','اختر ما يناسب سلة الإفطار أو قائمة السندويتشات أو ركن الحلويات.'],
 ['pastry','Pastry','المعجنات','hero','From a plain croissant to a sweet pastry, serve a warm batch alongside the morning coffee.','من الكرواسون السادة إلى المعجنات الحلوة، قدّم مخبوزات دافئة مع قهوة الصباح.'],
 ['bread','Bread','الخبز','bread','Build your bread basket with rolls, loaves and sliced toast.','نوّع سلة الخبز بين الأرغفة الصغيرة والخبز الكبير وشرائح التوست.'],
 ['desserts','Desserts','الحلويات','cake','Choose a dessert for the counter and thaw the portions you need according to the pack.','اختر ما يناسب ركن الحلويات، وأذب الكمية المطلوبة حسب تعليمات العبوة.'],
 ['foodservice','Foodservice','للمطاعم والفنادق','5','Plan breakfast for hotel guests, stock a café counter or prepare a lunch menu. Tell us which products you need, where you serve and your expected quantities.','سواء كنت تجهّز إفطار فندق أو تعرض المخبوزات في مقهى أو تخطط لقائمة غداء، أخبرنا بالأصناف المطلوبة ومكان التوريد والكميات المتوقعة.'],
 ['ododo','ODODO','أودودو','box','Fresh cookies at home, one tray at a time. Our frozen chocolate chip cookie dough comes in a 250 g pack. Follow the baking instructions on the box.','كوكيز دافئة من فرنك، صينية تلو الأخرى. عجينة أودودو المجمّدة بقطع الشوكولاتة متوفرة في عبوة ٢٥٠ جم. اتبع تعليمات الخَبز على العبوة.'],
 ['quality','Our quality','الجودة','4','The layers of a croissant start with ingredient selection. Our pastry line uses automated production to keep batches consistent.\nDifferent products need different finishes. Pastries are baked, while our thaw-and-serve desserts are portioned for service. Ask us for product-specific information before ordering.','تبدأ طبقات الكرواسون باختيار المكونات. نستخدم خطوط إنتاج آلية للحفاظ على تجانس دفعات المعجنات.\nتختلف طريقة التحضير حسب الصنف. تُخبز المعجنات، بينما تُقدّم الحلويات المخصّصة للإذابة بعد فك التجميد. اطلب تفاصيل الصنف قبل التوريد.'],
 ['recipes','Recipes','وصفات وأفكار','6','Serving ideas for the café and the kitchen at home.','أفكار لتقديم منتجات دليكوسا في المقهى والبيت.'],
 ['resources','Resources','الكتالوج','bread','Download our bakery catalogue to review the range with your team.','حمّل كتالوج المخبوزات وشارك التشكيلة مع فريقك.'],
 ['contact','Contact us','تواصل معنا','ice','Ask about supply, product details or ODODO. We use the details you provide to respond to your enquiry.','اسأل عن التوريد أو تفاصيل المنتجات أو أودودو. نستخدم بياناتك للرد على استفسارك.'],
 ['croissant','Croissant','كرواسون','hero','A flaky pastry for breakfast buffets and coffee breaks.','معجنات بطبقات هشّة لبوفيه الإفطار واستراحات القهوة.','pastry'],
 ['sweet','Sweet pastries','معجنات حلوة','4','Pair a selection of sweet pastries with tea or coffee.','قدّم تشكيلة من المعجنات الحلوة مع الشاي أو القهوة.','pastry'],
 ['rolls','Bread rolls','خبز صغير','5','Small rolls for breakfast baskets or mini sandwiches.','أرغفة صغيرة لسلال الإفطار والسندويتشات الصغيرة.','bread'],
 ['loaves','Loaves','أرغفة الخبز','bread','Slice to order for sandwiches or serve alongside soup.','قطّع الرغيف حسب الطلب للسندويتشات أو قدّمه مع الحساء.','bread'],
 ['toast','Tin toast','توست','5','Sliced bread for toasted sandwiches and breakfast service.','شرائح خبز للسندويتشات المحمّصة ووجبات الإفطار.','bread'],
 ['cakes','Cakes','كيك','cake','Thaw and serve cake portions for a dessert display.','حصص كيك لركن الحلويات تُقدّم بعد فك التجميد.','desserts'],
 ['sweets','Assorted desserts','حلويات متنوعة','6','A selection of sweets to round off a meal.','تشكيلة من الحلويات لتختتم بها الوجبة.','desserts'],
 ['cookies','Chocolate chip cookie dough','عجينة كوكيز بقطع الشوكولاتة','box','ODODO frozen cookie dough · 250 g. Bake according to the instructions on the pack.','عجينة كوكيز أودودو المجمّدة بوزن ٢٥٠ جم. تُخبز حسب التعليمات على العبوة.','ododo'],
 ['fig','Fig & cheese croissant','كرواسون بالتين والجبن','hero','You’ll need a baked croissant, soft cheese, sliced figs and honey.\n1. Split the croissant lengthwise.\n2. Spread the cheese and layer the figs on top.\n3. Finish with honey and serve.','المكونات هي كرواسون مخبوز وجبن كريمي وتين مقطّع وعسل.\n١. افتح الكرواسون بالطول.\n٢. افرد الجبن وأضف شرائح التين.\n٣. أضف قليلًا من العسل وقدّمه.','recipe'],
 ['tomato','Tomato toast','توست بالطماطم','bread','You’ll need bread, tomato, olive oil and basil.\n1. Toast two slices of bread.\n2. Dice the tomato and toss with olive oil.\n3. Spoon over the toast and add basil leaves.','المكونات هي خبز وطماطم وزيت زيتون وريحان.\n١. حمّص شريحتين من الخبز.\n٢. قطّع الطماطم واخلطها بزيت الزيتون.\n٣. وزّع الخليط على الخبز وأضف أوراق الريحان.','recipe'],
 ['sandwich','Cookie ice cream sandwich','ساندويتش آيس كريم بالكوكيز','cookie','You’ll need two ODODO cookies and vanilla ice cream.\n1. Bake the cookies according to the pack and let them cool.\n2. Put a scoop of ice cream on one cookie.\n3. Top with the other cookie and serve immediately.','المكونات هي قطعتان من كوكيز أودودو وآيس كريم فانيليا.\n١. اخبز الكوكيز حسب تعليمات العبوة واتركها تبرد.\n٢. ضع كرة آيس كريم على إحدى القطعتين.\n٣. غطّها بالقطعة الثانية وقدّمها فورًا.','recipe']
 ];
 $ids=[];
 foreach($rows as $i=>$row){
 [$key,$title,$ar,$pic,$en,$arab]=$row;$cat=$row[6]??'';
 $id=wp_insert_post(['post_type'=>!$cat?'page':($cat=='recipe'?'d_recipe':'d_product'),'post_title'=>$title,'post_name'=>$key,'post_status'=>'publish','menu_order'=>$i,'post_content'=>str_replace('\\n',"\n",$en)]);
 if(!$id)continue;
 foreach(['arabic'=>$ar,'body'=>str_replace('\\n',"\n",$arab),'pic'=>$pic,'cat'=>$cat,'key'=>$key] as $k=>$v)update_post_meta($id,'_d_'.$k,$v);
 $ids[$key]=$id;
 }
 update_option('deli_ids',$ids);
 if(!get_option('page_on_front')&&isset($ids['home'])){update_option('show_on_front','page');update_option('page_on_front',$ids['home']);}
}
add_action('after_switch_theme','deli_seed');
