<script type="text/javascript">
    function syncPermissionToggles() {
        $('.module-permission-box').each(function () {
            var $box = $(this);
            var $perms = $box.find('.perm-checkbox');
            $box.find('.module-check-all').prop('checked', $perms.length > 0 && $perms.length === $perms.filter(':checked').length);
        });
        var $all = $('.perm-checkbox');
        var checkedCount = $all.filter(':checked').length;
        $('#checkallPermissions').prop('checked', $all.length > 0 && $all.length === checkedCount);
        $('#selectedPermCount').text(checkedCount);
    }

    $(document).ready(function () {
        syncPermissionToggles();

        $('#checkallPermissions').on('change', function () {
            $('.perm-checkbox').prop('checked', this.checked);
            syncPermissionToggles();
        });

        $('.module-check-all').on('change', function () {
            $(this).closest('.module-permission-box').find('.perm-checkbox').prop('checked', this.checked);
            syncPermissionToggles();
        });

        $('.perm-checkbox').on('change', syncPermissionToggles);
    });

    $('#roleFrm').submit(function (e) {
        e.preventDefault();

        $('#loading-wrapper').fadeIn(200);
        let formData = new FormData(this);
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').html('').removeClass('d-block');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#loading-wrapper').fadeOut(200);
                window.location.href = res.redirect_url;
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, val) {
                        $('#' + key).addClass('is-invalid');
                        $('#msg_' + key).html(val[0]).addClass('d-block');
                    });
                }
                $('#loading-wrapper').fadeOut(200);
            }
        });
    });
</script>
