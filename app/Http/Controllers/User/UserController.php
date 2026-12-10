<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    public function create()
    {
        $roleDetail = Role::pluck('name', 'name')->toArray();
        return view('admin.users.create', compact('roleDetail'));
    }

    public function insert(Request $request)
    {
        $validated              = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'phone'             => 'required|string|max:10',
            'password'          => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string|min:6',
            'roles'             => 'required|array'
        ], [
            'password.confirmed' => 'Password and confirm password do not match.',
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'] ?? null,
            'password'          => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['roles']);

        Session::flash('successMsg', 'User added successfully');
        return response()->json(['redirect_url' => route('user-list')]);
    }

    public function edit($id)
    {
        $userDetail = User::findOrFail($id);
        $roleDetail = Role::pluck('name', 'name')->toArray();
        $userRole   = $userDetail->roles->pluck('name')->toArray();

        return view('admin.users.edit', compact('userDetail', 'roleDetail', 'userRole'));
    }

    public function update(Request $request)
    {
        $user                   = User::findOrFail($request->user_id);
        $validated              = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'phone'             => 'nullable|string|max:15',
            'roles'             => 'required|array'
        ]);

        $user->update($validated);
        $user->syncRoles($validated['roles']);

        Session::flash('successMsg', 'User updated successfully');
        return response()->json(['redirect_url' => route('user-list')]);
    }

    public function view()
    {
        return view("admin.users.list");
    }

    public function load_table(Request $request)
    {
        $userDetail = User::with('roles')
            ->select('id', 'name', 'email', 'phone', 'created_at')
            ->orderBy('id', 'DESC');

        return DataTables::of($userDetail)
            ->editColumn("checkbox", function ($user) {
                return '<div class="form-check m-0"> <input class="form-check-input check_class" type="checkbox" name="check[]" value="' . $user->id . '"> </div>';
            })
            ->editColumn("name", function ($user) {
                $rolesHtml = $user->roles->map(function ($role) {
                    return '<span class="badge bg-primary-subtle text-primary border ms-1">' . e($role->name) . '</span>';
                })->implode('');

                return '<span class="fw-semibold">' . e($user->name) . '</span>' . $rolesHtml;
            })
            ->editColumn("email", function ($user) {
                return e($user->email);
            })
            ->editColumn("mobile", function ($user) {
                return e($user->phone ?: '--');
            })
            ->editColumn("date", function ($user) {
                return $user->created_at ? date('d-m-Y h:i A', strtotime($user->created_at)) : '--';
            })
            ->editColumn("action", function ($user) {
                $action = '<div class="d-inline-flex gap-1">';
                if (auth()->user()->can('user-edit')) {
                    $action .= '<a href="' . route("user-edit", ['id' => $user->id]) . '" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit Administrator"> <i class="ri-edit-box-line"></i> </a>';
                    $action .= '<a href="' . route("user-changepassword", ['id' => $user->id]) . '" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Change Password"> <i class="ri-lock-password-line"></i> </a>';
                }
                if (auth()->user()->can('user-delete') && (int) auth()->id() !== (int) $user->id) {
                    $action .= '<button type="button" class="btn btn-outline-danger btn-sm" onclick="openDeleteModal(' . $user->id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Administrator"> <i class="ri-delete-bin-line"></i> </button>';
                }
                $action .= '</div>';
                return $action;
            })
            ->setRowClass(function () {
                return 'row1';
            })
            ->setRowAttr([
                'id' => function ($user) {
                    return 'row_' . $user->id;
                },
                'data-id' => function ($user) {
                    return $user->id;
                },
            ])
            ->rawColumns(["checkbox", "name", "action"])
            ->make(true);
    }

    public function changepassword($id)
    {
        $userDetail = User::findOrFail($id);
        return view('admin.users.changepassword', compact('userDetail'));
    }

    public function changepassword_update(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string|min:6',
        ], [
            'password.required' => 'Please enter a new password.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.confirmed' => 'New password and confirm password do not match.',
            'password_confirmation.required' => 'Please confirm the new password.',
            'password_confirmation.min' => 'Confirm password must be at least 6 characters.',
        ]);

        User::findOrFail($validated['user_id'])
            ->update(['password' => Hash::make($validated['password'])]);

        Session::flash('successMsg', 'Password updated successfully');
        return response()->json(['redirect_url' => route('user-list')]);
    }

    public function delete(Request $request)
    {
        if ((int) $request->user_id === (int) auth()->id()) {
            return response()->json(['message' => 'You cannot delete your own active account.'], 422);
        }

        User::findOrFail($request->user_id)->delete();
        return response()->json(['status' => true, 'message' => 'Administrator deleted successfully.']);
    }
}
