  var navbar = document.getElementById("navbar");
  var sticky = navbar.offsetTop;
  let mybutton = document.getElementById("topBtn");

  window.onscroll = function() {
    stickNavbar();
    scrollFunction();
  };

  function stickNavbar() {
    if (window.scrollY >= sticky) {
      navbar.classList.add("sticky");
    } else {
      navbar.classList.remove("sticky");
    }
  }

  function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
      mybutton.style.display = "block";
    } else {
      mybutton.style.display = "none";
      navbar.classList.remove("sticky");
    }
}


  function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
  }

  let index = 0;
  showSlides();

  function showSlides() {
    let slides = document.getElementsByClassName("slides");
    for (let i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    index++;
    if (index > slides.length) {index = 1}
    slides[index - 1].style.display = "block";
    setTimeout(showSlides, 2000);
  }