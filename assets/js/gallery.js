(function ($) {
    'use strict';

    function initGallery($scope) {
        var $gallery = $scope.hasClass('ebgp-gallery') ? $scope : $scope.find('.ebgp-gallery');

        $gallery.each(function () {
            var $root = $(this);
            var $grid = $root.find('.ebgp-gallery__grid');
            var isLoading = false;

            $root.off('click.ebgp').on('click.ebgp', '.ebgp-gallery__page', function () {
                var $button = $(this);
                var page = parseInt($button.data('page'), 10);

                if (!page || $button.hasClass('is-active') || isLoading) {
                    return;
                }

                isLoading = true;
                $root.addClass('is-loading');

                $.ajax({
                    url: EBGPGallery.ajaxUrl,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'ebgp_gallery_page',
                        nonce: EBGPGallery.nonce,
                        ids: $root.data('ids') || [],
                        page: page,
                        perPage: $root.data('per-page'),
                        imageSize: $root.data('image-size'),
                        linkTo: $root.data('link-to'),
                        openLightbox: $root.data('open-lightbox'),
                        imageTitle: $root.data('image-title')
                    }
                }).done(function (response) {
                    if (!response || !response.success || !response.data) {
                        return;
                    }

                    $grid.html(response.data.html);
                    $root.find('.ebgp-gallery__page').removeClass('is-active');
                    $button.addClass('is-active');

                    if (window.elementorFrontend && elementorFrontend.elementsHandler) {
                        elementorFrontend.elementsHandler.runReadyTrigger($grid);
                    }
                }).always(function () {
                    isLoading = false;
                    $root.removeClass('is-loading');
                });
            });
        });
    }

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/ebgp_basic_gallery_pagination.default', initGallery);
    });

    $(function () {
        initGallery($(document));
    });
})(jQuery);
