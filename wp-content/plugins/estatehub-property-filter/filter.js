jQuery(function ($) {
    const form = $('#eh-filter');
    const results = $('#eh-results');
    const count = $('#eh-count');
    let timer, request;

    function refresh() {
        clearTimeout(timer);
        if (request) request.abort();
        if (!form[0].checkValidity()) {
            results.empty().removeAttr('aria-busy');
            count.text('Enter non-negative whole numbers.');
            return;
        }
        count.text('Loading homes…');
        results.attr('aria-busy', 'true');
        timer = setTimeout(function () {
            request = $.post(form.attr('action'), form.serialize())
                .done(function ({data}) {
                    results.html(data.html);
                    count.text(data.count + (data.count === 1 ? ' result' : ' results'));
                })
                .fail(function (xhr, reason) {
                    if (reason !== 'abort') {
                        results.empty();
                        count.text(xhr.responseJSON?.data || 'Search failed. Refresh the page and try again.');
                    }
                })
                .always(() => results.removeAttr('aria-busy'));
        }, 260);
    }
    form.on('input change', 'input,select', refresh);
    form.on('submit', function (event) {
        event.preventDefault();
        refresh();
    });
    form.find('button').on('click', function () {
        form.find('input:not([type=hidden]),select').val('');
        refresh();
    });
});
