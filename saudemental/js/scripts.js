(function ($) {
  $(document).ready(function () {   

const w = window.innerWidth;
const h = window.innerHeight;

const links = document.querySelectorAll("a.anchor");
 links.forEach((link) => {
   function clickHandler(e) {
      e.preventDefault();
      const href = link.getAttribute("href");
      const offsetTop = document.querySelector(href).offsetTop;     
      window.scroll({
        top: offsetTop - 100,
        behavior: "smooth"
      });
    }
   link.addEventListener("click", clickHandler);
 });

 /* botão do menu */
 $('.menuBtn').click(function () {
  $(this).toggleClass('act');
  if ($(this).hasClass('act')) {
    $('nav').addClass('act');
  } else {
    $('nav').removeClass('act');
  }
});

/* click no menu mobile */
$('nav a').click(function(){
  $('.menuBtn').removeClass('act');
  $('nav').removeClass('act');
});

if(w < h){
  $('ul.socialmedia').appendTo('nav');
}

});
})(jQuery);
