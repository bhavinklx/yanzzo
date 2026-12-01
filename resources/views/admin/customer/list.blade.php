@extends("admin.layouts.app")
@section('title', 'Yanzzo Users | Yanzzo Admin')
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
                Yanzzo Users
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
                        <h5 class="card-title mb-0">Yanzzo Users</h5>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <!-- Bulk Actions -->
                            <div id="bulkActionBar" class="d-none align-items-center gap-2">
                                <span class="small text-muted fw-semibold"><span id="selectedCount">0</span> selected:</span>
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="runBulkAction('activate')">
                                    <i class="ri-check-line me-1"></i> Activate
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="runBulkAction('deactivate')">
                                    <i class="ri-pause-circle-line me-1"></i> Inactive
                                </button>
                                @can('customer-delete')
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="runBulkAction('delete')">
                                        <i class="ri-delete-bin-line me-1"></i> Delete
                                    </button>
                                @endcan
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Quick Filter Pills -->
                        @php
                            $initialStatus = request('status', '');
                        @endphp
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 pb-3 border-bottom">
                            <button type="button"
                                    class="filter-pill filter-pill-tab {{ $initialStatus === '' ? 'active' : '' }}"
                                    data-theme="primary" data-status="">
                                <span>All</span>
                                <span class="pill-count">{{ $stats->total ?? 0 }}</span>
                            </button>
                            <button type="button"
                                    class="filter-pill filter-pill-tab {{ $initialStatus === '1' ? 'active' : '' }}"
                                    data-theme="success" data-status="1">
                                <span>Active</span>
                                <span class="pill-count">{{ $stats->active ?? 0 }}</span>
                            </button>
                            <button type="button"
                                    class="filter-pill filter-pill-tab {{ $initialStatus === '0' ? 'active' : '' }}"
                                    data-theme="danger" data-status="0">
                                <span>Inactive</span>
                                <span class="pill-count">{{ $stats->inactive ?? 0 }}</span>
                            </button>
                        </div>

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
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Listings</th>
                                        <th>Created Date</th>
                                        <th>Last Login</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tablecontents"></tbody>
                            </table>
                        </div>
                        <!-- Table ends -->

                        <!-- Modal Delete Row -->
                        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="delRowLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="delRowLabel">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" id="customer_id">
                                        Are you sure you want to delete this user?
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
    <!-- App body ends -->
@endsection

@section('page-js')
    <script type="text/javascript">
        var filterStatus = @json($initialStatus);

        var table = $('#basicExample').DataTable({
            pageLength: 25,
            processing: true,
            serverSide: true,
            responsive: true,
            ordering: true,
            order: [],
            autoWidth: false,
            ajax: {
                url: '{{ route("customer-load-table") }}',
                data: function (d) {
                    d.status = filterStatus;
                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'title', name: 'customer_name' },
                { data: 'email', name: 'customer_email' },
                { data: 'phone', name: 'customer_mobile' },
                { data: 'listings', name: 'products_count', searchable: false },
                { data: 'date', name: 'created_at' },
                { data: 'login_date', name: 'customer_last_login_date' },
                { data: 'status', orderable: false, searchable: false },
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

        $('.filter-pill').on('click', function () {
            filterStatus = $(this).data('status').toString();
            $('.filter-pill').removeClass('active');
            $(this).addClass('active');
            table.ajax.reload();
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

        function runBulkAction(action) {
            var ids = $('.check_class:checked').map(function () { return $(this).val(); }).get();
            if (ids.length === 0) return;

            var execute = function () {
                $.ajax({
                    url: "{{ route('customer-bulk-action') }}",
                    type: "POST",
                    data: {
                        ids: ids,
                        action: action,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        adminToast(res.message || 'Updated successfully.');
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        adminToast('Failed to perform bulk action.', 'error');
                    }
                });
            };

            if (action === 'delete') {
                Swal.fire({
                    title: 'Delete ' + ids.length + ' user(s)?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Yes, Delete'
                }).then(function (result) {
                    if (result.isConfirmed) execute();
                });
            } else {
                execute();
            }
        }

        function change_status(customer_id, status) {
            $.ajax({
                url: "{{ route('customer-change-status') }}",
                method: "POST",
                data: {
                    customer_id: customer_id,
                    status: status,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    adminToast(response);
                    if (status == 1) {
                        $("#td_status_" + customer_id).html('<a href="javascript:void(0)" onclick="change_status(\'' + customer_id + '\', 0)"><span class="badge bg-success">Active</span></a>');
                    } else {
                        $("#td_status_" + customer_id).html('<a href="javascript:void(0)" onclick="change_status(\'' + customer_id + '\', 1)"><span class="badge bg-danger">Inactive</span></a>');
                    }
                },
                error: function () {
                    adminToast('Failed to update status.', 'error');
                }
            });
        }

        function openDeleteModal(customer_id) {
            $('#customer_id').val(customer_id);
            $('#deleteModal').modal('show');
        }

        function deleteData() {
            let customer_id = $('#customer_id').val();
            $.ajax({
                url: "{{ route('customer-delete') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    customer_id: customer_id
                },
                success: function (response) {
                    $('#deleteModal').modal('hide');
                    adminToast(response || 'User deleted successfully.');
                    table.row($('#row_' + customer_id)).remove().draw(false);
                },
                error: function () {
                    $('#deleteModal').modal('hide');
                    adminToast('Failed to delete user.', 'error');
                }
            });
        }
    </script>
@endsection
