/**
 * HostBill Pricing Tables - Frontend JavaScript
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        initPricingTables();
        initBillingCycleToggle();
        initSmoothScroll();
    });
    
    /**
     * Initialiseer pricing tables
     */
    function initPricingTables() {
        $('.hbpt-pricing-table').each(function() {
            const $table = $(this);
            
            // Animate cards in viewport
            observeCards($table);
            
            // Track button clicks
            $table.find('.hbpt-button').on('click', function(e) {
                trackConversion($(this));
            });
            
            // Equalize card section heights
            equalizeCardHeights($table);
        });
        
        // Re-equalize on window resize
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                $('.hbpt-pricing-table').each(function() {
                    equalizeCardHeights($(this));
                });
            }, 250);
        });
    }
    
    /**
     * Equalize heights van card sections
     */
    function equalizeCardHeights($table) {
        const $cards = $table.find('.hbpt-pricing-card');
        
        // Reset heights
        $cards.find('.hbpt-card-header, .hbpt-card-pricing, .hbpt-card-features').css('height', 'auto');
        
        // Get max heights
        let maxHeaderHeight = 0;
        let maxPricingHeight = 0;
        let maxFeaturesHeight = 0;
        
        $cards.each(function() {
            const $card = $(this);
            maxHeaderHeight = Math.max(maxHeaderHeight, $card.find('.hbpt-card-header').outerHeight());
            maxPricingHeight = Math.max(maxPricingHeight, $card.find('.hbpt-card-pricing').outerHeight());
            maxFeaturesHeight = Math.max(maxFeaturesHeight, $card.find('.hbpt-card-features').outerHeight());
        });
        
        // Apply heights
        $cards.find('.hbpt-card-header').css('height', maxHeaderHeight + 'px');
        $cards.find('.hbpt-card-pricing').css('height', maxPricingHeight + 'px');
        $cards.find('.hbpt-card-features').css('height', maxFeaturesHeight + 'px');
    }
    
    /**
     * Observe cards voor animaties
     */
    function observeCards($table) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        $(entry.target).addClass('hbpt-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            $table.find('.hbpt-pricing-card').each(function() {
                observer.observe(this);
            });
        }
    }
    
    /**
     * Billing cycle toggle (voor toekomstige uitbreiding)
     */
    function initBillingCycleToggle() {
        $('.hbpt-cycle-toggle').on('click', '.hbpt-cycle-option', function(e) {
            e.preventDefault();
            
            const $option = $(this);
            const $toggle = $option.closest('.hbpt-cycle-toggle');
            const cycle = $option.data('cycle');
            
            // Update active state
            $toggle.find('.hbpt-cycle-option').removeClass('active');
            $option.addClass('active');
            
            // Update pricing display
            updatePricing(cycle);
        });
    }
    
    /**
     * Update pricing display
     */
    function updatePricing(cycle) {
        $('.hbpt-pricing-card').each(function() {
            const $card = $(this);
            const pricing = $card.data('pricing');
            
            if (pricing && pricing[cycle]) {
                const price = pricing[cycle];
                const parts = price.split('.');
                
                $card.find('.hbpt-price').text(parts[0]);
                $card.find('.hbpt-price-decimal').text(parts[1] || '00');
                
                // Update cycle text
                const cycleText = getCycleText(cycle);
                $card.find('.hbpt-billing-cycle').text(cycleText);
            }
        });
    }
    
    /**
     * Get cycle text
     */
    function getCycleText(cycle) {
        const cycles = {
            'monthly': 'per maand',
            'quarterly': 'per kwartaal',
            'semiannually': 'per half jaar',
            'annually': 'per jaar',
            'biennially': 'per 2 jaar',
            'triennially': 'per 3 jaar'
        };
        
        return cycles[cycle] || 'per maand';
    }
    
    /**
     * Smooth scroll naar anchor links
     */
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this).attr('href');
            
            if (target !== '#' && $(target).length) {
                e.preventDefault();
                
                $('html, body').animate({
                    scrollTop: $(target).offset().top - 100
                }, 600);
            }
        });
    }
    
    /**
     * Track conversion (voor analytics)
     */
    function trackConversion($button) {
        const productName = $button.closest('.hbpt-pricing-card').find('.hbpt-product-name').text();
        const isPopular = $button.hasClass('hbpt-button-popular');
        
        // Google Analytics tracking
        if (typeof gtag !== 'undefined') {
            gtag('event', 'click', {
                'event_category': 'Pricing Table',
                'event_label': productName,
                'value': isPopular ? 1 : 0
            });
        }
        
        // Google Tag Manager tracking
        if (typeof dataLayer !== 'undefined') {
            dataLayer.push({
                'event': 'pricing_table_click',
                'product_name': productName,
                'is_popular': isPopular
            });
        }
        
        // Console log voor debugging
        if (window.location.hostname === 'localhost' || window.location.hostname.includes('dev')) {
            console.log('Pricing table click:', {
                product: productName,
                popular: isPopular
            });
        }
    }
    
    /**
     * Add hover effect voor cards
     */
    $(document).on('mouseenter', '.hbpt-pricing-card', function() {
        $(this).addClass('hbpt-hover');
    }).on('mouseleave', '.hbpt-pricing-card', function() {
        $(this).removeClass('hbpt-hover');
    });
    
    /**
     * Tooltip functionality (voor toekomstige uitbreiding)
     */
    function initTooltips() {
        $('.hbpt-tooltip').each(function() {
            const $tooltip = $(this);
            const content = $tooltip.data('tooltip');
            
            $tooltip.on('mouseenter', function() {
                showTooltip($tooltip, content);
            }).on('mouseleave', function() {
                hideTooltip();
            });
        });
    }
    
    /**
     * Show tooltip
     */
    function showTooltip($element, content) {
        const $tooltip = $('<div class="hbpt-tooltip-popup">' + content + '</div>');
        $('body').append($tooltip);
        
        const offset = $element.offset();
        const width = $tooltip.outerWidth();
        
        $tooltip.css({
            top: offset.top - $tooltip.outerHeight() - 10,
            left: offset.left + ($element.outerWidth() / 2) - (width / 2)
        }).fadeIn(200);
    }
    
    /**
     * Hide tooltip
     */
    function hideTooltip() {
        $('.hbpt-tooltip-popup').fadeOut(200, function() {
            $(this).remove();
        });
    }
    
    /**
     * Mobile menu toggle (voor toekomstige uitbreiding)
     */
    $('.hbpt-mobile-toggle').on('click', function() {
        $(this).toggleClass('active');
        $('.hbpt-mobile-menu').slideToggle(300);
    });
    
    /**
     * Lazy load images (voor toekomstige uitbreiding)
     */
    function lazyLoadImages() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img.lazy').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
    }
    
})(jQuery);
