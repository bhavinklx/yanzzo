@extends("admin.layouts.app")
@section('title', 'Product List | Yanzzo Admin')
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
                Product List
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
                        <div>
                            <h5 class="card-title mb-0">Product List</h5>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <!-- Bulk Actions (visible when rows selected) -->
                            <div id="bulkActionBar" class="d-none align-items-center gap-2 me-2">
                                <span class="small text-muted fw-semibold"><span id="selectedCount">0</span> selected:</span>
                                @can('product-edit')
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="runBulkAction('activate')">
                                        <i class="ri-check-line me-1"></i> Activate
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="runBulkAction('deactivate')">
                                        <i class="ri-pause-circle-line me-1"></i> Inactive
                                    </button>
                                @endcan
                                @can('product-delete')
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="runBulkAction('delete')">
                                        <i class="ri-delete-bin-line me-1"></i> Delete
                                    </button>
                                @endcan
                            </div>

                            @if (auth()->user()->can('product-add'))
                                <a href="{{ route("product-add") }}" class="btn btn-primary text-nowrap">Add Product</a>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Quick Filter Pills -->
                        @php
                            $initialStatus = request('status', '');
                            $initialSold = request('sold', '');
                            $initialCategory = request('category_id', '');
                        @endphp
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <button type="button"
                                        class="filter-pill filter-pill-tab {{ ($initialStatus === '' && $initialSold === '') ? 'active' : '' }}"
                                        data-theme="primary" data-status="" data-sold="">
                                    <span>All</span>
                                    <span class="pill-count">{{ $stats->total ?? 0 }}</span>
                                </button>
                                <button type="button"
                                        class="filter-pill filter-pill-tab {{ $initialStatus === '1' ? 'active' : '' }}"
                                        data-theme="success" data-status="1" data-sold="">
                                    <span>Active</span>
                                    <span class="pill-count">{{ $stats->active ?? 0 }}</span>
                                </button>
                                <button type="button"
                                        class="filter-pill filter-pill-tab {{ $initialStatus === '0' ? 'active' : '' }}"
                                        data-theme="warning" data-status="0" data-sold="">
                                    <span>Pending Approval</span>
                                    <span class="pill-count">{{ $stats->pending ?? 0 }}</span>
                                </button>
                                <button type="button"
                                        class="filter-pill filter-pill-tab {{ $initialSold === '1' ? 'active' : '' }}"
                                        data-theme="danger" data-status="" data-sold="1">
                                    <span>Sold</span>
                                    <span class="pill-count">{{ $stats->sold ?? 0 }}</span>
                                </button>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <select id="categoryFilter" class="form-select form-select-sm w-auto" style="min-width: 210px; height: 34px;">
                                    <option value="">All Categories</option>
                                    @foreach($categories ?? [] as $cat)
                                        <option value="{{ $cat->category_id }}" {{ (string) $initialCategory === (string) $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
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
                                        <th>Machine</th>
                                        <th>Price</th>
                                        <th>Created Date</th>
                                        <th>Status</th>
                                        <th>Sold Status</th>
                                        <th>Action</th>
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
                                        <input type="hidden" id="product_id">
                                        Are you sure you want to delete this product?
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
        var filterState = {
            status: @json($initialStatus),
            sold: @json($initialSold),
            category_id: @json($initialCategory)
        };

        var table = $('#basicExample').DataTable({
            pageLength: 25,
            processing: true,
            serverSide: true,
            responsive: true,
            ordering: true,
            order: [],
            autoWidth: false,
            ajax: {
                url: '{{ route("product-load-table") }}',
                data: function (d) {
                    d.status = filterState.status;
                    d.sold = filterState.sold;
                    d.category_id = filterState.category_id;
                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'title', name: 'product_title' },
                { data: 'price', name: 'product_price' },
                { data: 'date', name: 'created_at' },
                { data: 'status', orderable: false, searchable: false },
                { data: 'sold_status', orderable: false, searchable: false },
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
            filterState.status = $(this).data('status').toString();
            filterState.sold = $(this).data('sold').toString();

            $('.filter-pill').removeClass('active');
            $(this).addClass('active');

            table.ajax.reload();
        });

        $('#categoryFilter').on('change', function () {
            filterState.category_id = $(this).val();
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

            var confirmAction = function () {
                $.ajax({
                    url: "{{ route('product-bulk-action') }}",
                    type: "POST",
                    data: {
                        ids: ids,
                        action: action,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        adminToast(res.message || 'Updated successfully');
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        adminToast('Failed to perform bulk action.', 'error');
                    }
                });
            };

            if (action === 'delete') {
                Swal.fire({
                    title: 'Delete ' + ids.length + ' product(s)?',
                    text: 'This will permanently delete the selected machines and their photos.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Yes, Delete'
                }).then(function (result) {
                    if (result.isConfirmed) confirmAction();
                });
            } else {
                confirmAction();
            }
        }

        function change_status(product_id, status) {
            $.ajax({
                url: "{{ route('product-change-status') }}",
                method: "POST",
                data: {
                    product_id: product_id,
                    status: status,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    adminToast(response);
                    if (status == 1) {
                        $("#td_status_" + product_id).html('<a href="javascript:void(0)" onclick="change_status(\'' + product_id + '\', 0)"><span class="badge bg-success">Active</span></a>');
                    } else {
                        $("#td_status_" + product_id).html('<a href="javascript:void(0)" onclick="change_status(\'' + product_id + '\', 1)"><span class="badge badge-warning-light-bg">Pending / Inactive</span></a>');
                    }
                },
                error: function () {
                    adminToast('Failed to update status.', 'error');
                }
            });
        }

        function change_sold_status(product_id, sold) {
            $.ajax({
                url: "{{ route('product-change-sold-status') }}",
                method: "POST",
                data: {
                    product_id: product_id,
                    sold: sold,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    adminToast(response);
                    if (sold == 1) {
                        $("#td_sold_" + product_id).html('<a href="javascript:void(0)" onclick="change_sold_status(' + product_id + ', 0)" data-bs-toggle="tooltip" data-bs-title="Mark as Available"><span class="badge badge-danger-bg">Sold</span></a>');
                    } else {
                        $("#td_sold_" + product_id).html('<a href="javascript:void(0)" onclick="change_sold_status(' + product_id + ', 1)" data-bs-toggle="tooltip" data-bs-title="Mark as Sold"><span class="badge badge-success-light-bg">Available</span></a>');
                    }
                    $('[data-bs-toggle="tooltip"]').tooltip();
                },
                error: function () {
                    adminToast('Failed to update sold status.', 'error');
                }
            });
        }

        function openDeleteModal(product_id) {
            $('#product_id').val(product_id);
            $('#deleteModal').modal('show');
        }

        function deleteData() {
            let product_id = $('#product_id').val();
            $.ajax({
                url: "{{ route('product-delete') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: product_id
                },
                success: function (response) {
                    $('#deleteModal').modal('hide');
                    adminToast(response || 'Product deleted successfully.');
                    table.row($('#row_' + product_id)).remove().draw(false);
                },
                error: function () {
                    $('#deleteModal').modal('hide');
                    adminToast('Failed to delete product.', 'error');
                }
            });
        }
    </script>
@endsection
