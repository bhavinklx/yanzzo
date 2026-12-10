@extends("admin.layouts.app")
@section('title', 'Contact Inquiries | Yanzzo Admin')
@include('admin.layouts.partials.datatables')
@section('content')
    <!-- App hero header starts -->
    <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
                <a href="{{ route("dashboard") }}">Home</a>
            </li>
            <li class="breadcrumb-item text-primary" aria-current="page">
                Contact Inquiry
            </li>
        </ol>
    </div>
    <!-- App Hero header ends -->

    <!-- App body starts -->
    <div class="app-body">
        <div class="row gx-3">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h5 class="card-title mb-0">Contact Inquiry</h5>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @can('contact-delete')
                                <div id="bulkActionBar" class="d-none align-items-center gap-2 me-1">
                                    <span class="small text-muted fw-semibold"><span id="selectedCount">0</span> selected:</span>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="runBulkDelete()">
                                        <i class="ri-delete-bin-line me-1"></i> Delete Selected
                                    </button>
                                </div>
                            @endcan
                            @can('contact-list')
                                <a href="{{ route('contact-export') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="ri-download-2-line me-1"></i> Export CSV
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Table starts -->
                        <div class="table-responsive">
                            <table id="basicExample" class="table m-0 align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 36px;">
                                            <div class="form-check m-0">
                                                <input class="form-check-input" type="checkbox" value="" id="checkall" name="checkall">
                                            </div>
                                        </th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Message</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="tablecontents"></tbody>
                            </table>
                        </div>
                        <!-- Table ends -->

                        <!-- Modal View Inquiry -->
                        <div class="modal fade" id="viewInquiryModal" tabindex="-1" aria-labelledby="viewInquiryLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="viewInquiryLabel">
                                            <i class="ri-mail-open-line me-2 text-primary"></i>Inquiry Details
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3 small">
                                            <div class="col-sm-6">
                                                <div class="text-muted">Sender Name</div>
                                                <div class="fw-semibold" id="view_name">--</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Submitted On</div>
                                                <div class="fw-semibold" id="view_date">--</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Email</div>
                                                <div id="view_email">--</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Mobile</div>
                                                <div id="view_mobile">--</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">City</div>
                                                <div class="fw-semibold" id="view_city">--</div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">Zipcode</div>
                                                <div class="fw-semibold" id="view_zipcode">--</div>
                                            </div>
                                            <div class="col-12">
                                                <div class="text-muted mb-1">Message</div>
                                                <div class="p-3 rounded bg-light border" id="view_message" style="white-space: pre-wrap;">--</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Delete Row -->
                        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="delRowLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="delRowLabel">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" id="contact_id">
                                        Are you sure you want to delete this inquiry?
                                    </div>
                                    <div class="modal-footer">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No</button>
                                            <button type="button" class="btn btn-danger" onclick="deleteData()">Yes, Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-js')
    <script type="text/javascript">
        var table = $('#basicExample').DataTable({
            pageLength: 25,
            processing: true,
            serverSide: true,
            responsive: true,
            ordering: true,
            order: [],
            autoWidth: false,
            ajax: '{{ route("contact-load-table") }}',
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'title', name: 'contact_name' },
                { data: 'email', name: 'contact_email' },
                { data: 'mobile', name: 'contact_mobile' },
                { data: 'message', name: 'contact_message' },
                { data: 'date', name: 'created_at' },
                { data: 'action', orderable: false, searchable: false }
            ],
            language: {
                lengthMenu: "Display _MENU_ Records Per Page",
                info: "Showing Page _PAGE_ of _PAGES_",
            },
            drawCallback: function () {
                $('[data-bs-toggle="tooltip"]').tooltip();
                $('#checkall').prop('checked', false);
                updateBulkBar();
            }
        });

        function updateBulkBar() {
            var count = $('.check_class:checked').length;
            $('#selectedCount').text(count);
            if (count > 0) {
                $('#bulkActionBar').removeClass('d-none').addClass('d-flex');
            } else {
                $('#bulkActionBar').removeClass('d-flex').addClass('d-none');
            }
        }

        $(document).on('change', '#checkall, .check_class', updateBulkBar);

        function openViewModal(contact_id) {
            var url = "{{ route('contact-detail', ['id' => ':id']) }}".replace(':id', contact_id);
            $.get(url, function (data) {
                $('#view_name').text(data.name || '--');
                $('#view_date').text(data.date || '--');
                if (data.email) {
                    $('#view_email').html($('<a>').attr('href', 'mailto:' + data.email).text(data.email));
                } else {
                    $('#view_email').text('--');
                }
                if (data.mobile) {
                    $('#view_mobile').html($('<a>').attr('href', 'tel:' + data.mobile).text(data.mobile));
                } else {
                    $('#view_mobile').text('--');
                }
                $('#view_city').text(data.city || '--');
                $('#view_zipcode').text(data.zipcode || '--');
                $('#view_message').text(data.message || '--');
                $('#viewInquiryModal').modal('show');
            }).fail(function () {
                adminToast('Unable to load inquiry details.', 'error');
            });
        }

        function openDeleteModal(contact_id) {
            $('#contact_id').val(contact_id);
            $('#deleteModal').modal('show');
        }

        function deleteData() {
            let contact_id = $('#contact_id').val();
            $.ajax({
                url: "{{ route('contact-delete') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    contact_id: contact_id
                },
                success: function (response) {
                    $('#deleteModal').modal('hide');
                    adminToast((response && response.message) ? response.message : 'Inquiry deleted successfully.');
                    table.row($('#row_' + contact_id)).remove().draw(false);
                },
                error: function () {
                    $('#deleteModal').modal('hide');
                    adminToast('Failed to delete inquiry.', 'error');
                }
            });
        }

        function runBulkDelete() {
            var ids = $('.check_class:checked').map(function () { return $(this).val(); }).get();
            if (ids.length === 0) return;

            Swal.fire({
                title: 'Delete ' + ids.length + ' inquiry(s)?',
                text: 'Selected contact inquiries will be permanently removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Yes, Delete'
            }).then(function (result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ route('contact-bulk-delete') }}",
                    type: "POST",
                    data: {
                        ids: ids,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        adminToast(res.message || 'Deleted successfully.');
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        adminToast('Failed to delete selected inquiries.', 'error');
                    }
                });
            });
        }
    </script>
@endsection
