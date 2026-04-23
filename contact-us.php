<!DOCTYPE html>
<html lang="zxx">

<head>

  <!-- Metas -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <meta name="keywords" content="">
  <meta name="description" content="">
  <meta name="author" content="">

  <!-- Title  -->
  <title>Innothoughts</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="assets/imgs/favicon.ico">

  <!-- Including header file -->
  <?php require("header.php"); ?>

  <!-- <body> -->

  <!-- ==================== Start Loading ==================== -->

  <div class="loader-wrap">
    <svg viewBox="0 0 1000 1000" preserveAspectRatio="none">
      <path id="svg" d="M0,1005S175,995,500,995s500,5,500,5V0H0Z"></path>
    </svg>

    <div class="loader-wrap-heading">
      <div class="load-text">
        <span>L</span>
        <span>o</span>
        <span>a</span>
        <span>d</span>
        <span>i</span>
        <span>n</span>
        <span>g</span>
      </div>
    </div>
  </div>

  <!-- ==================== End Loading ==================== -->


  <div class="cursor"></div>


  <!-- ==================== Start progress-scroll-button ==================== -->

  <div class="progress-wrap cursor-pointer">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
  </div>

  <!-- ==================== End progress-scroll-button ==================== -->



  <!-- ==================== Start Navbar ==================== -->


  <!-- ==================== End Navbar ==================== -->

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>

        <!-- ==================== Start Header ==================== -->

        <header class="about-hed section-padding pb-0">
          <div class="container"
            style="translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">
            <div class="caption mb-60">
              <h1 class="sec-head">Let’s Build Something Together</h1>
              <div class="row justify-content-end">
                <div class="col-lg-5">
                  <div class="text mt-10">
                    <p>Have a question or an idea? Reach out to our team—we’re here to collaborate, support, and bring
                      your vision to life.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="container-fluid p-0">
            <div class="main-marq shadow-off">
              <div class="slide-har st1">
                <div class="box">
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                </div>
                <div class="box">
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                  <div class="item">
                    <h5><span>Contact Us</span>
                    </h5>
                  </div>
                </div>
              </div>
            </div>
            <div class="fit-img">
              <img src="images/services/contact-us.png" alt="" class="upThumbnail">
            </div>
          </div>
        </header>

        <!-- ==================== End Header ==================== -->

        <!-- ==================== Start Form and Content ==================== -->

        <section class="contact-pg section-padding paddTop80">
          <div class="container">
            <div class="row">
              <div class="col-lg-12 ">
                <div class="sec-head mb-80 md-mb50 d-flex align-items-center wow fadeInUp" data-wow-delay="0.4s">
                  <div class="w-100">
                    <span class="text-span">Contact Us</span>
                    <div class="gradient-line heading-bg-purple"></div>
                    <h2 class="">We’re Here to Help</h2>
                    <div class="our-service">
                      <span>Get In Touch</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-5 valign">
                <div class="full-width align-self-start">
                  <div class="sec-head mb-60 wow fadeInUp" data-wow-delay="0.4s">
                    <h2 class="text-u">
                      Let's make your <br> brand <span class="fw-200">
                        brilliant!</span>
                    </h2>
                    <p class="mt-20 mb-20">If you would like to work with us or just want to get in
                      touch, we’d love to hear from you!</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 offset-lg-1 valign">
                <div class="full-width gray-background wow fadeInUp" data-wow-delay="0.4s">
                  <div class="sec-head mb-40 career-op-content">
                    <h4>Message</h4>
                    <p>Please complete the form below to apply for a position :</p>
                  </div>

                  <form id="contact-form" method="post">

                    <div class="messages"></div>

                    <div class="controls row">

                      <div class="col-lg-6">
                        <div class="form-group mb-30">
                          <label for="form_name">First Name <span class="star">*</span></label>
                          <input id="form_name" type="text" name="name" placeholder="Your first name"
                            required="required">
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group mb-30">
                          <label for="form_lastname">Last Name<span class="star">*</span></label>
                          <input id="form_lastname" type="text" name="lastname" placeholder="Your last name"
                            required="required">
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group mb-30">
                          <label for="form_mobile">Mobile Number<span class="star">*</span></label>
                          <input id="form_mobile" type="text" name="mobile" placeholder="Your mobile number"
                            required="required">
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group mb-30">
                          <label for="form_address">Email Address*<span class="star">*</span></label>
                          <input id="form_address" type="email" name="email" placeholder="Your email address"
                            required="required">
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="form-group">
                          <label for="form_message">Message</label>
                          <textarea id="form_message" name="message" placeholder="Write your message here..." rows="4"
                            required="required"></textarea>
                        </div>
                        <div class="mt-30">
                          <div class="ml-auto">
                            <button type="submit" class="butn butn-md butn-bord butn-rounded">
                              <span class="text">Send Your Message</span>
                              <span class="icon ml-10">
                                <i class="fa-solid fa-chevron-right"></i>
                              </span>
                            </button>
                          </div>
                        </div>
                      </div>

                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- ==================== End Form and Content ==================== -->

        <section class="">
          <div class="map-box overflow-hidden">
            <div class="container-fluid p-0">
              <div class="row no-gutters">
                <div class="col-md-12">
                  <div class="contact-map">
                    <!-- <iframe
                      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d945.9301630175165!2d73.      81320376948483!3d18.496308470741294!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.      1!3m3!1m2!1s0x3bc2bf18c29763d9%3A0xe11f552687c6b8c3!2sGreenarray%20Genomic%20Research%20%26%20Soluti      ons%20Private%20Limited%2C%20Pune!5e0!3m2!1sen!2sin!4v1746873846144!5m2!1sen!2sin"
                      class="w-100" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                      referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                    <iframe
                      src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d121053.25176312658!2d73.79437116602831!3d18.532782742849502!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1751612427789!5m2!1sen!2sin"
                      width="600" height="450" style="border:0;" allowfullscreen="" class="w-100" width="600"
                      height="450" style="border:0;" loading="lazy"
                      referrerpolicy="no-referrer-when-downgrade"></iframe>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>

      <!-- ==================== Start Footer ==================== -->

      <?php require("footer.php"); ?>

      <!-- ==================== End Footer ==================== -->
    </div>
  </div>
  </body>

</html>