(function () {
  'use strict';

  // Mobile Menu Drawer
  var menuToggle = document.getElementById('ohMenuToggle');
  var mobileDrawer = document.getElementById('ohMobileDrawer');
  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', function () {
      var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!expanded));
      mobileDrawer.classList.toggle('is-open', !expanded);
    });
    mobileDrawer.querySelectorAll('a, button').forEach(function (el) {
      el.addEventListener('click', function () {
        menuToggle.setAttribute('aria-expanded', 'false');
        mobileDrawer.classList.remove('is-open');
      });
    });
  }

  // Hero Banner Carousel
  var slides = Array.prototype.slice.call(document.querySelectorAll('.oh-hero-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.oh-carousel-dot'));
  var prevBtn = document.getElementById('ohHeroPrev');
  var nextBtn = document.getElementById('ohHeroNext');
  var activeSlide = 0;

  function showSlide(index) {
    if (!slides.length) return;
    activeSlide = (index + slides.length) % slides.length;
    slides.forEach(function (s, i) {
      s.classList.toggle('is-active', i === activeSlide);
    });
    dots.forEach(function (d, i) {
      d.classList.toggle('is-active', i === activeSlide);
      d.setAttribute('aria-current', i === activeSlide ? 'true' : 'false');
    });
  }

  if (prevBtn) prevBtn.addEventListener('click', function () { showSlide(activeSlide - 1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { showSlide(activeSlide + 1); });
  dots.forEach(function (dot, i) {
    dot.addEventListener('click', function () { showSlide(i); });
  });

  // Hero-to-Section Scroll Sliding Parallax (matches main page motion_fx + fixed background)
  var heroSection = document.querySelector('.oh-hero');
  var heroContent = document.querySelector('.oh-hero-content');
  var heroSlides = document.querySelector('.oh-hero-slides');
  var heroArrow = document.querySelector('.oh-hero-scroll-arrow');
  var ticking = false;

  function updateHeroScroll() {
    ticking = false;
    if (!heroSection || !heroContent) return;
    var h = heroSection.offsetHeight || 740;
    var y = Math.max(0, Math.min(window.scrollY || window.pageYOffset || 0, h));
    var progress = y / h;
    heroContent.style.transform = 'translate3d(0, ' + (-y * 0.28).toFixed(1) + 'px, 0)';
    heroContent.style.opacity = String(Math.max(0.15, 1 - progress * 0.85));
    if (heroSlides && window.innerWidth <= 960) {
      heroSlides.style.transform = 'translate3d(0, ' + (y * 0.25).toFixed(1) + 'px, 0)';
    } else if (heroSlides) {
      heroSlides.style.transform = '';
    }
    if (heroArrow) {
      heroArrow.style.opacity = String(Math.max(0, 0.9 - progress * 2.5));
    }
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(updateHeroScroll);
    }
  }, { passive: true });
  updateHeroScroll();

  if (heroArrow) {
    heroArrow.addEventListener('click', function (e) {
      var target = document.getElementById('about');
      if (!target) return;
      e.preventDefault();
      var header = document.querySelector('.oh-header');
      var offset = header ? header.offsetHeight : 75;
      var top = target.getBoundingClientRect().top + (window.scrollY || window.pageYOffset || 0) - offset;
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    });
  }

  // Live EMI Calculator
  var costInput = document.getElementById('ohEmiCost');
  var downInput = document.getElementById('ohEmiDown');
  var rateInput = document.getElementById('ohEmiRate');
  var tenureInput = document.getElementById('ohEmiTenure');

  function formatINR(num) {
    return '\u20B9 ' + Math.round(num).toLocaleString('en-IN');
  }

  function paintRangeFill(input) {
    if (!input) return;
    var min = parseFloat(input.min) || 0;
    var max = parseFloat(input.max) || 100;
    var val = parseFloat(input.value) || 0;
    var pct = ((val - min) / (max - min)) * 100;
    input.style.background = 'linear-gradient(to right, #744322 0%, #744322 ' + pct + '%, #ffffff ' + pct + '%, #ffffff 100%)';
  }

  function updateEmi() {
    if (!costInput || !downInput || !rateInput || !tenureInput) return;

    var cost = parseFloat(costInput.value);
    var downPct = parseFloat(downInput.value);
    var rateAnnual = parseFloat(rateInput.value);
    var years = parseInt(tenureInput.value, 10);

    var downAmount = cost * (downPct / 100);
    var principal = Math.max(0, cost - downAmount);
    var monthlyRate = rateAnnual / 12 / 100;
    var months = years * 12;

    var emi = 0;
    if (monthlyRate > 0 && months > 0) {
      var factor = Math.pow(1 + monthlyRate, months);
      emi = (principal * monthlyRate * factor) / (factor - 1);
    } else if (months > 0) {
      emi = principal / months;
    }

    var totalPayable = emi * months;
    var totalInterest = Math.max(0, totalPayable - principal);

    document.getElementById('ohEmiCostVal').textContent = formatINR(cost);
    document.getElementById('ohEmiDownVal').textContent = downPct + '% (' + formatINR(downAmount) + ')';
    document.getElementById('ohEmiRateVal').textContent = rateAnnual.toFixed(1) + '%';
    document.getElementById('ohEmiTenureVal').textContent = years + (years === 1 ? ' year' : ' years');

    document.getElementById('ohEmiMonthly').textContent = formatINR(emi);
    document.getElementById('ohEmiPrincipal').textContent = formatINR(principal);
    document.getElementById('ohEmiInterest').textContent = formatINR(totalInterest);
    document.getElementById('ohEmiTotal').textContent = formatINR(totalPayable);

    [costInput, downInput, rateInput, tenureInput].forEach(paintRangeFill);
  }

  [costInput, downInput, rateInput, tenureInput].forEach(function (inp) {
    if (inp) inp.addEventListener('input', updateEmi);
  });
  updateEmi();

  // Location Category Tabs
  var locTabs = Array.prototype.slice.call(document.querySelectorAll('.oh-loc-tab'));
  var locPanels = Array.prototype.slice.call(document.querySelectorAll('.oh-loc-panel'));
  locTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-loc-target');
      locTabs.forEach(function (t) {
        t.classList.toggle('is-active', t === tab);
        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
      });
      locPanels.forEach(function (panel) {
        panel.classList.toggle('is-active', panel.getAttribute('data-loc-panel') === target);
      });
    });
  });

  // Amenities Tabs
  var amenityTabs = Array.prototype.slice.call(document.querySelectorAll('.oh-amenity-tab'));
  var amenityTitle = document.getElementById('ohAmenityTitle');
  var amenityDesc = document.getElementById('ohAmenityDesc');
  var amenityImg = document.getElementById('ohAmenityImg');

  amenityTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      amenityTabs.forEach(function (t) {
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', 'false');
        var icon = t.querySelector('.oh-amenity-icon');
        if (icon) icon.classList.remove('is-active-icon');
      });
      tab.classList.add('is-active');
      tab.setAttribute('aria-selected', 'true');
      var activeIcon = tab.querySelector('.oh-amenity-icon');
      if (activeIcon) activeIcon.classList.add('is-active-icon');

      if (amenityTitle) amenityTitle.textContent = tab.getAttribute('data-title') || '';
      if (amenityDesc) amenityDesc.textContent = tab.getAttribute('data-desc') || '';
      if (amenityImg && tab.getAttribute('data-img')) {
        amenityImg.src = tab.getAttribute('data-img');
        amenityImg.alt = tab.getAttribute('data-title') || '';
      }
    });
  });

  // FAQ Accordion
  var faqItems = Array.prototype.slice.call(document.querySelectorAll('.oh-faq-item'));
  faqItems.forEach(function (item) {
    var trigger = item.querySelector('.oh-faq-trigger');
    var sym = item.querySelector('.oh-faq-symbol');
    if (!trigger) return;
    trigger.addEventListener('click', function () {
      var isOpen = item.classList.contains('is-open');
      faqItems.forEach(function (other) {
        other.classList.remove('is-open');
        var oTrig = other.querySelector('.oh-faq-trigger');
        var oSym = other.querySelector('.oh-faq-symbol');
        if (oTrig) oTrig.setAttribute('aria-expanded', 'false');
        if (oSym) oSym.textContent = '+';
      });
      if (!isOpen) {
        item.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        if (sym) sym.textContent = '\u2013';
      }
    });
  });

  // Gallery Lightbox
  var lightbox = document.getElementById('ohLightbox');
  var lightboxImg = document.getElementById('ohLightboxImg');
  var lightboxClose = document.getElementById('ohLightboxClose');
  document.querySelectorAll('.oh-gallery-item img').forEach(function (img) {
    img.addEventListener('click', function () {
      if (!lightbox || !lightboxImg) return;
      lightboxImg.src = img.src;
      lightboxImg.alt = img.alt;
      lightbox.classList.add('is-open');
    });
  });
  if (lightboxClose && lightbox) {
    lightboxClose.addEventListener('click', function () {
      lightbox.classList.remove('is-open');
    });
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) lightbox.classList.remove('is-open');
    });
  }

  // Brochure Modal
  var brochureModal = document.getElementById('ohBrochureModal');
  var brochureClose = document.getElementById('ohBrochureClose');
  var brochureForm = document.getElementById('ohBrochureForm');
  var brochureMsg = document.getElementById('ohBrochureMsg');

  document.querySelectorAll('[data-open-brochure]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (brochureModal) brochureModal.classList.add('is-open');
    });
  });
  if (brochureClose && brochureModal) {
    brochureClose.addEventListener('click', function () {
      brochureModal.classList.remove('is-open');
    });
    brochureModal.addEventListener('click', function (e) {
      if (e.target === brochureModal) brochureModal.classList.remove('is-open');
    });
  }
  if (brochureForm) {
    brochureForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var pdfUrl = brochureForm.getAttribute('data-pdf-url');
      if (brochureMsg) {
        brochureMsg.className = 'oh-form-msg is-success';
        brochureMsg.textContent = 'Thank you! Opening the Oakwood Homes brochure...';
      }
      if (pdfUrl) {
        window.open(pdfUrl, '_blank', 'noopener');
      }
    });
  }

  // Contact Form
  var contactForm = document.getElementById('ohContactForm');
  var contactMsg = document.getElementById('ohContactMsg');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = document.getElementById('ohFullName').value.trim();
      var phone = document.getElementById('ohMobile').value.trim();
      var email = document.getElementById('ohEmail').value.trim();
      var consent = document.getElementById('ohConsent').checked;

      if (!name || !phone || !email || !consent) {
        if (contactMsg) {
          contactMsg.className = 'oh-form-msg is-error';
          contactMsg.textContent = 'Please complete all required fields and authorise contact.';
        }
        return;
      }

      if (contactMsg) {
        contactMsg.className = 'oh-form-msg is-success';
        contactMsg.textContent = 'Thank you, ' + name + '. Our Trichy project team will call you back within 24 hours.';
      }
      contactForm.reset();
    });
  }
})();
