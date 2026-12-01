<?php

namespace App\Http\Controllers\Customer;

use App\Helpers\FormatHelper;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Customer;
use App\Models\Favourite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    public function view()
    {
        $stats = Customer::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN customer_status = '1' THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN customer_status = '0' THEN 1 ELSE 0 END) as inactive
        ")->first();

        return view('admin.customer.list', compact('stats'));
    }

    public function load_table(Request $request)
    {
        $customerDetail = Customer::select([
            'customer_id',
            'customer_name',
            'customer_email',
            'customer_mobile',
            'customer_image',
            'customer_status',
            'customer_last_login_date',
            'created_at',
        ])->withCount('products');

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $customerDetail->where('customer_status', $request->status);
        }

        $customerDetail->orderBy('customer_id', 'DESC');

        return DataTables::of($customerDetail)
            ->editColumn('checkbox', function ($customer) {
                return '<div class="form-check m-0"><input class="form-check-input check_class" type="checkbox" name="check[]" value="' . $customer->customer_id . '"></div>';
            })
            ->editColumn('title', function ($customer) {
                $initials = collect(explode(' ', trim($customer->customer_name ?? 'U')))
                    ->filter()
                    ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                    ->take(2)
                    ->implode('');

                $avatarStyle = 'width:36px;height:36px;font-size:13px;background:linear-gradient(135deg,#0d6e7a 0%,#39a68d 100%);';

                if (!empty($customer->customer_image)) {
                    $avatar = '<img src="' . asset('/uploads/customer/' . $customer->customer_image) . '" alt="" class="rounded-circle border flex-shrink-0" style="width:36px;height:36px;object-fit:cover;" loading="lazy" onerror="this.style.display=\'none\';this.nextElementSibling.classList.remove(\'d-none\');this.nextElementSibling.classList.add(\'d-inline-flex\');">'
                        . '<div class="rounded-circle d-none align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="' . $avatarStyle . '">' . e($initials) . '</div>';
                } else {
                    $avatar = '<div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="' . $avatarStyle . '">' . e($initials) . '</div>';
                }

                $detailUrl = route('customer-detail', ['id' => $customer->customer_id]);
                return '<a href="' . $detailUrl . '" class="d-flex align-items-center gap-2 text-decoration-none text-dark">' . $avatar . '<div class="fw-semibold">' . e($customer->customer_name) . '</div></a>';
            })
            ->editColumn('email', function ($customer) {
                return !empty($customer->customer_email)
                    ? '<a href="mailto:' . e($customer->customer_email) . '" class="text-decoration-none text-dark">' . e($customer->customer_email) . '</a>'
                    : '--';
            })
            ->editColumn('phone', function ($customer) {
                return !empty($customer->customer_mobile) ? e($customer->customer_mobile) : '--';
            })
            ->addColumn('listings', function ($customer) {
                $count = (int) ($customer->products_count ?? 0);
                $detailUrl = route('customer-detail', ['id' => $customer->customer_id]);
                if ($count > 0) {
                    return '<a href="' . $detailUrl . '" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">' . $count . ' ' . Str::plural('Machine', $count) . '</a>';
                }
                return '<span class="badge bg-light text-muted border">0</span>';
            })
            ->editColumn('date', function ($customer) {
                return $customer->created_at ? date('d-m-Y h:i A', strtotime($customer->created_at)) : '--';
            })
            ->editColumn('login_date', function ($customer) {
                return !empty($customer->customer_last_login_date)
                    ? date('d-m-Y h:i A', strtotime($customer->customer_last_login_date))
                    : '<span class="text-muted">Never</span>';
            })
            ->editColumn('status', function ($customer) {
                if ($customer->customer_status == '1') {
                    return '<div id="td_status_' . $customer->customer_id . '"><a href="javascript:void(0)" onclick="change_status(' . $customer->customer_id . ',0)"><span class="badge bg-success">Active</span></a></div>';
                }
                return '<div id="td_status_' . $customer->customer_id . '"><a href="javascript:void(0)" onclick="change_status(' . $customer->customer_id . ',1)"><span class="badge bg-danger">Inactive</span></a></div>';
            })
            ->editColumn('action', function ($customer) {
                $action = '<div class="d-inline-flex gap-1">';
                $action .= '<a href="' . route('customer-detail', ['id' => $customer->customer_id]) . '" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View Profile & Chats"><i class="ri-eye-line"></i></a>';
                if (auth()->user()->can('customer-delete')) {
                    $action .= '<button type="button" class="btn btn-outline-danger btn-sm" onclick="openDeleteModal(' . $customer->customer_id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete User"><i class="ri-delete-bin-line"></i></button>';
                }
                $action .= '</div>';
                return $action;
            })
            ->setRowClass(function () {
                return 'row1';
            })
            ->setRowAttr([
                'id' => function ($customer) {
                    return 'row_' . $customer->customer_id;
                },
                'data-id' => function ($customer) {
                    return $customer->customer_id;
                },
            ])
            ->rawColumns(['checkbox', 'title', 'email', 'listings', 'login_date', 'status', 'action'])
            ->make(true);
    }

    public function detail($id)
    {
        $customer = Customer::findOrFail($id);

        $products = Product::with([
            'category:category_id,category_title',
            'city:city_id,city_name',
            'pimages:pimage_id,product_id,pimage_image',
        ])
            ->where('customer_id', $id)
            ->orderBy('product_id', 'DESC')
            ->get();

        $productStats = [
            'total' => $products->count(),
            'active' => $products->where('product_status', '1')->where('product_is_sold', '!=', '1')->count(),
            'pending' => $products->where('product_status', '0')->count(),
            'sold' => $products->where('product_is_sold', '1')->count(),
        ];

        $favouritesCount = Favourite::where('customer_id', $id)->count();

        // Fetch all chat messages involving this customer to build conversation contacts
        $chats = Chat::with([
            'sender:customer_id,customer_name,customer_image,customer_email',
            'receiver:customer_id,customer_name,customer_image,customer_email',
            'product:product_id,product_title,product_slug',
        ])
            ->where(function ($q) use ($id) {
                $q->where('sender_id', $id)->orWhere('receiver_id', $id);
            })
            ->orderBy('created_at', 'DESC')
            ->orderBy('chat_id', 'DESC')
            ->get();

        $contacts = [];
        foreach ($chats as $chat) {
            $otherId = ($chat->sender_id == $id) ? $chat->receiver_id : $chat->sender_id;
            $otherUser = ($chat->sender_id == $id) ? $chat->receiver : $chat->sender;

            if (!$otherUser) {
                continue;
            }

            if (!isset($contacts[$otherId])) {
                $contacts[$otherId] = [
                    'other_id' => $otherId,
                    'user' => $otherUser,
                    'last_message' => $chat->message,
                    'last_message_at' => $chat->created_at,
                    'message_count' => 0,
                    'unread_count' => 0,
                ];
            }

            $contacts[$otherId]['message_count']++;
            if ($chat->receiver_id == $id && !$chat->is_read) {
                $contacts[$otherId]['unread_count']++;
            }
        }

        $activeOtherId = !empty($contacts) ? array_key_first($contacts) : null;
        $activeOtherUser = $activeOtherId ? $contacts[$activeOtherId]['user'] : null;

        $initialMessages = collect();
        if ($activeOtherId) {
            $initialMessages = $chats->filter(function ($c) use ($id, $activeOtherId) {
                return ($c->sender_id == $id && $c->receiver_id == $activeOtherId)
                    || ($c->sender_id == $activeOtherId && $c->receiver_id == $id);
            })->sortBy(function ($c) {
                return [$c->created_at ? strtotime($c->created_at) : 0, $c->chat_id];
            })->map(function ($msg) use ($id) {
                $msg->date_key = $msg->created_at ? date('Y-m-d', strtotime($msg->created_at)) : '';
                $msg->date_label = $this->formatChatDateLabel($msg->created_at);
                return $msg;
            })->values();
        }

        $totalMessages = $chats->count();

        return view('admin.customer.detail', compact(
            'customer',
            'products',
            'productStats',
            'favouritesCount',
            'contacts',
            'activeOtherId',
            'activeOtherUser',
            'initialMessages',
            'totalMessages'
        ));
    }

    private function formatChatDateLabel($timestamp)
    {
        if (empty($timestamp)) {
            return '';
        }
        $dt = \Carbon\Carbon::parse($timestamp);
        if ($dt->isToday()) {
            return 'Today';
        }
        if ($dt->isYesterday()) {
            return 'Yesterday';
        }
        return $dt->format('j M Y');
    }

    public function chatMessages($id, $otherId)
    {
        $customer = Customer::findOrFail($id);
        $other = Customer::select('customer_id', 'customer_name', 'customer_email', 'customer_mobile', 'customer_image')
            ->findOrFail($otherId);

        $messages = Chat::with('product:product_id,product_title,product_slug')
            ->where(function ($q) use ($id, $otherId) {
                $q->where('sender_id', $id)->where('receiver_id', $otherId);
            })
            ->orWhere(function ($q) use ($id, $otherId) {
                $q->where('sender_id', $otherId)->where('receiver_id', $id);
            })
            ->orderBy('created_at', 'ASC')
            ->orderBy('chat_id', 'ASC')
            ->get()
            ->map(function ($msg) use ($id) {
                return [
                    'chat_id' => $msg->chat_id,
                    'is_customer_sender' => ($msg->sender_id == $id),
                    'message' => $msg->message,
                    'is_read' => (bool) $msg->is_read,
                    'date_key' => $msg->created_at ? date('Y-m-d', strtotime($msg->created_at)) : '',
                    'date_label' => $this->formatChatDateLabel($msg->created_at),
                    'time' => $msg->created_at ? date('h:i A', strtotime($msg->created_at)) : '',
                    'product_title' => $msg->product ? $msg->product->product_title : null,
                    'product_url' => ($msg->product && !empty($msg->product->product_slug)) ? url('machines/' . $msg->product->product_slug) : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'other' => [
                'id' => $other->customer_id,
                'name' => $other->customer_name,
                'email' => $other->customer_email,
                'detail_url' => route('customer-detail', ['id' => $other->customer_id]),
            ],
            'messages' => $messages,
        ]);
    }

    public function change_status(Request $request)
    {
        if (!$request->ajax()) {
            abort(403, 'No direct script access allowed');
        }
        $request->validate([
            'customer_id' => 'required|integer',
            'status' => 'required|in:0,1',
        ]);

        Customer::where('customer_id', $request->customer_id)->update(['customer_status' => $request->status]);
        return response($request->status == 1 ? 'User activated successfully' : 'User deactivated successfully');
    }

    public function bulk_action(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'action' => 'required|in:activate,deactivate,delete',
        ]);

        $ids = $request->ids;

        if ($request->action === 'activate' || $request->action === 'deactivate') {
            if (!auth()->user()->can('customer-list')) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            $status = $request->action === 'activate' ? '1' : '0';
            Customer::whereIn('customer_id', $ids)->update(['customer_status' => $status]);
            return response()->json(['message' => count($ids) . ' user(s) updated successfully.']);
        }

        if ($request->action === 'delete') {
            if (!auth()->user()->can('customer-delete')) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            $customers = Customer::whereIn('customer_id', $ids)->get();
            foreach ($customers as $customer) {
                $this->deleteFile($customer->customer_image);
                $customer->delete();
            }
            return response()->json(['message' => count($ids) . ' user(s) deleted successfully.']);
        }

        return response()->json(['message' => 'Invalid action'], 400);
    }

    public function update_order(Request $request)
    {
        if (is_array($request->order)) {
            foreach ($request->order as $order) {
                if (isset($order['customer_id'], $order['position'])) {
                    Customer::where('customer_id', (int) $order['customer_id'])->update(['customer_order' => (int) $order['position']]);
                }
            }
        }
        return response('Customer order changed successfully.');
    }

    public function delete(Request $request)
    {
        $customer = Customer::findOrFail($request->customer_id);
        $this->deleteFile($customer->customer_image);

        $customer->delete();
        return response('User deleted successfully.');
    }

    private function deleteFile($filename)
    {
        $filename = basename($filename);
        if ($filename != '' && file_exists(public_path('/uploads/customer/' . $filename))) {
            @unlink(public_path('/uploads/customer/' . $filename));
        }
    }
}
