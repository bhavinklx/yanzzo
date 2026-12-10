<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- Overlay Scroll JS -->
<script src="{{ asset('assets/vendor/overlay-scroll/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('assets/vendor/overlay-scroll/custom-scrollbar.js') }}"></script>

<!-- Page-specific Vendor JS -->
@stack('vendor-js')
@stack('vendor-js-extra')

<!-- Core Admin JS -->
<script src="{{ asset('assets/js/custom.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Global AJAX CSRF setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Global Toast Helper
    window.adminToast = function(title, icon = 'success') {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: title,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            padding: '0.5em 1em',
        });
    };

    // Global Select-All Checkbox Handler (jQuery 3+ compatible)
    $(document).on('change', '#checkall', function () {
        var isChecked = $(this).prop('checked');
        $('.check_class').prop('checked', isChecked);
    });

    $(document).on('change', '.check_class', function () {
        var total = $('.check_class').length;
        var checked = $('.check_class:checked').length;
        $('#checkall').prop('checked', total > 0 && total === checked);
    });

    @if(Session::has('failedMsg') && Session::get('failedMsg') != "")
        adminToast(@json(Session::get('failedMsg')), 'error');
    @elseif(Session::has('successMsg') && Session::get('successMsg') != "")
        adminToast(@json(Session::get('successMsg')), 'success');
    @endif
</script>
