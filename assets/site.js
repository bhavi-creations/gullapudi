document.addEventListener('DOMContentLoaded', () => {
  const setActiveButton = (buttons, activeButton) => {
    buttons.forEach((button) => button.classList.toggle('active', button === activeButton));
  };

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
  const heroPrimaryBtn = document.querySelector('.index_section_primary_btn');

  if (hero && heroTitle && heroDesc && heroTag && heroImage && counterButtons.length) {
    const slides = [
      {
        tag: 'PREMIUM MATERIALS. BEAUTIFUL SPACES.',
        title: 'Premium Glass,<br>Plywood &amp;<br>Interior Solutions',
        desc: "Explore a wide range of premium plywood, laminates, designer glass, hardware, doors and modular solutions from India's most trusted brands.",
        image: './assets/img/3.png',
        primary: 'Explore Products',
      },
      {
        tag: 'DESIGN THAT LASTS. QUALITY THAT SHOWS.',
        title: 'Elegant Surfaces,<br>Trusted Brands &amp;<br>Modern Finishes',
        desc: 'From statement-making laminates to dependable hardware, we help you build spaces that feel refined, durable and complete.',
        image: './assets/img/4.png',
        primary: 'View Collections',
      },
      {
        tag: 'CRAFTED FOR EVERY CORNER.',
        title: 'Interior Materials<br>Chosen For<br>Beautiful Living',
        desc: 'Discover the right materials for kitchens, wardrobes, offices and living spaces with guidance that keeps the process simple.',
        image: './assets/img/2.png',
        primary: 'Get Quote',
      },
    ];

    let heroTimer = null;

    const setActiveHeroControl = (index) => {
      counterButtons.forEach((button) => button.classList.toggle('active', Number(button.dataset.slide) === index));
      document.querySelectorAll('.index_section_mobile_dot').forEach((button) => {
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
      if (heroPrimaryBtn) {
        heroPrimaryBtn.firstChild.nodeValue = `${slide.primary} `;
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
        const current = slides.findIndex((_, slideIndex) =>
          counterButtons[slideIndex] && counterButtons[slideIndex].classList.contains('active')
        );
        renderSlide((current + 1) % slides.length);
      }, 4500);
    };

    counterButtons.forEach((button) => {
      button.addEventListener('click', () => goToSlide(Number(button.dataset.slide) || 0));
    });

    document.querySelectorAll('.index_section_mobile_dot').forEach((button) => {
      button.addEventListener('click', () => goToSlide(Number(button.dataset.slide) || 0));
    });

    const prevButton = document.querySelector('[data-hero-prev]');
    const nextButton = document.querySelector('[data-hero-next]');

    if (prevButton) {
      prevButton.addEventListener('click', () => {
        const current = slides.findIndex((_, slideIndex) =>
          counterButtons[slideIndex] && counterButtons[slideIndex].classList.contains('active')
        );
        goToSlide(current - 1);
      });
    }

    if (nextButton) {
      nextButton.addEventListener('click', () => {
        const current = slides.findIndex((_, slideIndex) =>
          counterButtons[slideIndex] && counterButtons[slideIndex].classList.contains('active')
        );
        goToSlide(current + 1);
      });
    }

    goToSlide(0);
  }
});
