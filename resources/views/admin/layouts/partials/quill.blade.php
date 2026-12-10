@pushOnce('vendor-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/quill/quill.core.css') }}">
@endPushOnce

@pushOnce('vendor-js')
    <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/custom.js') }}"></script>
@endPushOnce
