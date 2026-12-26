document.addEventListener('DOMContentLoaded',()=>{
 const progress=document.createElement('div');progress.className='scroll-progress';document.body.appendChild(progress);
 const update=()=>{const max=document.documentElement.scrollHeight-innerHeight;progress.style.width=(max>0?scrollY/max*100:0)+'%'};update();window.addEventListener('scroll',update,{passive:true});
 const toggle=document.querySelector('.menu-toggle'),nav=document.querySelector('.main-nav');
 if(toggle&&nav&&!toggle.hasAttribute('data-bs-toggle'))toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));toggle.textContent=open?'×':'☰'});
 const year=document.getElementById('year');if(year)year.textContent=new Date().getFullYear();
 const targets=document.querySelectorAll('.section-heading,.quote-form,.tracking-panel,.extra-section,.section-photo-pair,.trust-grid>div');
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');observer.unobserve(e.target)}}),{threshold:.12,rootMargin:'0px 0px -35px 0px'});targets.forEach(el=>{el.classList.add('reveal');observer.observe(el)})}else targets.forEach(el=>el.classList.add('visible'));

 // Interactive water-ripple highlight on logistics photos
 document.querySelectorAll('.section-photo').forEach(photo=>{
   photo.addEventListener('pointermove',e=>{
     const r=photo.getBoundingClientRect();
     photo.style.setProperty('--ripple-x',((e.clientX-r.left)/r.width*100)+'%');
     photo.style.setProperty('--ripple-y',((e.clientY-r.top)/r.height*100)+'%');
   });
 });
 const form=document.getElementById('quoteForm');if(form)form.addEventListener('submit',e=>{e.preventDefault();const d=new FormData(form);const subject=encodeURIComponent('Website enquiry – '+d.get('service'));const body=encodeURIComponent('Name: '+d.get('name')+'\nEmail: '+d.get('email')+'\nPhone: '+d.get('phone')+'\nService: '+d.get('service')+'\nDetails: '+d.get('details'));window.location.href='mailto:tiwarisuraj220494@gmail.com?subject='+subject+'&body='+body});
 const track=document.getElementById('trackForm');if(track)track.addEventListener('submit',e=>{e.preventDefault();const ref=new FormData(track).get('reference');const subject=encodeURIComponent('Shipment status request – '+ref);const body=encodeURIComponent('Please share an update for shipment/reference number: '+ref);window.location.href='mailto:deepakmali111199@gmail.com?subject='+subject+'&body='+body});
});








/* =========================================
   HOME HERO - AUTOMATIC IMAGE SLIDER
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const slider = document.querySelector(".home-hero-image");

    if (!slider) return;

    const slides = slider.querySelectorAll(".hero-slide");
    const dots = slider.querySelectorAll(".hero-slider-dots button");

    let currentSlide = 0;
    let sliderInterval;

    function showSlide(index) {

        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle("active", i === index);
        });

        currentSlide = index;
    }

    function startSlider() {

        clearInterval(sliderInterval);

        sliderInterval = setInterval(function () {
            showSlide((currentSlide + 1) % slides.length);
        }, 4000);

    }

    dots.forEach((dot, index) => {

        dot.addEventListener("click", function () {
            showSlide(index);
            startSlider();
        });

    });

    showSlide(0);
    startSlider();

});
