(() => {
 const root=document.querySelector('.dcEditor')
 if(!root)return
 const get=s=>root.querySelector(s)
 const preview=get('#dcPreview'), id=get('#_thumbnail_id'), reset=get('#dcReset')
 const status=get('#dcStatus'), publish=document.getElementById('publish')
 const button=get('#dcSave')
 root.querySelectorAll('[name=dcat]').forEach(radio=>radio.addEventListener('change',()=>{
   get('#dcRetail').hidden=radio.value!=='ododo'
 }))
 let frame
 function changed(){
   id.dispatchEvent(new Event('change',{bubbles:true}))
   status.textContent='الصورة جاهزة. احفظ المنتج لتأكيد التغيير.'
 }
 get('#dcPick')?.addEventListener('click',()=>{
   if(!frame){
     frame=wp.media({title:'ارفع صورة المنتج أو اختر من المكتبة',button:{text:'استخدام الصورة'},library:{type:'image'},multiple:false})
     frame.on('select',()=>{
       const file=frame.state().get('selection').first().toJSON()
       const img=new Image()
       img.src=file.sizes?.medium?.url||file.url
       img.alt=file.alt||''
       preview.replaceChildren(img)
       id.value=file.id
       reset.hidden=false
       changed()
     })
   }
   frame.open()
 })
 reset?.addEventListener('click',()=>{
   preview.replaceChildren(get('#dcOriginal').content.cloneNode(true))
   id.value='-1'
   reset.hidden=true
   changed()
 })
 const pdfPick=get('#dcSheetPick')
 if(pdfPick){
   const field=get('#dcSheetId'),file=get('#dcSheetFile'),remove=get('#dcSheetRemove'),note=get('#dcSheetNote')
   let picker
   function setSheet(item){
     field.value=item?item.id:'0'
     field.dispatchEvent(new Event('change',{bubbles:true}))
     file.hidden=remove.hidden=!item
     if(item){
       file.href=item.url
       file.textContent=item.filename||item.title
     }else file.removeAttribute('href')
     note.textContent=item?'اضغط على اسم الملف لمعاينته ثم احفظ المنتج.':'احفظ المنتج لإزالة الملف منه. سيبقى الملف في مكتبة الوسائط.'
   }
   pdfPick.onclick=()=>{
     if(!picker){
       picker=wp.media({title:'رفع أو اختيار ملف المواصفات PDF',library:{type:'application/pdf'},button:{text:'استخدام ملف المواصفات'},multiple:false})
       picker.on('select',()=>{
         const item=picker.state().get('selection').first()?.toJSON()
         if(item?.mime!=='application/pdf'||!item.id||!item.url){
           note.textContent='اختر ملف PDF فقط.'
           return
         }
         setSheet(item)
       })
     }
     picker.open()
   }
   remove.onclick=()=>setSheet(null)
 }
 if(!publish){button.hidden=true;return}
 button.addEventListener('click',()=>publish.click())
 publish.addEventListener('click',e=>{
   const missing=[['[name=dcat]','اختار قسم المنتج.',!get('[name=dcat]:checked')],['[name=darabic]','أدخل اسم المنتج بالعربية.'],['#title','أدخل اسم المنتج بالإنجليزية.']]
   for(const [selector,message,empty] of missing){
     const field=get(selector)
     if(empty??!field.value.trim()){
       e.preventDefault()
       e.stopImmediatePropagation()
       status.textContent=message
       field.focus()
       return
     }
   }
   status.textContent=''
 },true)
})()
