/**
 * Thumbnail Gallery Elementor - Frontend JavaScript
 * Version: 1.0.0
 */

(function() {
    'use strict';

    // Initialize galleries when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeGalleries);
    } else {
        initializeGalleries();
    }

    function initializeGalleries() {
        const galleries = document.querySelectorAll('.tge-gallery');
        
        galleries.forEach(gallery => {
            try {
                initializeGallery(gallery);
            } catch (error) {
                console.warn('TGE: Error initializing gallery:', error);
            }
        });
    }

    function initializeGallery(gallery) {
        // Prevent re-initialization
        if (gallery.hasAttribute('data-tge-initialized')) {
            return;
        }
        gallery.setAttribute('data-tge-initialized', 'true');

        // Get settings from data attributes
        const settings = {
            loop: gallery.getAttribute('data-loop') === 'true',
            autoplay: gallery.getAttribute('data-autoplay') === 'true',
            autoplayDelay: parseInt(gallery.getAttribute('data-autoplay-delay')) || 4000,
            thumbsPerView: parseInt(gallery.getAttribute('data-thumbs-per-view')) || 4,
            lightbox: gallery.getAttribute('data-lightbox') === 'true',
            prevIcon: gallery.getAttribute('data-prev-icon'),
            nextIcon: gallery.getAttribute('data-next-icon')
        };

        // Initialize Swiper instances
        const mainSwiper = initializeMainSwiper(gallery, settings);
        const thumbsSwiper = initializeThumbsSwiper(gallery, settings);

        // Link swipers using both click events and Swiper controller for better sync
        if (mainSwiper && thumbsSwiper) {
            // Small delay to ensure both swipers are fully initialized
            setTimeout(() => {
                linkSwipers(mainSwiper, thumbsSwiper);
            }, 50);
        }

        // Initialize navigation
        initializeNavigation(gallery, mainSwiper, settings);

        // Initialize lightbox if enabled
        if (settings.lightbox) {
            initializeLightbox(gallery);
        }

        // Initialize keyboard navigation
        initializeKeyboardNavigation(gallery, mainSwiper);

        // Initialize dynamic thumbnail sizing
        initializeDynamicSizing(gallery, settings);

        // Handle responsive behavior
        initializeResponsiveBehavior(gallery, thumbsSwiper, settings);
    }

    function linkSwipers(mainSwiper, thumbsSwiper) {
        // Use Swiper's built-in thumbs functionality for perfect sync
        if (mainSwiper && thumbsSwiper && mainSwiper.thumbs) {
            mainSwiper.thumbs.swiper = thumbsSwiper;
            
            // Initialize the connection
            mainSwiper.thumbs.init();
            mainSwiper.thumbs.update();
        }

        // Fallback click handlers for additional reliability
        if (thumbsSwiper && thumbsSwiper.slides) {
            thumbsSwiper.slides.forEach((slide, index) => {
                slide.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (mainSwiper && mainSwiper.slideTo) {
                        mainSwiper.slideTo(index);
                    }
                });
            });
        }
    }

    function initializeMainSwiper(gallery, settings) {
        const swiperContainer = gallery.querySelector('.tge-main-swiper');
        if (!swiperContainer) return null;

        const config = {
            loop: settings.loop,
            spaceBetween: 0,
            effect: 'slide',
            speed: 600,
            preloadImages: false,
            lazy: {
                loadPrevNext: true,
                loadPrevNextAmount: 2
            },
            // Better slide initialization
            initialSlide: 0,
            // Ensure smooth transitions
            touchRatio: 1,
            touchAngle: 45,
            grabCursor: true,
            // Enable thumbs module for proper synchronization
            modules: []
        };

        // Add autoplay if enabled
        if (settings.autoplay) {
            config.autoplay = {
                delay: settings.autoplayDelay,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            };
        }

        return new Swiper(swiperContainer, config);
    }

    function initializeThumbsSwiper(gallery, settings) {
        const swiperContainer = gallery.querySelector('.tge-thumbs-swiper');
        if (!swiperContainer) return null;

        // Different configuration based on screen size
        const isMobile = window.innerWidth < 768;
        
        const config = {
            spaceBetween: isMobile ? 8 : 12,
            slidesPerView: isMobile ? 3 : settings.thumbsPerView,
            freeMode: true,
            watchSlidesProgress: true,
            direction: getThumbsDirection(),
            speed: 300,
            centeredSlides: false,
            touchRatio: 1,
            allowTouchMove: true,
            breakpoints: {
                768: {
                    direction: 'vertical',
                    slidesPerView: settings.thumbsPerView,
                    spaceBetween: 12,
                    freeMode: true
                }
            }
        };

        const swiper = new Swiper(swiperContainer, config);
        
        // Force mobile settings if needed
        if (isMobile) {
            setTimeout(() => {
                swiper.params.slidesPerView = 3;
                swiper.params.spaceBetween = 8;
                swiper.update();
            }, 100);
        }
        
        return swiper;
    }

    function initializeNavigation(gallery, mainSwiper, settings) {
        const prevBtn = gallery.querySelector('.tge-nav-prev');
        const nextBtn = gallery.querySelector('.tge-nav-next');

        if (!prevBtn || !nextBtn || !mainSwiper) return;

        // Set custom icons if provided
        if (settings.prevIcon) {
            setCustomIcon(prevBtn, settings.prevIcon);
        }
        if (settings.nextIcon) {
            setCustomIcon(nextBtn, settings.nextIcon);
        }

        // Add click handlers
        prevBtn.addEventListener('click', () => {
            mainSwiper.slidePrev();
        });

        nextBtn.addEventListener('click', () => {
            mainSwiper.slideNext();
        });

        // Add keyboard support for buttons
        [prevBtn, nextBtn].forEach(btn => {
            btn.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    btn.click();
                }
            });
        });
    }

    function setCustomIcon(button, iconUrl) {
        const iconElement = button.querySelector('.tge-nav-icon');
        if (iconElement && iconUrl) {
            // Set multiple style properties to ensure the custom icon displays properly
            iconElement.style.setProperty('background-image', `url(${iconUrl})`, 'important');
            iconElement.style.setProperty('background-size', 'contain', 'important');
            iconElement.style.setProperty('background-repeat', 'no-repeat', 'important');
            iconElement.style.setProperty('background-position', 'center', 'important');
            iconElement.style.setProperty('width', '24px', 'important');
            iconElement.style.setProperty('height', '24px', 'important');
            
            // Add the class to hide default chevron
            button.classList.add('has-custom-icon');
            
            // Also set the CSS custom property for additional fallback
            iconElement.style.setProperty('--custom-bg-image', `url(${iconUrl})`);
        }
    }

    function initializeLightbox(gallery) {
        // Check if GLightbox is available
        if (typeof GLightbox === 'undefined') {
            console.warn('GLightbox is not loaded. Lightbox functionality disabled.');
            return;
        }

        const lightboxLinks = gallery.querySelectorAll('.tge-lightbox-link');
        if (lightboxLinks.length === 0) return;

        // Prepare lightbox data
        const lightboxData = Array.from(lightboxLinks).map(link => ({
            href: link.href,
            type: 'image'
        }));

        // Initialize GLightbox
        const lightbox = GLightbox({
            elements: lightboxData,
            touchNavigation: true,
            loop: true,
            autoplayVideos: false,
            plyr: {
                config: {
                    ratio: '16:9'
                }
            }
        });

        // Add click handlers to links
        lightboxLinks.forEach((link, index) => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                lightbox.openAt(index);
            });
        });
    }

    function initializeKeyboardNavigation(gallery, mainSwiper) {
        if (!mainSwiper) return;

        gallery.addEventListener('keydown', (e) => {
            // Only handle keyboard events when gallery is focused
            if (!gallery.contains(document.activeElement)) return;

            switch (e.key) {
                case 'ArrowLeft':
                    e.preventDefault();
                    mainSwiper.slidePrev();
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    mainSwiper.slideNext();
                    break;
                case 'Home':
                    e.preventDefault();
                    mainSwiper.slideTo(0);
                    break;
                case 'End':
                    e.preventDefault();
                    mainSwiper.slideTo(mainSwiper.slides.length - 1);
                    break;
            }
        });

        // Make gallery focusable for keyboard navigation
        if (!gallery.hasAttribute('tabindex')) {
            gallery.setAttribute('tabindex', '0');
        }
    }

    function initializeResponsiveBehavior(gallery, thumbsSwiper, settings) {
        if (!thumbsSwiper) return;

        let currentDirection = getThumbsDirection();

        function handleResize() {
            try {
                const newDirection = getThumbsDirection();
                
                if (newDirection !== currentDirection) {
                    currentDirection = newDirection;
                    
                    // Reset calculated height on mobile
                    if (newDirection === 'horizontal') {
                        gallery.style.removeProperty('--tge-calculated-thumb-height');
                    } else {
                        // Re-initialize dynamic sizing for desktop
                        initializeDynamicSizing(gallery, settings);
                    }
                    
                    // Update thumbs swiper direction
                    if (thumbsSwiper.changeDirection) {
                        thumbsSwiper.changeDirection(newDirection);
                    }
                    
                    // Update slides per view based on direction
                    if (newDirection === 'vertical') {
                        thumbsSwiper.params.slidesPerView = settings.thumbsPerView;
                        thumbsSwiper.params.spaceBetween = 12;
                    } else {
                        thumbsSwiper.params.slidesPerView = 3; // Always 3 for mobile
                        thumbsSwiper.params.spaceBetween = 8;
                    }
                    
                    thumbsSwiper.update();
                }
            } catch (error) {
                console.warn('TGE: Error handling resize:', error);
            }
        }

        // Debounced resize handler
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(handleResize, 150);
        });
    }

    function getThumbsDirection() {
        return window.innerWidth >= 768 ? 'vertical' : 'horizontal';
    }

    function initializeDynamicSizing(gallery, settings) {
        // Only apply dynamic sizing on desktop (vertical layout)
        if (window.innerWidth < 768) return;

        function updateThumbnailSizing() {
            const mainSlider = gallery.querySelector('.tge-main-slider');
            const sidebar = gallery.querySelector('.tge-sidebar');
            
            if (!mainSlider || !sidebar) return;

            // Get the actual height of the main slider
            const mainHeight = mainSlider.offsetHeight;
            
            if (mainHeight > 0) {
                // Calculate optimal thumbnail height
                const featuresSection = gallery.querySelector('.tge-features');
                const featuresHeight = featuresSection ? featuresSection.offsetHeight + 16 : 0; // +16 for gap
                
                const availableHeight = mainHeight - featuresHeight;
                const thumbsPerView = settings.thumbsPerView;
                const gapBetweenThumbs = 12 * (thumbsPerView - 1); // 12px gap between thumbnails
                
                const optimalThumbHeight = Math.max(
                    60, // minimum height
                    Math.min(
                        150, // maximum height
                        (availableHeight - gapBetweenThumbs) / thumbsPerView
                    )
                );
                
                // Update CSS custom property for this specific gallery
                gallery.style.setProperty('--tge-calculated-thumb-height', `${optimalThumbHeight}px`);
            }
        }

        // Initial sizing
        setTimeout(updateThumbnailSizing, 100);

        // Update on window resize
        let resizeTimeout;
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(updateThumbnailSizing, 150);
            }
        });

        // Update when images load
        const images = gallery.querySelectorAll('.tge-main-image');
        images.forEach(img => {
            if (img.complete) {
                updateThumbnailSizing();
            } else {
                img.addEventListener('load', updateThumbnailSizing, { once: true });
            }
        });
    }

    // Handle Elementor preview/editor
    function handleElementorReady() {
        if (typeof elementorFrontend !== 'undefined' && elementorFrontend.hooks) {
            elementorFrontend.hooks.addAction('frontend/element_ready/rge_room_gallery.default', function($scope) {
                const gallery = $scope[0].querySelector('.tge-gallery');
                if (gallery) {
                    // Add small delay to ensure Elementor has finished rendering
                    setTimeout(() => {
                        initializeGallery(gallery);
                    }, 100);
                }
            });
        }
    }

    // Initialize Elementor hooks when available
    if (typeof elementorFrontend !== 'undefined') {
        handleElementorReady();
    } else {
        // Wait for Elementor to load
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof elementorFrontend !== 'undefined') {
                handleElementorReady();
            }
        });
    }

    // Re-initialize on AJAX content loads (for themes with infinite scroll, etc.)
    document.addEventListener('TGE:reinit', () => {
        initializeGalleries();
    });

    // Expose reinit function globally for manual triggering
    window.RGE = window.RGE || {};
    window.RGE.reinit = initializeGalleries;

})();
