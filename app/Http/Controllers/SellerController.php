<?php

namespace App\Http\Controllers;

use App\Helpers\SiteHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\State;
use App\Models\City;
use App\Models\Pimage;
use App\Models\Pages;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    function __construct()
    {
        SiteHelper::loadSettings();
    }

    public function index()
    {
        try {
            $pagesDetail = Pages::where('page_id', 11)->first();
            if (!$pagesDetail) {
                abort(404);
            }
            $categoryDetail = Category::where(["category_status" => "1", "category_parent" => "0"])->get();
            $stateDetail = State::where("country_id", 101)->where("state_status", "1")->orderBy("state_name")->get();
            $customerDetail = Customer::where('customer_id', Session::get('customer_id'))->first();

            return view("seller", compact('categoryDetail', 'stateDetail', 'pagesDetail', 'customerDetail'));
        } catch (\Exception $e) {
            return back()->with('failedMsg', 'Error loading page: ' . $e->getMessage());
        }
    }

    public function insert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "category_id" => "required|not_in:0",
            /*"subcategory_id"                  => "required|not_in:0",*/
            "state_id" => "required|not_in:0",
            "city_id" => "required|not_in:0",
            "product_title" => "required|string|max:255",
            "product_brand" => "required|string|max:255",
            "product_model" => "required|string|max:255",
            /*"product_year"                    => "required|numeric|min:1900|max:" . (date('Y') + 1),*/
            "product_price" => "required|numeric",
            "product_desc" => "required|string",
            /*"product_specification"           => "required|string",*/
            "product_images" => "required|array|min:1"
        ], [
            "product_images.required" => "Please upload at least one machine photo."
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation-error', 'data' => $validator->errors()]);
        }

        try {
            $product = new Product();
            $product_title = $request->product_title;
            $lastOrder = Product::orderBy("product_order", "DESC")->first();

            $product->fill([
                'customer_id' => Session::get('customer_id'),
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id ?? 0,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'product_title' => $product_title,
                'product_slug' => $this->generateUniqueSlug($product_title),
                'product_date' => date('Y-m-d'), // Set current date as listing date
                'product_short_desc' => Str::limit(strip_tags($request->product_desc), 250), // Auto-generate from description
                'product_desc' => SiteHelper::sanitizeHtml($request->product_desc),
                'product_specification' => SiteHelper::sanitizeHtml($request->product_specification),
                'product_price' => $request->product_price,
                'product_brand' => strip_tags($request->product_brand),
                'product_model' => strip_tags($request->product_model),
                'product_location' => strip_tags((string) $request->product_location),
                'product_meta_title' => strip_tags($product_title),
                'product_meta_keyword' => strip_tags($product_title),
                'product_meta_desc' => Str::limit(strip_tags($request->product_desc), 160),
                'product_listing_id' => $this->generateUniqueListingId(),
                'product_order' => (!empty($lastOrder)) ? $lastOrder->product_order + 1 : 1,
                'product_status' => '0', // Pending approval
                'created_at' => date('Y-m-d H:i:s')
            ]);

            $product->save();

            $uploadedSessionFiles = Session::get('seller_uploaded_images', []);
            if ($request->product_images) {
                foreach ($request->product_images as $image) {
                    $cleanImage = basename((string) $image);
                    if ($cleanImage !== '' && in_array($cleanImage, $uploadedSessionFiles, true)) {
                        $pimage = new Pimage();
                        $pimage->product_id = $product->product_id;
                        $pimage->pimage_image = $cleanImage;
                        $pimage->created_at = date('Y-m-d H:i:s');
                        $pimage->save();
                    }
                }
            }
            Session::forget('seller_uploaded_images');

            Session::flash('successMsg', 'Machine listing submitted successfully and pending approval.');
            return response()->json(['status' => 'success', 'redirect_url' => url('/my-account')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function getSubcategory(Request $request)
    {
        $subcategory = Category::where(["category_status" => "1", "category_parent" => $request->category_id])->get();
        return response()->json($subcategory);
    }

    public function getCity(Request $request)
    {
        $cities = City::where(["state_id" => $request->state_id, "city_status" => "1"])->orderBy("city_name")->get();
        return response()->json($cities);
    }

    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return response()->json([
                'message' => 'Upload failed. The image may exceed the maximum limit of 10 MB.'
            ], 422);
        }

        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240', // 10 MB = 10240 KB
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
            Session::push('seller_uploaded_images', $filename);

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
        
        // Fill canvas with white background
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

        // Calculate proportional sizes to fit inside 800x500
        if ($origRatio > $targetRatio) {
            // Original is wider: width will be 800, calculate height
            $newWidth = $targetWidth;
            $newHeight = (int)($targetWidth / $origRatio);
            $dstX = 0;
            $dstY = (int)(($targetHeight - $newHeight) / 2);
        } else {
            // Original is taller: height will be 500, calculate width
            $newHeight = $targetHeight;
            $newWidth = (int)($targetHeight * $origRatio);
            $dstY = 0;
            $dstX = (int)(($targetWidth - $newWidth) / 2);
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
        if (!$request->filename) {
            return response()->json(['success' => false, 'message' => 'Filename is required'], 400);
        }

        $filename = basename((string) $request->filename);
        $customerId = (int) Session::get('customer_id');
        $sessionFiles = Session::get('seller_uploaded_images', []);

        $ownsInSession = in_array($filename, $sessionFiles, true);
        $ownsInDb = Pimage::where('pimage_image', $filename)
            ->whereHas('product', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId);
            })
            ->exists();

        if (!$ownsInSession && !$ownsInDb) {
            return response()->json(['success' => false, 'message' => 'Unauthorized file removal'], 403);
        }

        $this->removeFile($filename);
        if ($ownsInSession) {
            Session::put('seller_uploaded_images', array_values(array_diff($sessionFiles, [$filename])));
        }

        return response()->json(['success' => true]);
    }

    private function removeFile($filename)
    {
        $filename = basename($filename);
        if ($filename != '' && file_exists(public_path('/uploads/product/' . $filename))) {
            @unlink(public_path('/uploads/product/' . $filename));
        }
    }

    private function generateUniqueListingId()
    {
        do {
            $listingId = 'YANZZO' . mt_rand(100000, 999999);
            $exists = Product::where('product_listing_id', $listingId)->exists();
        } while ($exists);

        return $listingId;
    }

    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $allSlugs = Product::select('product_slug')
            ->where('product_slug', 'like', $slug . '%')
            ->get();

        if (!$allSlugs->contains('product_slug', $slug)) {
            return $slug;
        }

        for ($i = 1; $i <= 100; $i++) {
            $newSlug = $slug . '-' . $i;
            if (!$allSlugs->contains('product_slug', $newSlug)) {
                return $newSlug;
            }
        }
        return $slug . '-' . time();
    }
}
