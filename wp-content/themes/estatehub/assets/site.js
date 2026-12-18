jQuery(function ($) {
    const menu = $('.toggle');
    function setMenu(open) {
        menu.attr('aria-expanded', String(open));
        $('#navigation').toggleClass('open', open);
    }
    menu.on('click', () => setMenu(menu.attr('aria-expanded') !== 'true'));
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && menu.attr('aria-expanded') === 'true') {
            setMenu(false);
            menu.trigger('focus');
        }
    });

    const slides = $('.slides img');
    let current = 0;
    $('.controls button').on('click', function () {
        const step = $(this).is(':last-child') ? 1 : -1;
        current = (current + step + slides.length) % slides.length;
        const next = slides[current];
        if (next.dataset.src) {
            next.loading = 'eager';
            next.srcset = next.dataset.srcset;
            next.src = next.dataset.src;
            delete next.dataset.src;
        }
        function show() {
            if (next === slides[current]) slides.css('opacity', 0).eq(current).css('opacity', 1);
        }
        if (next.complete) show();
        else $(next).one('load', show);
        $('.controls span').text(String(current + 1).padStart(2, '0'));
    });
});
