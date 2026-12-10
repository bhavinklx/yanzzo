<?php

namespace App\Http\Controllers\Product;

use App\Helpers\FormatHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\Pimage;
use App\Models\Product;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    public function createSlug(Request $request)
    {
        $slug = Str::slug($request->product_title);
        $allSlugs = $this->checkSlug($slug);

        if (!$allSlugs->contains('product_slug', $slug)) {
            return response()->json(['slug' => $slug]);
        }

        for ($i = 1; $i <= 50; $i++) {
            $newSlug = $slug . '-' . $i;
            if (!$allSlugs->contains('product_slug', $newSlug)) {
                return response()->json(['slug' => $newSlug]);
            }
        }
        return response()->json(['error' => 'Unable to generate unique slug'], 422);
    }

    protected function checkSlug($slug)
    {
        return Product::select('product_slug')
            ->where('product_slug', 'like', $slug . '%')
            ->get();
    }

    public function create()
    {
        $categoryDetail = Category::select('category_id', 'category_title')
            ->where(['category_status' => '1', 'category_parent' => '0'])
            ->orderBy('category_title')
            ->get();
        $customerDetail = Customer::select('customer_id', 'customer_name')
            ->where('customer_status', '1')
            ->orderBy('customer_name')
            ->get();
        $stateDetail = State::select('state_id', 'state_name')
            ->where('country_id', 101)
            ->where('state_status', '1')
            ->orderBy('state_name')
            ->get();

        return view('admin.product.create', compact('categoryDetail', 'customerDetail', 'stateDetail'));
    }

    public function insert(Request $request)
    {
        $this->validateData($request);

        $product = new Product();
        $this->saveUpdateData($product, $request);

        Session::flash('successMsg', 'Product added successfully');
        return response()->json(['redirect_url' => route('product-list')]);
    }

    public function edit($id)
    {
        $productDetail = Product::with('pimages')->findOrFail($id);
        $categoryDetail = Category::select('category_id', 'category_title')
            ->where(['category_status' => '1', 'category_parent' => '0'])
            ->orderBy('category_title')
            ->get();
        $subcategoryDetail = $productDetail->category_id
            ? Category::select('category_id', 'category_title')
                ->where(['category_status' => '1', 'category_parent' => $productDetail->category_id])
                ->orderBy('category_title')
                ->get()
            : collect();
        $customerDetail = Customer::select('customer_id', 'customer_name')
            ->where('customer_status', '1')
            ->orderBy('customer_name')
            ->get();
        $stateDetail = State::select('state_id', 'state_name')
            ->where('country_id', 101)
            ->where('state_status', '1')
            ->orderBy('state_name')
            ->get();
        $cityDetail = $productDetail->state_id
            ? City::select('city_id', 'city_name')
                ->where(['state_id' => $productDetail->state_id, 'city_status' => '1'])
                ->orderBy('city_name')
                ->get()
            : collect();

        return view('admin.product.edit', compact(
            'productDetail',
            'categoryDetail',
            'subcategoryDetail',
            'customerDetail',
            'stateDetail',
            'cityDetail'
        ));
    }

    public function update(Request $request)
    {
        $this->validateData($request);

        $product = Product::findOrFail($request->product_id);
        $this->saveUpdateData($product, $request, true);

        Session::flash('successMsg', 'Product updated successfully');
        return response()->json(['redirect_url' => route('product-list')]);
    }

    public function view()
    {
        $stats = Product::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN product_status = '1' THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN product_status = '0' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN product_is_sold = '1' THEN 1 ELSE 0 END) as sold
        ")->first();

        $categories = Category::select('category_id', 'category_title')
            ->where('category_parent', '0')
            ->orderBy('category_title')
            ->get();

        return view('admin.product.list', compact('stats', 'categories'));
    }

    public function load_table(Request $request)
    {
        $productDetail = Product::select([
            'product_id',
            'category_id',
            'customer_id',
            'product_listing_id',
            'product_title',
            'product_slug',
            'product_price',
            'product_status',
            'product_is_sold',
            'product_order',
            'created_at',
        ])->with([
            'category:category_id,category_title',
            'customer:customer_id,customer_name',
            'pimages:pimage_id,product_id,pimage_image',
        ]);

        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $productDetail->where('product_status', $request->status);
        }

        if ($request->filled('sold') && in_array($request->sold, ['0', '1'], true)) {
            $productDetail->where('product_is_sold', $request->sold);
        }

        if ($request->filled('category_id') && (int) $request->category_id > 0) {
            $productDetail->where('category_id', (int) $request->category_id);
        }

        $productDetail->orderBy('product_id', 'DESC');

        return DataTables::of($productDetail)
            ->editColumn('checkbox', function ($product) {
                return '<div class="form-check m-0"><input class="form-check-input check_class" type="checkbox" name="check[]" value="' . $product->product_id . '"></div>';
            })
            ->editColumn('title', function ($product) {
                $thumb = $product->pimages->first();
                $imgHtml = $thumb
                    ? '<img src="' . asset('uploads/product/' . $thumb->pimage_image) . '" alt="" class="rounded border me-2 flex-shrink-0" style="width:46px;height:36px;object-fit:cover;" loading="lazy" onerror="this.style.display=\'none\'">'
                    : '<div class="rounded border bg-light d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width:46px;height:36px;"><i class="ri-image-line text-muted"></i></div>';

                $title = e(Str::limit($product->product_title, 48));
                $meta = [];
                if (!empty($product->product_listing_id)) {
                    $meta[] = e($product->product_listing_id);
                }
                if ($product->category) {
                    $meta[] = e($product->category->category_title);
                }
                if ($product->customer) {
                    $meta[] = 'Seller: ' . e($product->customer->customer_name);
                }
                $sub = !empty($meta) ? '<small class="text-muted d-block">' . implode(' &bull; ', $meta) . '</small>' : '';

                return '<div class="d-flex align-items-center">' . $imgHtml . '<div><div class="fw-semibold" title="' . e($product->product_title) . '">' . $title . '</div>' . $sub . '</div></div>';
            })
            ->editColumn('price', function ($product) {
                return '<span class="fw-semibold text-nowrap">&#8377; ' . FormatHelper::formatIndianPrice($product->product_price) . '</span>';
            })
            ->editColumn('date', function ($product) {
                return $product->created_at ? date('d-m-Y h:i A', strtotime($product->created_at)) : '--';
            })
            ->editColumn('status', function ($product) {
                if ($product->product_status == '1') {
                    return '<div id="td_status_' . $product->product_id . '"><a href="javascript:void(0)" onclick="change_status(' . $product->product_id . ',0)"><span class="badge bg-success">Active</span></a></div>';
                }
                return '<div id="td_status_' . $product->product_id . '"><a href="javascript:void(0)" onclick="change_status(' . $product->product_id . ',1)"><span class="badge badge-warning-light-bg">Pending / Inactive</span></a></div>';
            })
            ->editColumn('sold_status', function ($product) {
                $canEdit = auth()->user()->can('product-edit');
                if ($product->product_is_sold == '1') {
                    $badge = '<span class="badge badge-danger-bg">Sold</span>';
                    return $canEdit
                        ? '<div id="td_sold_' . $product->product_id . '"><a href="javascript:void(0)" onclick="change_sold_status(' . $product->product_id . ',0)" data-bs-toggle="tooltip" data-bs-title="Mark as Available">' . $badge . '</a></div>'
                        : $badge;
                }
                $badge = '<span class="badge badge-success-light-bg">Available</span>';
                return $canEdit
                    ? '<div id="td_sold_' . $product->product_id . '"><a href="javascript:void(0)" onclick="change_sold_status(' . $product->product_id . ',1)" data-bs-toggle="tooltip" data-bs-title="Mark as Sold">' . $badge . '</a></div>'
                    : $badge;
            })
            ->editColumn('action', function ($product) {
                $action = '<div class="d-inline-flex gap-1">';
                if (!empty($product->product_slug)) {
                    $action .= '<a href="' . url('machines/' . $product->product_slug) . '" target="_blank" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View on Website"><i class="ri-external-link-line"></i></a>';
                }
                if (auth()->user()->can('product-edit')) {
                    $action .= '<a href="' . route('product-edit', ['id' => $product->product_id]) . '" class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit Product"><i class="ri-edit-box-line"></i></a>';
                }
                if (auth()->user()->can('product-delete')) {
                    $action .= '<button type="button" class="btn btn-outline-danger btn-sm" onclick="openDeleteModal(' . $product->product_id . ');" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete Product"><i class="ri-delete-bin-line"></i></button>';
                }
                $action .= '</div>';
                return $action;
            })
            ->setRowClass(function () {
                return 'row1';
            })
            ->setRowAttr([
                'id' => function ($product) {
                    return 'row_' . $product->product_id;
                },
                'data-id' => function ($product) {
                    return $product->product_id;
                },
            ])
            ->rawColumns(['checkbox', 'title', 'status', 'sold_status', 'action', 'price'])
            ->make(true);
    }

    public function change_status(Request $request)
    {
        if (!$request->ajax()) {
            abort(403, 'No direct script access allowed');
        }
        $request->validate([
            'product_id' => 'required|integer',
            'status' => 'required|in:0,1',
        ]);

        Product::where('product_id', $request->product_id)->update(['product_status' => $request->status]);
        return response($request->status == 1 ? 'Product approved / activated successfully' : 'Product marked inactive successfully');
    }

    public function change_sold_status(Request $request)
    {
        if (!$request->ajax()) {
            abort(403, 'No direct script access allowed');
        }
        $request->validate([
            'product_id' => 'required|integer',
            'sold' => 'required|in:0,1',
        ]);

        Product::where('product_id', $request->product_id)->update(['product_is_sold' => $request->sold]);
        return response($request->sold == 1 ? 'Product marked as Sold' : 'Product marked as Available');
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
            if (!auth()->user()->can('product-edit')) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            $status = $request->action === 'activate' ? '1' : '0';
            Product::whereIn('product_id', $ids)->update(['product_status' => $status]);
            return response()->json(['message' => count($ids) . ' product(s) updated successfully.']);
        }

        if ($request->action === 'delete') {
            if (!auth()->user()->can('product-delete')) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            $products = Product::with('pimages')->whereIn('product_id', $ids)->get();
            foreach ($products as $product) {
                foreach ($product->pimages as $pimage) {
                    $this->removeFile($pimage->pimage_image);
                    $pimage->delete();
                }
                $product->delete();
            }
            return response()->json(['message' => count($ids) . ' product(s) deleted successfully.']);
        }

        return response()->json(['message' => 'Invalid action'], 400);
    }

    public function update_order(Request $request)
    {
        if (!is_array($request->order) || empty($request->order)) {
            return response('No order data provided.', 400);
        }

        DB::transaction(function () use ($request) {
            foreach ($request->order as $order) {
                if (isset($order['product_id'], $order['position'])) {
                    Product::where('product_id', (int) $order['product_id'])
                        ->update(['product_order' => (int) $order['position']]);
                }
            }
        });

        return response('Product order changed successfully.');
    }

    public function delete(Request $request)
    {
        $product = Product::with('pimages')->findOrFail($request->product_id);

        foreach ($product->pimages as $pimage) {
            $this->removeFile($pimage->pimage_image);
            $pimage->delete();
        }

        $product->delete();
        return response('Product deleted successfully.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'product_title' => 'required|string|max:255',
            'product_slug' => 'required|string|max:255',
            'category_id' => 'required|not_in:0',
            'subcategory_id' => 'required|not_in:0',
            'product_price' => 'required',
        ]);
    }

    private function saveUpdateData(Product $product, Request $request, $isUpdate = false)
    {
        if ($isUpdate) {
            $product->updated_at = date('Y-m-d H:i:s');
        } else {
            $lastOrder = Product::orderBy('product_order', 'DESC')->first();
            $product->product_order = (!empty($lastOrder)) ? $lastOrder->product_order + 1 : 1;
            $product->created_at = date('Y-m-d H:i:s');
            $product->product_listing_id = $this->generateUniqueListingId();
        }

        $product->fill([
            'customer_id' => $request->customer_id,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'product_title' => $request->product_title,
            'product_slug' => $request->product_slug,
            'product_date' => $request->product_date ? date('Y-m-d', strtotime($request->product_date)) : date('Y-m-d'),
            'product_short_desc' => addslashes($request->product_short_desc),
            'product_desc' => $request->product_desc,
            'product_specification' => $request->product_specification,
            'product_price' => $request->product_price,
            'product_brand' => $request->product_brand,
            'product_model' => $request->product_model,
            'product_location' => $request->product_location,
            'product_meta_title' => $request->product_meta_title,
            'product_meta_keyword' => $request->product_meta_keyword,
            'product_meta_desc' => $request->product_meta_desc,
            'product_listing_id' => $product->product_listing_id,
            'product_status' => $isUpdate ? ($request->product_status ?? $product->product_status ?? '1') : '1',
            'product_is_sold' => $isUpdate ? ($request->product_is_sold ?? $product->product_is_sold ?? '0') : '0',
        ]);

        $product->save();
        if ($request->product_images) {
            foreach ($request->product_images as $image) {
                if ($image != '') {
                    $pimage = new Pimage();
                    $pimage->product_id = $product->product_id;
                    $pimage->pimage_image = basename($image);
                    $pimage->created_at = date('Y-m-d H:i:s');
                    $pimage->save();
                }
            }
        }
    }

    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return response()->json([
                'message' => 'Upload failed. The image may exceed the maximum limit of 10 MB.'
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'file.required' => 'Please select an image file to upload.',
            'file.image' => 'The uploaded file must be a valid image.',
            'file.mimes' => 'Only JPG, JPEG, PNG, and WEBP formats are allowed.',
            'file.max' => 'The image exceeds the maximum limit of 10 MB. Please upload an image under 10 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first('file')
            ], 422);
        }

        try {
            $filename = $this->storeImage($request->file('file'));
            return response()->json([
                'filename' => $filename
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to process image: ' . $e->getMessage()
            ], 500);
        }
    }

    protected function storeImage($file)
    {
        $filename = 'IMG-' . time() . '-' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('uploads/product');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $targetWidth = 800;
        $targetHeight = 500;

        list($origWidth, $origHeight) = getimagesize($file->getRealPath());
        $origRatio = $origWidth / $origHeight;
        $targetRatio = $targetWidth / $targetHeight;

        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);

        $white = imagecolorallocate($targetImage, 255, 255, 255);
        imagefilledrectangle($targetImage, 0, 0, $targetWidth, $targetHeight, $white);

        $mime = mime_content_type($file->getRealPath());
        switch ($mime) {
            case 'image/jpeg': $sourceImage = imagecreatefromjpeg($file->getRealPath()); break;
            case 'image/png': $sourceImage = imagecreatefrompng($file->getRealPath()); break;
            case 'image/webp': $sourceImage = imagecreatefromwebp($file->getRealPath()); break;
            default:
                $file->move($destinationPath, $filename);
                return $filename;
        }

        if ($origRatio > $targetRatio) {
            $newWidth = $targetWidth;
            $newHeight = (int) ($targetWidth / $origRatio);
            $dstX = 0;
            $dstY = (int) (($targetHeight - $newHeight) / 2);
        } else {
            $newHeight = $targetHeight;
            $newWidth = (int) ($targetHeight * $origRatio);
            $dstY = 0;
            $dstX = (int) (($targetWidth - $newWidth) / 2);
        }

        imagecopyresampled($targetImage, $sourceImage, $dstX, $dstY, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $targetFile = $destinationPath . '/' . $filename;
        switch ($mime) {
            case 'image/jpeg': imagejpeg($targetImage, $targetFile, 90); break;
            case 'image/png': imagepng($targetImage, $targetFile, 9); break;
            case 'image/webp': imagewebp($targetImage, $targetFile, 90); break;
        }

        imagedestroy($targetImage);
        imagedestroy($sourceImage);

        return $filename;
    }

    public function deleteImage(Request $request)
    {
        if ($request->pimage_id) {
            $pimage = Pimage::where('pimage_id', $request->pimage_id)->first();
            if ($pimage) {
                $this->removeFile($pimage->pimage_image);
                $pimage->delete();
                return response()->json(['success' => true]);
            }
        }

        if ($request->filename) {
            $this->removeFile($request->filename);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Image not found'], 404);
    }

    private function removeFile($filename)
    {
        $filename = basename($filename);
        if ($filename != '' && file_exists(public_path('/uploads/product/' . $filename))) {
            @unlink(public_path('/uploads/product/' . $filename));
        }
    }

    public function getSubcategory(Request $request)
    {
        $subcategory = Category::select('category_id', 'category_title')
            ->where(['category_status' => '1', 'category_parent' => $request->category_id])
            ->orderBy('category_title')
            ->get();
        return response()->json($subcategory);
    }

    public function getCity(Request $request)
    {
        $cities = City::select('city_id', 'city_name')
            ->where(['state_id' => $request->state_id, 'city_status' => '1'])
            ->orderBy('city_name')
            ->get();
        return response()->json($cities);
    }

    private function generateUniqueListingId()
    {
        do {
            $listingId = 'YANZZO' . mt_rand(100000, 999999);
            $exists = Product::where('product_listing_id', $listingId)->exists();
        } while ($exists);

        return $listingId;
    }
}
