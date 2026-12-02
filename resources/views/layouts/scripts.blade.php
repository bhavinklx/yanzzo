<!-- Owl Carousel JS -->
<script src="{{ url('plugins/owl-carousel/owl.carousel.min.js') }}"></script>
<!-- Aos -->
<script src="{{ url('plugins/aos/aos.js') }}"></script>
<!-- Top JS -->
<script src="{{ url('js/backToTop.js') }}"></script>
<script src="{{ url('plugins/select2/js/select2.full.js') }}"></script>
<!-- Custom JS -->
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/script.js') }}"></script>
<script src="{{ \App\Helpers\SiteHelper::versionedAsset('js/common.js') }}"></script>
<script src="{{ url('build/js/intlTelInput.js') }}"></script>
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

    var input = document.querySelector(".mobile");
    var iti = null;
    if (input) {
        iti = window.intlTelInput(input, {
            initialCountry: "in",
            separateDialCode: true
        });

        $('.mobile').on('blur', function() {
            var number = iti.getSelectedCountryData();
            $('.country').val(number.name || '');
            $('.prefix').val(number.dialCode || '');
        });
    }

    var input1 = document.querySelector(".mobile1");
    if (input1) {
        window.intlTelInput(input1, {
            initialCountry: "in",
            separateDialCode: true
        });
    }
</script>
