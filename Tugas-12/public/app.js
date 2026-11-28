const input=document.querySelector('#foto'), preview=document.querySelector('#preview');
let url;
input?.addEventListener('change',()=>{const file=input.files[0];if(!file)return;if(!['image/jpeg','image/png'].includes(file.type)||file.size>2097152){alert('Pilih JPG atau PNG maksimal 2 MB.');input.value='';return;}if(url)URL.revokeObjectURL(url);url=URL.createObjectURL(file);preview.src=url;preview.hidden=false;});
