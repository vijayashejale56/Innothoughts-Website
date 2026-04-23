/* ******************* Verticals js **************** */
/*document.addEventListener("DOMContentLoaded", function () {
  const verticalItems = document.querySelectorAll(".vertical");
  const imageContainer = document.querySelector(".image-container");
  verticalItems.forEach((item) => {
    item.addEventListener("mouseenter", function () {
      const newBg = item.getAttribute("data-bg");
      if (newBg) {
        imageContainer.style.backgroundImage = `url('${newBg}')`;
      }
    });
  });
});
*/

document.addEventListener("DOMContentLoaded", function () {
  const verticalItems = document.querySelectorAll(".vertical");
  const imageContainer = document.querySelector(".image-container");

  // function to set background depending on screen size + item
  function setBackground(item) {
    let newBg;
    if (window.innerWidth >= 768) {
      newBg = item.getAttribute("data-bg-desktop");
    } else {
      newBg = item.getAttribute("data-bg-mobile");
    }
    if (newBg) {
      imageContainer.style.backgroundImage = `url("${newBg}")`;
    }
  }

  // ✅ set initial background from the first item (or whichever you want)
  if (verticalItems.length > 0) {
    setBackground(verticalItems[0]);
  }

  // ✅ change on hover
  verticalItems.forEach((item) => {
    item.addEventListener("mouseenter", function () {
      setBackground(item);
    });
  });

  // ✅ also update when resizing screen
  window.addEventListener("resize", function () {
    if (verticalItems.length > 0) {
      setBackground(verticalItems[0]);
    }
  });
});

/* ******************* Verticals js bg image for partucular vertical on mobile **************** */
document.addEventListener("DOMContentLoaded", function () {
  const verticals = document.querySelectorAll(".vertical");
  function applyMobileBGs() {
    const isMobile = window.innerWidth < 768;
    verticals.forEach((v) => {
      // find or create bg-mobile element
      let bgDiv = v.querySelector(".bg-mobile");

      if (isMobile) {
        if (!bgDiv) {
          bgDiv = document.createElement("div");
          bgDiv.className = "bg-mobile";
          // insert as first child so it's underneath content
          v.insertBefore(bgDiv, v.firstChild);
        }

        const mobileBg = v.getAttribute("data-bg-mobile");
        if (mobileBg) {
          bgDiv.style.backgroundImage = `url('${mobileBg}')`;
          bgDiv.style.display = ""; // show if was hidden
        } else {
          bgDiv.style.display = "none";
        }
      } else {
        // desktop: hide (or remove) the bg-mobile layer so desktop behavior is unchanged
        if (bgDiv) {
          bgDiv.style.display = "none";
          // optional: remove the element instead of hide:
          // bgDiv.parentNode.removeChild(bgDiv);
        }
      }
    });
  }
  // run on load
  applyMobileBGs();
  // debounce resize to avoid thrashing
  let resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(applyMobileBGs, 150);
  });
});

/* ******************* Header js **************** */
document.addEventListener("DOMContentLoaded", function () {
  // Get the current page URL
  const currentPage = window.location.pathname.split("/").pop();

  // Select all navigation links
  const navLinks = document.querySelectorAll(".nav-link");

  // Loop through each link
  navLinks.forEach((link) => {
    // Get the page name from the href attribute
    const linkPage = link.getAttribute("href").split("/").pop();

    // Check if this link's page matches the current page
    if (currentPage === linkPage) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
});

/* ******************* Blogs Hover bg img js **************** */
document.addEventListener("DOMContentLoaded", function () {
  const blogItems = document.querySelectorAll(".blogs[data-bg]");
  blogItems.forEach((item) => {
    const bgUrl = item.getAttribute("data-bg");
    // Preload the image
    const img = new Image();
    img.src = bgUrl;
    // Set up hover effects
    item.addEventListener("mouseenter", function () {
      this.style.backgroundImage = `url('${bgUrl}')`;
      this.classList.add("has-bg-image");
    });
    item.addEventListener("mouseleave", function () {
      this.style.backgroundImage = "none";
      this.classList.remove("has-bg-image");
    });
  });
});

/* ******************* Testimonial Swiper js **************** */
document.addEventListener("DOMContentLoaded", function () {
  const swiper = new Swiper(".testim-swiper", {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 30,
    speed: 1000,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    autoplay: {
      delay: 8000,
      disableOnInteraction: false, // Continue after manual navigation
      pauseOnMouseEnter: false, // Don't pause on hover (optional)
      waitForTransition: true, // Ensures smooth restart
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });

  // Handle tab visibility changes more reliably
  let autoplayWasRunning = false;

  document.addEventListener("visibilitychange", function () {
    if (!document.hidden) {
      setTimeout(() => {
        swiper.autoplay.start();
      }, 300); // Small delay to ensure proper restart
    }
  });
});

/* ******************* Image animation js **************** */
document.addEventListener("DOMContentLoaded", function () {
  var images = document.getElementsByClassName("thumbnail");
  new simpleParallax(images, {
    orientation: "right",
    scale: 1.1, // small zoom to allow movement
    overflow: false, // keeps it inside the box
    delay: 0.2,
    transition: "ease-out",
  });
});

document.addEventListener("DOMContentLoaded", function () {
  var images = document.getElementsByClassName("upThumbnail");
  new simpleParallax(images, {
    orientation: "up", // moves opposite to scroll direction
    scale: 1.5,
    overflow: false,
    delay: 0.2,
    transition: "ease-out",
  });
});

/* ******************* sticky section in scrolling js **************** */
gsap.registerPlugin(ScrollTrigger);
ScrollTrigger.create({
  trigger: ".enhance-search",
  start: "top top+=100", // Adjust based on your header height
  end: "bottom bottom",
  pin: ".sticky-translate",
  pinSpacing: false,
  markers: false, // Set to true to debug
});

/* ******************* Tab changing functionality js **************** */
document.addEventListener("DOMContentLoaded", function () {
  // Initialize - hide all except first tab
  const tabs = document.querySelectorAll('section[id^="tab"]');
  tabs.forEach((tab, index) => {
    if (index !== 0) tab.style.display = "none";
  });

  // Tab switching logic
  const tabButtons = document.querySelectorAll(".tab-btn");
  tabButtons.forEach((button) => {
    button.addEventListener("click", () => {
      // Update buttons
      tabButtons.forEach((btn) => btn.classList.remove("active"));
      button.classList.add("active");

      // Update content
      tabs.forEach((tab) => (tab.style.display = "none"));
      const targetId = button.getAttribute("data-target");
      document.getElementById(targetId).style.display = "block";
    });
  });
});


/* ****************Smooth scroll to anchor links with an offset equal to the navbar height js************* */
document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".navbar"); // adjust if needed
  const headerHeight = header.offsetHeight;

  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      const targetId = this.getAttribute("href");
      if (targetId.length > 1) {
        // ignore plain "#"
        e.preventDefault();
        const target = document.querySelector(targetId);
        const elementPosition =
          target.getBoundingClientRect().top + window.scrollY;
        const offsetPosition = elementPosition - headerHeight;

        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth",
        });
      }
    });
  });
});


document.addEventListener("DOMContentLoaded", function () {
  // Get the current page name
  const currentPage = window.location.pathname.split("/").pop().replace(/\/$/, "");

  // Target only buttons with class "digitalBtn"
  const digitalBtns = document.querySelectorAll(".digitalBtn");

  digitalBtns.forEach((btn) => {
    const parentLink = btn.closest("a"); // find <a> wrapper
    if (parentLink) {
      const linkPage = parentLink.getAttribute("href").split("/").pop();
      if (currentPage === linkPage) {
        btn.classList.add("active");
      } else {
        btn.classList.remove("active");
      }
    }
  });
});
