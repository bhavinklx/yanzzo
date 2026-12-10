<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $groupedPermissions = $this->groupPermissions(Permission::orderBy('id')->get());
        return view('admin.roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function insert(Request $request)
    {
        $request->validate([
            'name'              => 'required|unique:roles,name',
            'permission'        => 'required|array',
        ]);

        $role = Role::create([
            'name'              => $request->name,
            'created_at'        => Carbon::now(),
        ]);
        $role->syncPermissions($request->permission);

        Session::flash('successMsg', 'Role added successfully');

        return response()->json(['redirect_url' => route('role-list')]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $groupedPermissions = $this->groupPermissions(Permission::orderBy('id')->get());
        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_id', $id)
            ->pluck('permission_id')
            ->toArray();
        return view('admin.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $roleId = (int) $request->role_id;
        $request->validate([
            'name'              => 'required|unique:roles,name,' . $roleId,
            'permission'        => 'required|array',
        ]);

        $role                   = Role::findOrFail($roleId);
        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permission);

        Session::flash('successMsg', 'Role updated successfully');
        return response()->json(['redirect_url' => route('role-list')]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function view(Request $request)
    {
        return view('admin.roles.list');
    }

    public function load_table(Request $request)
    {
        $roleDetail = Role::withCount('permissions')->select('id', 'name', 'created_at')->orderBy('id', 'DESC');
        return DataTables::of($roleDetail)
            ->editColumn("checkbox", function ($role){
                return '<div class="form-check m-0"> <input class="form-check-input check_class" type="checkbox" name="check[]" value="'.$role->id.'"> </div>';
            })
            ->editColumn("name", function ($role){
                $count = (int) ($role->permissions_count ?? 0);
                return '<span class="fw-semibold">' . e($role->name) . '</span>'
                    . ' <span class="badge bg-primary-subtle text-primary border ms-2">' . $count . ' ' . ($count === 1 ? 'permission' : 'permissions') . '</span>';
            })
            ->editColumn("date", function ($role){
                return $role->created_at ? date('d-m-Y h:i A', strtotime($role->created_at)) : '--';
            })
            ->editColumn("action", function ($role){
                $action = '<div class="d-inline-flex gap-1">';
                if (auth()->user()->can('role-edit')) {
                    $action.= '<a href="'.route("role-edit", ['id' => $role->id]).'" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit Role"> <i class="ri-edit-box-line"></i> </a>';
                }
                if (auth()->user()->can('role-delete') && (int) $role->id !== 1) {
                    $action.= '<button type="button" class="btn btn-outline-danger btn-sm" onclick="openDeleteModal(' . $role->id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Role"> <i class="ri-delete-bin-line"></i> </button>';
                }
                $action.= '</div>';
                return $action;
            })
            //for add table row class
            ->setRowClass(function () {
                return 'row1';
            })
            //for add table row attr
            ->setRowAttr([
                "id" => function ($role) {
                    return 'row_' . $role->id;
                },
                'data-id' => function($role) {
                    return $role->id;
                }
            ])
            ->rawColumns(["checkbox", "name", "action"])
            ->make(true);
    }

    public function delete(Request $request)
    {
        $role = Role::findOrFail($request->role_id);
        if ((int) $role->id === 1) {
            return response()->json(['message' => 'The primary Super Admin role cannot be deleted.'], 422);
        }

        $role->delete();
        return response()->json(['status' => true, 'message' => 'Role deleted successfully.']);
    }

    /**
     * Group flat permission rows by their module prefix in logical sidebar order.
     */
    private function groupPermissions($permissions): array
    {
        $modules = [
            'user'        => ['label' => 'Administrators',      'icon' => 'ri-shield-user-line'],
            'role'        => ['label' => 'Roles',               'icon' => 'ri-user-settings-line'],
            'customer'    => ['label' => 'Yanzzo Users',        'icon' => 'ri-team-line'],
            'contact'     => ['label' => 'Contact Inquiry',     'icon' => 'ri-mail-send-line'],
            'category'    => ['label' => 'Product Categories',  'icon' => 'ri-price-tag-3-line'],
            'product'     => ['label' => 'Products',            'icon' => 'ri-tools-line'],
            'bcategory'   => ['label' => 'Blog Categories',     'icon' => 'ri-folder-6-line'],
            'blog'        => ['label' => 'Blogs',               'icon' => 'ri-news-line'],
            'pages'       => ['label' => 'Pages',               'icon' => 'ri-pages-line'],
            'banner'      => ['label' => 'Banners',             'icon' => 'ri-slideshow-3-line'],
            'service'     => ['label' => 'Services',            'icon' => 'ri-briefcase-4-line'],
            'testimonial' => ['label' => 'Testimonials',        'icon' => 'ri-chat-quote-line'],
            'sponsor'     => ['label' => 'Sponsors',            'icon' => 'ri-award-line'],
            'setting'     => ['label' => 'Settings',            'icon' => 'ri-settings-5-line'],
        ];

        $actionOrder = ['list' => 1, 'add' => 2, 'edit' => 3, 'delete' => 4];
        $grouped = [];

        foreach ($modules as $prefix => $meta) {
            $grouped[$prefix] = [
                'label' => $meta['label'],
                'icon'  => $meta['icon'],
                'items' => [],
            ];
        }

        foreach ($permissions as $perm) {
            $prefix = explode('-', $perm->name)[0] ?? 'other';
            if (!isset($grouped[$prefix])) {
                $grouped[$prefix] = [
                    'label' => ucfirst($prefix),
                    'icon'  => 'ri-checkbox-line',
                    'items' => [],
                ];
            }
            $grouped[$prefix]['items'][] = $perm;
        }

        $result = [];
        foreach ($grouped as $group) {
            if (empty($group['items'])) {
                continue;
            }
            usort($group['items'], function ($a, $b) use ($actionOrder) {
                $actA = explode('-', $a->name)[1] ?? $a->name;
                $actB = explode('-', $b->name)[1] ?? $b->name;
                $ordA = $actionOrder[$actA] ?? 99;
                $ordB = $actionOrder[$actB] ?? 99;
                return $ordA <=> $ordB;
            });
            $result[] = $group;
        }

        return $result;
    }

    public function access_denied()
    {
        return view('admin.access-denied');
    }
}
