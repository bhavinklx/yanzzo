<?php

namespace App\Http\Controllers\Contact;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    public function view()
    {
        return view("admin.contact.list");
    }

    public function load_table(Request $request)
    {
        $contactDetail = Contact::select(
            'contact_id',
            'contact_name',
            'contact_email',
            'contact_mobile',
            'contact_city',
            'contact_zipcode',
            'contact_message',
            'created_at',
            'contact_order'
        )->orderBy("contact_id", "DESC");

        return DataTables::of($contactDetail)
            ->editColumn("checkbox", function ($contact) {
                return '<div class="form-check m-0"> <input class="form-check-input check_class" type="checkbox" name="check[]" value="' . $contact->contact_id . '"> </div>';
            })
            ->editColumn("title", function ($contact) {
                return '<span class="fw-semibold">' . e($contact->contact_name) . '</span>';
            })
            ->editColumn("email", function ($contact) {
                return !empty($contact->contact_email)
                    ? '<a href="mailto:' . e($contact->contact_email) . '" class="text-decoration-none">' . e($contact->contact_email) . '</a>'
                    : '--';
            })
            ->editColumn("mobile", function ($contact) {
                return e($contact->contact_mobile ?: '--');
            })
            ->editColumn("message", function ($contact) {
                return '<span title="' . e($contact->contact_message) . '">' . e(Str::limit($contact->contact_message, 80)) . '</span>';
            })
            ->editColumn("date", function ($contact) {
                return $contact->created_at ? date('d-m-Y h:i A', strtotime($contact->created_at)) : '--';
            })
            ->editColumn("action", function ($contact) {
                $action = '<div class="d-inline-flex gap-1">';
                $action .= '<button type="button" class="btn btn-outline-primary btn-sm" onclick="openViewModal(' . $contact->contact_id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View Inquiry Details"> <i class="ri-eye-line"></i> </button>';
                if (auth()->user()->can('contact-delete')) {
                    $action .= '<button type="button" class="btn btn-outline-danger btn-sm" onclick="openDeleteModal(' . $contact->contact_id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Inquiry"> <i class="ri-delete-bin-line"></i> </button>';
                }
                $action .= '</div>';
                return $action;
            })
            ->setRowClass(function () {
                return 'row1';
            })
            ->setRowAttr([
                "id" => function ($contact) {
                    return 'row_' . $contact->contact_id;
                },
                "data-id" => function ($contact) {
                    return $contact->contact_id;
                },
            ])
            ->rawColumns(["checkbox", "title", "email", "message", "action"])
            ->make(true);
    }

    public function detail($id)
    {
        $contact = Contact::findOrFail($id);
        return response()->json([
            'id' => $contact->contact_id,
            'name' => $contact->contact_name,
            'email' => $contact->contact_email,
            'mobile' => $contact->contact_mobile,
            'city' => $contact->contact_city,
            'zipcode' => $contact->contact_zipcode,
            'message' => $contact->contact_message,
            'date' => $contact->created_at ? date('d M Y, h:i A', strtotime($contact->created_at)) : '--',
        ]);
    }

    public function delete(Request $request)
    {
        Contact::where("contact_id", $request->contact_id)->delete();
        return response()->json(['message' => 'Inquiry deleted successfully.']);
    }

    public function bulk_delete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        Contact::whereIn("contact_id", $request->ids)->delete();
        return response()->json(['message' => count($request->ids) . ' inquiry(s) deleted successfully.']);
    }

    public function export()
    {
        $fileName = 'contact-inquiries-' . date('Y-m-d') . '.csv';
        $contacts = Contact::orderBy('contact_id', 'DESC')->get();

        return response()->streamDownload(function () use ($contacts) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Mobile', 'City', 'Zipcode', 'Message', 'Created At']);
            foreach ($contacts as $c) {
                fputcsv($out, [
                    $c->contact_id,
                    $c->contact_name,
                    $c->contact_email,
                    $c->contact_mobile,
                    $c->contact_city,
                    $c->contact_zipcode,
                    $c->contact_message,
                    $c->created_at ? date('d-m-Y h:i A', strtotime($c->created_at)) : '',
                ]);
            }
            fclose($out);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
