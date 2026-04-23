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

        <section>
          <div class="container">
            <div class="row">
              <div class="col-6">

              </div>
              <div class="col-6">

              </div>
            </div>
          </div>
        </section>

        <!-- ==================== Start Form and Content ==================== -->

        <section class="contact-pg section-padding gradient-img-container">
          <div class="container">
            <div class="row">
              <div class="col-lg-12 pt-30 pb-30">
                <div class="sec-head mb-80 d-flex align-items-center">
                  <div class="w-100">
                    <span class="text-span">Career Opportunities</span>
                    <div class="gradient-line heading-bg-purple"></div>
                    <h2 class="">Find Your Job Here</h2>
                    <div class="our-service">
                      <span class="fs-120">Career Opportunities</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-5 valign mt-50">
                <div class="full-width">
                  <div class="sec-head md-mb80 career-op-content">
                    <h4>Job Description</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                      labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
                      nisi ut aliquip ex ea commodo </p>
                    <h4>Job Brief</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                      labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris
                      nisi ut aliquip ex ea commodo </p>
                    <h4>Responsibilities</h4>
                    <ul>
                      <li>Lorem ipsum dolor sit amet, consectetur</li>
                      <li>Lorem ipsum dolor sit amet, consectetur</li>
                      <li>Lorem ipsum dolor sit amet, consectetur</li>
                    </ul>
                    <h4>Software Skill’s:</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur</p>
                    <h4>Salary:</h4>
                    <p>Lorem ipsum </p>
                    <h4>Job Type:</h4>
                    <p>Lorem ipsum </p>
                    <h4>Location:</h4>
                    <p>Lorem ipsum </p>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 offset-lg-1 valign mt-50">
                <div class="full-width align-self-start">
                  <div class="sec-head mb-50 career-op-content">
                    <h4>Apply for a Position:</h4>
                    <p>Please complete the form below to apply for a position :</p>
                  </div>
                  <form id="contact-form" method="post" action="contact.php" novalidate="true">

                    <div class="messages"></div>

                    <div class="controls row">

                      <div class="col-lg-6">
                        <div class="form-group mb-30 has-error has-danger">
                          <input id="form_name" type="text" name="name" placeholder="Your Name:" required="required">
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group mb-30">
                          <input id="form_email" type="email" name="email" placeholder="Phone Number:"
                            required="required">
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="form-group mb-30">
                          <input id="form_subject" type="text" name="subject" placeholder="Typing for Position:">
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="form-group mb-30">
                          <input id="form_experience" type="text" name="experience" placeholder="Experience:">
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="form-group">
                          <textarea id="form_message" name="message" placeholder="Cover Letter:" rows="4"
                            required="required"></textarea>
                        </div>
                        <div class="col-12">
                          <div class="form-group mb-30">
                            <label for="resume" class="resume1">Upload Your Resume:</label>
                            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                          </div>
                        </div>
                        <div class="mt-70">
                          <button type="submit" class="butn butn-md butn-bord butn-rounded disabled">
                            <div class="d-flex align-items-center">
                              <span>Let's Talking</span>
                              <span class="icon ml-10">
                                <img src="../common/imgs/icons/arrow-top-right.svg" alt="">
                              </span>
                            </div>
                          </button>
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
      </main>

      <!-- ==================== Start Footer ==================== -->

      <?php require("footer.php"); ?>

      <!-- ==================== End Footer ==================== -->
    </div>
  </div>
  </body>

</html>