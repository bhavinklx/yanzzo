@pushOnce('vendor-css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bs5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bs5-custom.css') }}">
@endPushOnce

@pushOnce('vendor-js')
    <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap.min.js') }}"></script>
@endPushOnce

@if(!empty($sortable))
    @pushOnce('vendor-js-extra')
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    @endPushOnce
@endif
