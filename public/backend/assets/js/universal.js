$(document).on('keyup', '#customerSearch', function () {

    const query = $(this).val().trim();
    const $list = $('#customerSuggestions');

    $('#customerId').val(''); // reset selected ID

    if (query.length < 2) {
        $list.addClass('d-none').empty();
        return;
    }

    $.ajax({
        url: '/customers/autocomplete',
        type: 'GET',
        data: { q: query },
        success: function (customers) {

            $list.empty();

            if (!customers.length) {
                $list.addClass('d-none');
                return;
            }

            customers.forEach(c => {
                $list.append(`
                    <li class="list-group-item list-group-item-action"
                        data-id="${c.customer_id}"
                        data-name="${c.full_name}">
                        <strong>${escapeHtml(c.full_name)}</strong>
                        <br>
                        <small class="text-muted">${escapeHtml(c.phone)}</small>
                    </li>
                `);
            });

            $list.removeClass('d-none');
        }
    });
});
