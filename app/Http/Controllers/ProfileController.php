<?php

namespace App\Http\Controllers;

use App\Helpers\SiteHelper;
use App\Models\Customer;
use App\Models\Pages;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function __construct()
    {
        SiteHelper::loadSettings();
    }

    public function myAccount(Request $request)
    {
        try {
            $pagesDetail = Pages::select('page_id', 'page_title', 'page_image', 'page_meta_title', 'page_meta_keyword', 'page_meta_desc')
                ->where('page_id', 10)
                ->first();
            if (!$pagesDetail) {
                abort(404);
            }

            $customerDetail = Customer::select('customer_id', 'customer_name', 'customer_email', 'customer_mobile', 'customer_image')
                ->where('customer_id', Session::get('customer_id'))
                ->first();

            return view('myaccount')->with([
                'pagesDetail' => $pagesDetail,
                'customerDetail' => $customerDetail,
            ]);
        } catch (\Exception $e) {
            Log::error('Catch error myaccount: ' . $e->getMessage());
            abort(404);
        }
    }

    public function myAccountUpdate(Request $request)
    {
        try {
            $data = Customer::find(Session::get('customer_id'));
            if (!$data) {
                return response()->json(['status' => 'error', 'message' => 'Customer account not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'customer_name' => 'required|string|max:120',
                'customer_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'validation-error', 'data' => $validator->errors()]);
            }

            $filename = $data->customer_image;
            if ($request->hasFile('customer_image') && $request->file('customer_image')->isValid()) {
                if (!empty($data->customer_image) && is_file(public_path('/uploads/customer/' . basename($data->customer_image)))) {
                    @unlink(public_path('/uploads/customer/' . basename($data->customer_image)));
                }
                $image = $request->file('customer_image');
                $filename = 'IMG-' . time() . '-' . mt_rand(100, 999) . '.' . strtolower($image->getClientOriginalExtension());
                $destination = public_path('/uploads/customer/');
                if (!is_dir($destination)) {
                    mkdir($destination, 0755, true);
                }
                $image->move($destination, $filename);
            }

            // Preserve verified readonly email/mobile rather than accepting tampered POST values
            $data->customer_name = strip_tags(trim($request->customer_name));
            $data->customer_image = $filename;
            $data->updated_at = date('Y-m-d H:i:s');

            if ($data->save()) {
                Session::put('customer_name', $data->customer_name);
                Session::flash('successMsg', 'Customer details updated successfully');
                return response()->json(['redirect_url' => url('my-account')]);
            }

            Session::flash('failedMsg', 'Customer details update failed');
            return response()->json(['status' => 'error', 'message' => 'Customer details update failed'], 500);
        } catch (\Exception $e) {
            Log::error('Catch error myaccountupdate: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Unable to update profile.'], 500);
        }
    }

    public function myListing(Request $request)
    {
        try {
            $pagesDetail = Pages::select('page_id', 'page_title', 'page_image', 'page_meta_title', 'page_meta_keyword', 'page_meta_desc')
                ->where('page_id', 11)
                ->first();
            if (!$pagesDetail) {
                $pagesDetail = (object) [
                    'page_title' => 'My Listings',
                    'page_image' => '',
                    'page_meta_title' => 'My Listings',
                    'page_meta_keyword' => 'My Listings',
                    'page_meta_desc' => 'My Listings',
                ];
            }

            $customerDetail = Customer::select('customer_id', 'customer_name', 'customer_email', 'customer_mobile', 'customer_image')
                ->where('customer_id', Session::get('customer_id'))
                ->first();

            $productDetail = Product::with(['pimages', 'city'])
                ->where('customer_id', Session::get('customer_id'))
                ->orderBy('product_id', 'DESC')
                ->get();

            return view('mylisting', compact('pagesDetail', 'customerDetail', 'productDetail'));
        } catch (\Exception $e) {
            Log::error('Catch error mylisting: ' . $e->getMessage());
            return redirect()->route('/');
        }
    }

    public function markAsSold(Request $request)
    {
        try {
            $productId = $request->product_id;
            $customerId = Session::get('customer_id');

            $product = Product::where('product_id', $productId)
                ->where('customer_id', $customerId)
                ->first();

            if ($product) {
                $product->product_is_sold = '1';
                $product->save();
                return response()->json(['status' => 'success', 'message' => 'Product marked as sold.']);
            }

            return response()->json(['status' => 'error', 'message' => 'Product not found or unauthorized.'], 403);
        } catch (\Exception $e) {
            Log::error('Mark as sold error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Failed to update listing status.'], 500);
        }
    }
}
