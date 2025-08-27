$(document).ready(function(){
    if ($(window).width()>992){
        $(window).scroll(function(){
            if ($(this).scrollTop()>500){
                $('.BackTop').fadeIn();
            } else{
                $('.BackTop').fadeOut();
            }
        });
    };
    if ($(window).width()<991){
        $(window).scroll(function(){
            if ($(this).scrollTop()>200){
                $('.BackTop').fadeIn();
            } else{
                $('.BackTop').fadeOut();
            }
        });
    };
    $('.BackTop').click(function(){
        $('body,html').animate({scrollTop:0}, 1);
        return false;
    });
});
const Clients = new Swiper(".Clients",{
  slidesPerView:1.5,loop:true,speed:5000,spaceBetween:50,
  autoplay:{enabled:true,delay:0,disableOnInteraction:false,pauseOnMouseEnter:true,},
  breakpoints:{'320':{slidesPerView:2.2,spaceBetween:30},'420':{slidesPerView:2.5,spaceBetween:30},'768':{slidesPerView:3},'1200':{slidesPerView:4}}
});
const Testis = new Swiper(".Testis",{spaceBetween:9,centeredSlides:true,loop:true,slidesPerView:'auto',
  autoplay:{delay:3000},
  pagination:{el:".swiper-pagination",clickable:true,},
  breakpoints:{'768':{spaceBetween:20}}
});
const TestisBvA = new Swiper(".TestisBvA",{spaceBetween:9,centeredSlides:true,loop:true,slidesPerView:1,
  autoplay:{delay:3000},
  pagination:{el:".swiper-pagination",clickable:true,},
  breakpoints:{'768':{spaceBetween:20}}
});
if ($(window).width()<991){
    const TopRated = new Swiper(".TopRated",{spaceBetween:9,centeredSlides:true,loop:true,slidesPerView:1,
        autoplay:{delay:3000},
        pagination:{el:".swiper-pagination",clickable:true,},
        breakpoints:{'768':{spaceBetween:20}}
    });
}
window.addEventListener('load', () => {
  registerSW();
});
async function registerSW() {
  if ('serviceWorker' in navigator) {
    try {
      await navigator
        .serviceWorker
        .register('js/sw.js');
    }
    catch (e) {
      console.log('SW registration failed');
    }
  }
}
jQuery.event.special.touchstart = {
    setup: function (_, ns, handle) {
        this.addEventListener("touchstart", handle, { passive: !ns.includes("noPreventDefault") });
    }
};
jQuery.event.special.touchmove = {
    setup: function (_, ns, handle) {
        this.addEventListener("touchmove", handle, { passive: !ns.includes("noPreventDefault") });
    }
};
jQuery.event.special.wheel = {
    setup: function (_, ns, handle) {
        this.addEventListener("wheel", handle, { passive: true });
    }
};
jQuery.event.special.mousewheel = {
    setup: function (_, ns, handle) {
        this.addEventListener("mousewheel", handle, { passive: true });
    }
};