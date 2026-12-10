<!-- Owl Carousel JS -->
<script src="{{ asset('plugins/owl-carousel/owl.carousel.min.js') }}"></script>
<!-- Aos -->
<script src="{{ asset('plugins/aos/aos.js') }}"></script>
<!-- Top JS -->
<script src="{{ asset('js/backToTop.js') }}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.js') }}"></script>
<!-- Custom JS -->
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/script.js') }}"></script>
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/common.js') }}"></script>
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('plugins/intl-tel-input/js/intlTelInput.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $(".allownumericwithoutdecimal").on("keypress keyup blur", function (event) {
            $(this).val($(this).val().replace(/[^\d].+/, ""));
            if ((event.which < 48 || event.which > 57)) {
                event.preventDefault();
            }
        });

        $('.allowstring').on('keypress keyup blur', function() {
            var value = $(this).val();
            var cleanedValue = value.replace(/[^a-zA-Z]/g, '');
            $(this).val(cleanedValue);
        });

        $('.iti').css("width", "100%");
    });

    function initPhoneInput(selector) {
        var el = document.querySelector(selector);
        if (!el || typeof window.intlTelInput !== 'function') {
            return null;
        }
        return window.intlTelInput(el, {
            initialCountry: "in",
            separateDialCode: true
        });
    }

    function syncPhonePadding(selector) {
        var $input = $(selector);
        var $wrapper = $input.closest('.iti');
        var flagWidth = $wrapper.find('.iti__selected-flag').outerWidth();
        if (flagWidth > 0 && $input.length) {
            $input.css('padding-left', (flagWidth + 8) + 'px');
        }
    }

    var iti = initPhoneInput(".mobile");
    if (iti) {
        var syncContactCountry = function() {
            var number = iti.getSelectedCountryData();
            $('.country').val(number.name || '');
            $('.prefix').val(number.dialCode || '');
            syncPhonePadding('.mobile');
        };
        syncContactCountry();
        $('.mobile').on('blur countrychange', syncContactCountry);
    }

    var iti1 = initPhoneInput(".mobile1");
    if (iti1) {
        var syncModalPhonePadding = function() {
            syncPhonePadding('.mobile1');
        };
        $('.mobile1').on('countrychange', syncModalPhonePadding);
        $('#signup-modal').on('shown.bs.modal', syncModalPhonePadding);
    }
</script>
