function toggleMode(){
 document.body.classList.toggle('dark');
 localStorage.setItem('mode',document.body.classList.contains('dark')?'dark':'light');
}
window.onload=function(){
 if(localStorage.getItem('mode')==='dark') document.body.classList.add('dark');
}