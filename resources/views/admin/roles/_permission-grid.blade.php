@php
    $selectedIds = $selectedIds ?? [];
    $totalPermissions = collect($groupedPermissions)->sum(fn($g) => count($g['items'] ?? []));
@endphp

<style>
    .perm-grid-wrapper .perm-check-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        cursor: pointer;
        user-select: none;
        font-size: 13px;
        color: #334155;
        line-height: 1.2;
        white-space: nowrap;
    }
    .perm-grid-wrapper .perm-check-input {
        width: 16px !important;
        height: 16px !important;
        min-height: 16px !important;
        margin: 0 !important;
        float: none !important;
        border: 1.5px solid #94a3b8;
        border-radius: 4px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .perm-grid-wrapper .perm-check-input:checked {
        background-color: #2d4487;
        border-color: #2d4487;
    }
    .perm-grid-wrapper .module-permission-box {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .perm-grid-wrapper .module-permission-box:hover {
        border-color: #cbd5e1;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.05);
    }
    .perm-grid-wrapper .module-permission-header {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 9px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .perm-grid-wrapper .module-permission-title-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }
    .perm-grid-wrapper .module-permission-title {
        font-weight: 600;
        color: #1e293b;
        font-size: 13px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .perm-grid-wrapper .module-permission-icon {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        background: #eef3fb;
        color: #2d4487;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .perm-grid-wrapper .module-permission-body {
        padding: 12px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px 6px;
        align-items: center;
        flex: 1 1 auto;
        align-content: start;
    }
    @media (max-width: 1199.98px) {
        .perm-grid-wrapper .module-permission-body {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 8px;
        }
    }
</style>

<div class="mb-3 perm-grid-wrapper">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 mb-3 rounded-3 bg-light border">
        <div class="d-flex align-items-center gap-2">
            <label class="form-label mb-0 fw-semibold">Permissions <span class="text-danger">*</span></label>
            <span class="badge bg-primary-subtle text-primary border" id="selectedPermBadge">
                <span id="selectedPermCount">0</span> / {{ $totalPermissions }} Selected
            </span>
        </div>
        <label class="perm-check-label fw-semibold text-dark" for="checkallPermissions">
            <input class="form-check-input perm-check-input" type="checkbox" id="checkallPermissions">
            <span>Select All Permissions</span>
        </label>
    </div>

    <div class="row g-3" id="permission">
        @foreach($groupedPermissions as $group)
            @php
                $moduleLabel = $group['label'];
                $moduleIcon  = $group['icon'] ?? 'ri-checkbox-line';
                $perms       = $group['items'];
                $moduleSlug  = \Illuminate\Support\Str::slug($moduleLabel);
                $allModuleChecked = collect($perms)->every(fn($p) => in_array($p->id, $selectedIds));
            @endphp
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="module-permission-box h-100">
                    <div class="module-permission-header">
                        <div class="module-permission-title-wrap">
                            <span class="module-permission-icon">
                                <i class="{{ $moduleIcon }}"></i>
                            </span>
                            <span class="module-permission-title" title="{{ $moduleLabel }}">{{ $moduleLabel }}</span>
                        </div>
                        <label class="perm-check-label small fw-medium text-muted flex-shrink-0" for="module_{{ $moduleSlug }}">
                            <input class="form-check-input perm-check-input module-check-all"
                                   type="checkbox"
                                   id="module_{{ $moduleSlug }}"
                                   {{ $allModuleChecked ? 'checked' : '' }}>
                            <span>All</span>
                        </label>
                    </div>
                    <div class="module-permission-body">
                        @foreach($perms as $perm)
                            @php
                                $actionLabel = \Illuminate\Support\Str::after($perm->name, '-');
                                $displayAction = ucwords(str_replace('-', ' ', $actionLabel ?: $perm->name));
                            @endphp
                            <label class="perm-check-label" for="permission{{ $perm->id }}">
                                <input class="form-check-input perm-check-input perm-checkbox"
                                       type="checkbox"
                                       id="permission{{ $perm->id }}"
                                       name="permission[]"
                                       value="{{ $perm->name }}"
                                       {{ in_array($perm->id, $selectedIds) ? 'checked' : '' }}>
                                <span>{{ $displayAction }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="invalid-feedback mt-2" id="msg_permission"></div>
</div>
