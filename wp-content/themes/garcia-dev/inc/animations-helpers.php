<?php

/**
 * Injects Critical LCP CSS into the head to hide hero elements 
 */
function garcia_dev__lcp_critical_init() {
    ?>
    <script id="gd-js-detection">
        (function() {
            var doc = document.documentElement;
            doc.classList.remove('no-js');
            doc.classList.add('js-enabled');
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                doc.classList.remove('js-enabled');
            }
        })();
    </script>
    <style id="lcp-critical-css">
        #about-container .gd-anim:not(.is-in),
        #about-container .gd-anim:not(.is-in) strong {
            opacity: 1 !important;
            color: rgba(0,0,0,0.01) !important;
            filter: opacity(0) !important;
            -webkit-filter: opacity(0) !important;
            pointer-events: none;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'garcia_dev__lcp_critical_init', 1 );
