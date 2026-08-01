document.addEventListener('DOMContentLoaded', () => {
  const setActiveButton = (buttons, activeButton) => {
    buttons.forEach((button) => button.classList.toggle('active', button === activeButton));
  };

  const indexNavbar = document.getElementById('indexNavbar');
  const indexNavbarToggler = document.querySelector('.index_section_navbar .navbar-toggler');

  if (indexNavbar && indexNavbarToggler) {
    const setNavbarExpanded = (expanded) => {
      indexNavbarToggler.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    };

    const showNavbar = () => {
      if (window.bootstrap && window.bootstrap.Collapse) {
        window.bootstrap.Collapse.getOrCreateInstance(indexNavbar, { toggle: false }).show();
      } else {
        indexNavbar.classList.add('show');
      }
      setNavbarExpanded(true);
    };

    const hideNavbar = () => {
      if (window.bootstrap && window.bootstrap.Collapse) {
        window.bootstrap.Collapse.getOrCreateInstance(indexNavbar, { toggle: false }).hide();
      } else {
        indexNavbar.classList.remove('show');
      }
      setNavbarExpanded(false);
    };

    indexNavbarToggler.addEventListener('click', (event) => {
      event.preventDefault();
      if (indexNavbar.classList.contains('show')) {
        hideNavbar();
      } else {
        showNavbar();
      }
    });

    indexNavbar.querySelectorAll('.nav-link').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.matchMedia('(max-width: 991px)').matches) {
          hideNavbar();
        }
      });
    });

    indexNavbar.addEventListener('shown.bs.collapse', () => setNavbarExpanded(true));
    indexNavbar.addEventListener('hidden.bs.collapse', () => setNavbarExpanded(false));
  }

  const filterGrid = ({ buttonsSelector, itemSelector, categoryAttr, hideClass, animateClass, extraShow }) => {
    const buttons = Array.from(document.querySelectorAll(buttonsSelector));
    const items = Array.from(document.querySelectorAll(itemSelector));

    if (!buttons.length || !items.length) {
      return;
    }

    const applyFilter = (filter) => {
      items.forEach((item) => {
        const categories = (item.getAttribute(categoryAttr) || '').split(/\s+/).filter(Boolean);
        const shouldShow = filter === 'all' || categories.includes(filter);

        item.classList.toggle(hideClass, !shouldShow);
        item.classList.remove(animateClass);

        if (shouldShow) {
          requestAnimationFrame(() => item.classList.add(animateClass));
        }
      });

      if (typeof extraShow === 'function') {
        extraShow(filter);
      }
    };

    buttons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter || 'all';
        setActiveButton(buttons, button);
        applyFilter(filter);
      });
    });

    applyFilter(buttons[0].dataset.filter || 'all');
  };

  const brandFilterButtons = Array.from(document.querySelectorAll('.brands_second_section_filter_btn'));
  const brandItems = Array.from(document.querySelectorAll('.brand_item'));

  const applyBrandFilter = (filter) => {
    if (!brandItems.length) {
      return;
    }

    brandItems.forEach((item) => {
      const categories = (item.getAttribute('data-category') || '').split(/\s+/).filter(Boolean);
      const shouldShow = filter === 'all' || categories.includes(filter);
      item.classList.toggle('hide', !shouldShow);
      item.classList.remove('fade-in');
      if (shouldShow) {
        requestAnimationFrame(() => item.classList.add('fade-in'));
      }
    });
  };

  if (brandFilterButtons.length && brandItems.length) {
    brandFilterButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter || 'all';
        setActiveButton(brandFilterButtons, button);
        applyBrandFilter(filter);
      });
    });
    applyBrandFilter('all');
  }

  const projectButtons = Array.from(document.querySelectorAll('.project_second_section_filter_btn'));
  const projectItems = Array.from(document.querySelectorAll('.project_second_section_item'));
  const mobileFilterSelect = document.getElementById('mobileFilterSelect');

  const applyProjectFilter = (filter) => {
    projectItems.forEach((item) => {
      const categories = (item.getAttribute('data-category') || '').split(/\s+/).filter(Boolean);
      const shouldShow = filter === 'all' || categories.includes(filter);
      item.classList.toggle('hide_item', !shouldShow);
      item.classList.remove('fade-in_item');
      if (shouldShow) {
        requestAnimationFrame(() => item.classList.add('fade-in_item'));
      }
    });
  };

  if (projectButtons.length && projectItems.length) {
    projectButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter || 'all';
        setActiveButton(projectButtons, button);
        if (mobileFilterSelect) {
          mobileFilterSelect.value = filter;
        }
        applyProjectFilter(filter);
      });
    });

    if (mobileFilterSelect) {
      mobileFilterSelect.addEventListener('change', () => {
        const filter = mobileFilterSelect.value || 'all';
        const matchingButton = projectButtons.find((button) => button.dataset.filter === filter);
        if (matchingButton) {
          setActiveButton(projectButtons, matchingButton);
        }
        applyProjectFilter(filter);
      });
    }

    applyProjectFilter('all');
  }

  const productCategoryButtons = Array.from(document.querySelectorAll('.project_filter_section_cat_item[data-filter]'));
  const productItems = Array.from(document.querySelectorAll('.project_filter_section_product_item'));
  const resetFilterButton = document.querySelector('.project_filter_section_card .btn-outline-secondary');

  const applyProductFilter = (filter) => {
    productItems.forEach((item) => {
      const categories = (item.getAttribute('data-category') || '').split(/\s+/).filter(Boolean);
      const shouldShow = filter === 'all' || categories.includes(filter);
      item.classList.toggle('hide_product_item', !shouldShow);
      item.classList.remove('fade-in_product_item');
      if (shouldShow) {
        requestAnimationFrame(() => item.classList.add('fade-in_product_item'));
      }
    });
  };

  if (productCategoryButtons.length && productItems.length) {
    productCategoryButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter || 'all';
        setActiveButton(productCategoryButtons, button);
        applyProductFilter(filter);
      });
    });

    if (resetFilterButton) {
      resetFilterButton.addEventListener('click', () => {
        const firstButton = productCategoryButtons[0];
        if (firstButton) {
          setActiveButton(productCategoryButtons, firstButton);
        }
        applyProductFilter('all');
      });
    }

    applyProductFilter('all');
  }

  const hero = document.querySelector('.index_section_hero_wrapper');
  const heroTitle = document.querySelector('.index_section_main_heading');
  const heroDesc = document.querySelector('.index_section_description');
  const heroTag = document.querySelector('.index_section_sub_tag');
  const heroImage = document.querySelector('.index_section_image_wrapper img');
  const counterButtons = Array.from(document.querySelectorAll('.index_section_slider_counter [data-slide]'));
  const heroPreviewButtons = Array.from(document.querySelectorAll('.index_section_hero_preview [data-slide]'));
  const heroPrimaryBtn = document.querySelector('.index_section_primary_btn');
  const heroSecondaryBtn = document.querySelector('.index_section_secondary_btn');

  if (hero && heroTitle && heroDesc && heroTag && heroImage && counterButtons.length) {
    const slides = [
      {
        tag: 'PREMIUM MATERIALS. BEAUTIFUL SPACES.',
        title: 'Premium Glass,<br>Plywood &amp;<br>Interior Solutions',
        desc: "Explore a wide range of premium plywood, laminates, designer glass, hardware, doors and modular solutions from India's most trusted brands.",
        image: './assets/img/3.png',
        alt: 'Gullapudi showroom exterior',
        primary: 'Explore Products',
        secondary: 'Get Quote',
      },
      {
        tag: 'KITCHEN DESIGNS. SMART STORAGE.',
        title: 'Modular Kitchens<br>Built For<br>Everyday Living',
        desc: 'Stylish modular kitchen ideas with durable finishes, smart storage and layouts that keep daily life simple.',
        image: './assets/img/kitchen.png',
        alt: 'Modular kitchen interior',
        primary: 'View Kitchen',
        secondary: 'See Details',
      },
      {
        tag: 'GLASS & HARDWARE. CLEAN FINISHES.',
        title: 'Glass, Hardware<br>&amp;<br>Finishing Touches',
        desc: 'From toughened glass to reliable hardware, add the small details that make a space feel complete.',
        image: './assets/img/7.png',
        alt: 'Glass and hardware display',
        primary: 'View Range',
        secondary: 'Learn More',
      },
    ];

    let heroTimer = null;
    let currentSlide = 0;

    const setActiveHeroControl = (index) => {
      currentSlide = index;
      counterButtons.forEach((button) => button.classList.toggle('active', Number(button.dataset.slide) === index));
      document.querySelectorAll('.index_section_mobile_dot').forEach((button) => {
        button.classList.toggle('active', Number(button.dataset.slide) === index);
      });
      heroPreviewButtons.forEach((button) => {
        button.classList.toggle('active', Number(button.dataset.slide) === index);
      });
    };

    const renderSlide = (index) => {
      const slide = slides[index];
      if (!slide) {
        return;
      }

      hero.classList.remove('hero-slide-active');
      hero.offsetHeight;
      heroTag.textContent = slide.tag;
      heroTitle.innerHTML = slide.title;
      heroDesc.textContent = slide.desc;
      heroImage.src = slide.image;
      heroImage.alt = slide.alt || slide.tag;
      if (heroPrimaryBtn) {
        heroPrimaryBtn.innerHTML = `${slide.primary} <i class="fa-solid fa-arrow-right ms-2"></i>`;
      }
      if (heroSecondaryBtn) {
        heroSecondaryBtn.textContent = slide.secondary || 'Get Quote';
      }
      setActiveHeroControl(index);
      hero.classList.add('hero-slide-active');
    };

    const goToSlide = (index) => {
      const normalized = (index + slides.length) % slides.length;
      renderSlide(normalized);
      if (heroTimer) {
        window.clearInterval(heroTimer);
      }
      heroTimer = window.setInterval(() => {
        renderSlide((currentSlide + 1) % slides.length);
      }, 4500);
    };

    counterButtons.forEach((button) => {
      button.addEventListener('click', () => goToSlide(Number(button.dataset.slide) || 0));
    });

    heroPreviewButtons.forEach((button) => {
      button.addEventListener('click', () => goToSlide(Number(button.dataset.slide) || 0));
    });

    document.querySelectorAll('.index_section_mobile_dot').forEach((button) => {
      button.addEventListener('click', () => goToSlide(Number(button.dataset.slide) || 0));
    });

    const prevButton = document.querySelector('[data-hero-prev]');
    const nextButton = document.querySelector('[data-hero-next]');

    if (prevButton) {
      prevButton.addEventListener('click', () => {
        goToSlide(currentSlide - 1);
      });
    }

    if (nextButton) {
      nextButton.addEventListener('click', () => {
        goToSlide(currentSlide + 1);
      });
    }

    goToSlide(0);
  }
});
