<!-- Favicon -->
<link rel="shortcut icon" href="images/fav.png">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
  rel="stylesheet">

<!-- Plugins -->
<link rel="stylesheet" href="css/plugins.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">

<!-- swiper cdn -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<!-- Parallax img animation cdn -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- my css style -->
<link rel="stylesheet" href="css/style.css">

<!-- Core Style Css -->
<link rel="stylesheet" href="css/common_style.css">
<link rel="stylesheet" href="css/home9-style.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>
new WOW().init();
</script>

<script>
gsap.registerPlugin(ScrollTrigger);

gsap.from(".fade-up", {
  y: 50,
  opacity: 0,
  duration: 1,
  ease: "power3.out",
  scrollTrigger: {
    trigger: ".fade-up",
    start: "top 80%", // when top of element hits 80% of viewport
    toggleActions: "play none none none"
  }
});
</script>

</head>

<body>

  <!-- ==================== Start Navbar ==================== -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">

      <!-- Logo -->
      <a class="logo" href="index.php">
        <img src="images/Innothoughts logo.png" alt="logo">
      </a>

      <!-- navbar links -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav">
          <!-- <li class="nav-item">
            <a class="nav-link " href="index.php">Home</a>
          </li> -->
          <li class="nav-item">
            <a class="nav-link" href="about-us.php">About Us</a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link" href="our-works.php">Our Work</a>
          </li> -->
          <!-- <li class="nav-item">
            <a class="nav-link" href="unite-for-growth.php">Partners</a>
          </li> -->
          <li class="nav-item">
            <a class="nav-link" href="our-services.php">Our Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="our-blogs.php">Blog</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="career.php">Careers</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="faq.php">FAQs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact-us.php">Contact Us</a>
          </li>
          </li>
        </ul>
        <div class="ml-auto mr-20">
          <a href="contact-us.php" class="butn butn-md butn-bord butn-rounded">
            <div class="d-flex align-items-center">
              <span>Get In Touch</span>
              <span class="icon ml-10">
                <i class="fa-solid fa-chevron-right"></i>
              </span>
            </div>
          </a>
        </div>
      </div>
      <div class="topnav d-flex align-items-center">
        <!-- <a href="../inner_pages/contact.html" class="butn butn-rounded">
          <div class="d-flex align-items-center">
            <span>Start Project</span>
            <span class="icon ml-10">
              <img src="../common/imgs/icons/arrow-top-right.svg" alt="">
            </span>
          </div>
        </a> -->
        <div class="menu-icon cursor-pointer">
          <span class="icon ti-align-right"></span>
        </div>
      </div>
    </div>
  </nav>

  <div class="hamenu">
    <div class="close-menu cursor-pointer ti-close"></div>
    <div class="container-fluid rest d-flex">
      <div class="menu-links">
        <ul class="main-menu rest">
          <li>
            <!-- <div class="o-hidden">
              <a href="index.php">
                <div class="link cursor-pointer dmenu"><span class="fill-text" data-text="Home">Home</span>
                  <i></i>
                </div>
              </a>
            </div> -->
            <!-- <div class="sub-menu">
              <ul>
                <li>
                  <a href="../startup_agency/index.html" class="sub-link">Startup Agency</a>
                </li>
                <li>
                  <a href="../creative-studio/index.html" class="sub-link">Creative Studio</a>
                </li>
                <li>
                  <a href="../creative_agency/index.html" class="sub-link">Creative Agency</a>
                </li>
                <li>
                  <a href="../digital-marketing/index.html" class="sub-link">Digital Marketing</a>
                </li>
                <li>
                  <a href="../modern_portfolio/index.html" class="sub-link">Modern Portfolio</a>
                </li>
                <li>
                  <a href="../digital_studio/index.html" class="sub-link">Digital Studio</a>
                </li>
                <li>
                  <a href="../modern_agency/index.html" class="sub-link">Modern Agency</a>
                </li>
                <li>
                  <a href="../creative_agency2/index.html" class="sub-link">Creative Agency 2</a>
                </li>
              </ul>
            </div> -->
            <!-- </li>
          <li>
            <div class="o-hidden">
              <div class="link cursor-pointer dmenu"><span class="fill-text" data-text="Pages">Pages</span>
                <i></i>
              </div>
            </div>
            <div class="sub-menu">
              <ul>
                <li>
                  <a href="../inner_pages/about.html" class="sub-link">About Us</a>
                </li>
                <li>
                  <a href="../inner_pages/services.html" class="sub-link">Our Services</a>
                </li>
                <li>
                  <a href="../inner_pages/service-details.html" class="sub-link">Services Details</a>
                </li>
                <li>
                  <a href="../inner_pages/team.html" class="sub-link">Our Team</a>
                </li>
                <li>
                  <a href="../inner_pages/pricing.html" class="sub-link">Pricing</a>
                </li>
                <li>
                  <a href="../inner_pages/faqs.html" class="sub-link">FAQS</a>
                </li>
                <li>
                  <a href="../inner_pages/contact.html" class="sub-link">Contact Us</a>
                </li>
              </ul>
            </div>
          </li>
          <li>
            <div class="o-hidden">
              <div class="link cursor-pointer dmenu"><span class="fill-text" data-text="Portfolio">Portfolio</span>
                <i></i>
              </div>
            </div>
            <div class="sub-menu">
              <ul>
                <li>
                  <a href="../inner_pages/portfolio-standard.html" class="sub-link">Standard</a>
                </li>
                <li>
                  <a href="../inner_pages/portfolio-gallery.html" class="sub-link">Gallery</a>
                </li>
                <li>
                  <a href="../inner_pages/portfolio-cards.html" class="sub-link">Card</a>
                </li>
                <li>
                  <a href="../inner_pages/portfolio-layout2.html" class="sub-link">Grid 2 Column</a>
                </li>
                <li>
                  <a href="../inner_pages/portfolio-layout3.html" class="sub-link">Gid 3 Column</a>
                </li>
                <li>
                  <a href="../inner_pages/portfolio-layout4.html" class="sub-link">Grid 4 Column</a>
                </li>
                <li>
                  <a href="../inner_pages/project-details.html" class="sub-link">Project Details</a>
                </li>
              </ul>
            </div>
          </li> -->
          <li>
            <div class="o-hidden">
              <a href="index.php" class="link"><span class="fill-text" data-text="Home">Home</span></a>
            </div>
          </li>
          <li>
            <div class="o-hidden">
              <a href="about-us.php" class="link"><span class="fill-text" data-text="About Us">About Us</span></a>
            </div>
          </li>
          <li>
            <div class="o-hidden">
              <div class="link cursor-pointer dmenu"><span class="fill-text" data-text="Our Services">Our
                  Services</span>
                <i></i>
              </div>
            </div>
            <div class="sub-menu">
              <ul>
                <li>
                  <a href="digital-marketing.php" class="sub-link">Digital Services</a>
                </li>
                <li>
                  <a href="product-development.php" class="sub-link">Product Development</a>
                </li>
                <li>
                  <a href="software-services.php" class="sub-link">Software Services</a>
                </li>
                <li>
                  <a href="consulting.php" class="sub-link">Consulting</a>
                </li>
              </ul>
            </div>
          </li>

          <li>
            <div class="o-hidden">
              <a href="our-blogs.php" class="link"><span class="fill-text" data-text="Blog">Blog</span></a>
            </div>
          </li>
          <!-- <li>
            <div class="o-hidden">
              <a href="unite-for-growth.php" class="link"><span class="fill-text"
                  data-text="Partners">Partners</span></a>
            </div>
          </li> -->
          <li>
            <div class="o-hidden">
              <a href="career.php" class="link"><span class="fill-text" data-text="Careers">Careers</span></a>
            </div>
          </li>
          <li>
            <div class="o-hidden">
              <a href="faq.php" class="link"><span class="fill-text" data-text="FAQs">FAQs</span></a>
            </div>
          </li>
          <li>
            <div class="o-hidden">
              <a href="contact-us.php" class="link"><span class="fill-text" data-text="Contact Us">Contact
                  Us</span></a>
            </div>
          </li>

        </ul>

      </div>
      <div class="cont-info valign">
        <div class="text-center full-width">
          <div class="logo">
            <img src="images/Innothoughts logo.png" alt="logo">
          </div>
          <div class="social-icon mt-40">
            <a href="https://www.facebook.com/pages/InnoThoughts/173879676041940" target="_blank"> <i
                class="fab fa-facebook-f"></i> </a>
            <a href="https://www.instagram.com/Innothoughts/" target="_blank"> <i class="fab fa-instagram"></i> </a>
            <a href="https://www.linkedin.com/company/110523129/admin/dashboard/" target="_blank"> <i
                class="fab fa-linkedin-in"></i>
            </a>
          </div>
          <div class="item mt-30">
            <h5>Innothoughts Systems Pvt.Ltd. Office No-7 to 11, <br>2nd Floor,Millennium Star, Balkrishna Sakharam
              Dhole Patil Rd, <br>Near Ruby Hall, Sangamvadi, Pune, Maharashtra, Pune 411001</h5>
          </div>
          <div class="item mt-10">
            <h5><a href="mailto:info@innothoughts.com">info@innothoughts.com</a></h5>
            <h5 class="underline"><a href="tel:7218288288">7218288288</a></h5>
          </div>
        </div>
      </div>
    </div>
  </div>