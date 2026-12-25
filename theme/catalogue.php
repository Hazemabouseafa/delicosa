<?php
defined('ABSPATH')||exit;
function deli_whatsapp_number(){
 $digits=strtr((string)dox('whatsapp'),array_combine(preg_split('//u','٠١٢٣٤٥٦٧٨٩',-1,PREG_SPLIT_NO_EMPTY),range(0,9)));
 $digits=preg_replace('/^00/','',preg_replace('/\D/','',$digits));
 if(preg_match('/^01[0125][0-9]{8}$/D',$digits))$digits='20'.substr($digits,1);
 return preg_match('/^[1-9][0-9]{7,14}$/D',$digits)?$digits:'';
}
function deli_spec_groups(){
 return [
 'sku'=>['SKU Info','بيانات الصنف',['sku','gtin','weight','units','case_net','case_gross','size','pallet','moq','life','storage','prep','docs']],
 'ingredients'=>['Ingredients','المكونات',['ingredients']],
 'nutrition'=>['Nutritionals','القيم الغذائية',['nutrition','protein','sugar','carbs']],
 'allergens'=>['Allergens','مسببات الحساسية',['allergens']]
 ];
}
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('deli-catalogue',dasset('catalogue.css'),['deli-buttons'],filemtime(__DIR__.'/catalogue.css'));
},120);

// The catalogue groups variants under one product. Keep each supplied code paired with its size.
function deli_import_specs(){
 if(!get_option('deli_collection_version')||get_option('deli_specs_19'))return;
 $data=json_decode(file_get_contents(__DIR__.'/product-data.json'),true);
 if(!$data)return;
 foreach(deli_all_products() as $p){
  $id=$p->ID;
  $key=dm($id,'key');
  $art=dm($id,'pic');
  $values=$data[$key]??$data[$art]??[];
  foreach($values as $k=>$v)if(!metadata_exists('post',$id,'_d_'.$k))add_post_meta($id,'_d_'.$k,$v,true);
 }
 update_option('deli_specs_19',1);
}
add_action('after_switch_theme','deli_import_specs',50);
add_action('admin_init',function(){if(current_user_can('manage_options'))deli_import_specs();},50);
