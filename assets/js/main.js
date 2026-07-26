// assets/js/main.js - minimal interactivity, dark mode toggle, file preview, and AOS init
function toggleDarkMode() {
  document.body.classList.toggle('dark-mode');
  const button = document.querySelector('#darkModeToggle');
  if (button) {
    button.textContent = document.body.classList.contains('dark-mode') ? 'Light' : 'Dark';
  }
  Swal.fire({toast:true,position:'top-end',timer:1200,title:'Theme switched'});
}

document.addEventListener('DOMContentLoaded', function(){
  const dm = document.querySelector('#darkModeToggle');
  if(dm){
    dm.addEventListener('click', toggleDarkMode);
  }
});
