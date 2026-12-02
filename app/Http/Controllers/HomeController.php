<?php

namespace App\Http\Controllers;

use App\Helpers\SiteHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\Banner;
use App\Models\Pages;
use App\Models\Bcategory;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Sponsor;
use App\Models\Contact;
use App\Models\Service;
use App\Models\State;
use App\Models\Favourite;
use PHPMailer\PHPMailer\PHPMailer;

class HomeController extends Controller
{
    function __construct()
    {
        SiteHelper::loadSettings();
    }

    public function index()
    {
        try {
            $pagesDetail = Pages::firstWhere('page_id', 1);
            if (!$pagesDetail) {
                return redirect('/404');
            }
            $bannerDetail = Banner::where(['banner_status' => '1'])->orderBy('banner_order')->get()->toArray();
            $categoryDetail = Category::where('category_parent', '0')->where('category_home_status', '1')->orderBy('category_order')->take(3)->get()->toArray();
            foreach ($categoryDetail as $key => $cat) {
                $query = Product::with(['pimages', 'city'])->where('product_status', '1');
                if ($cat['category_parent'] == 0) {
                    $query->where('category_id', $cat['category_id']);
                } else {
                    $query->where('subcategory_id', $cat['category_id']);
                }
                $categoryDetail[$key]['products'] = $query->orderBy('product_id', 'DESC')->take(8)->get()->toArray();
            }
            $testimonialDetail = Testimonial::where('testimonial_status', 1)->orderBy('testimonial_order')->get()->toArray();
            $sponsorDetail = Sponsor::where('sponsor_status', 1)->orderBy('sponsor_order')->get()->toArray();
            $ourFeatureDetail = Service::where(['service_status' => '1', 'service_type' => '0'])->orderBy('service_order')->get()->toArray();
            $whyChooseDetail = Service::where(['service_status' => '1', 'service_type' => '1'])->orderBy('service_order')->get()->toArray();
            $blogDetail = Blog::where(['blog_status' => '1'])->orderBy('blog_order', 'DESC')->take(6)->get()->toArray();

            return view('home')->with([
                'pagesDetail' => $pagesDetail,
                'bannerDetail' => $bannerDetail,
                'categoryDetail' => $categoryDetail,
                'testimonialDetail' => $testimonialDetail,
                'sponsorDetail' => $sponsorDetail,
                'ourFeatureDetail' => $ourFeatureDetail,
                'whyChooseDetail' => $whyChooseDetail,
                'blogDetail' => $blogDetail
            ]);
        } catch (\Throwable $e) {
            // Logging error
            Log::error('HomeController@index error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect('/404');
        }
    }

    public function page($slug)
    {
        $pagesDetail = Pages::where('page_slug', trim($slug))
            ->where('page_status', '1')
            ->first();
        if (!$pagesDetail) {
            abort(404);
        }
        return view('page', compact('pagesDetail'));
    }

    public function contact()
    {
        $pagesDetail = Pages::find(5);
        if (!$pagesDetail) {
            abort(404);
        }
        return view('contact', compact('pagesDetail'));
    }

    public function contact_insert(Request $request)
    {
        try {
            $pagesDetail = Pages::firstWhere('page_id', 5);
            if (!$pagesDetail) {
                return response('wrong', 404);
            }

            $validator = Validator::make($request->all(), [
                'fname' => 'required|string|max:80',
                'lname' => 'required|string|max:80',
                'email' => 'required|email|max:255',
                'mobile' => 'required|digits_between:7,15',
                'subject' => 'required|string|max:200',
                'message' => 'required|string|max:2000',
            ]);
            if ($validator->fails()) {
                return response('wrong', 422);
            }

            $fullName = ucwords(strtolower(strip_tags(trim($request->fname)))) . ' ' . ucwords(strtolower(strip_tags(trim($request->lname))));
            $email = strtolower(trim($request->email));
            $mobile = trim($request->mobile);
            $subject = strip_tags(trim($request->subject));
            $userMessage = strip_tags(trim($request->message));

            $lastOrder = Contact::orderBy('contact_order', 'DESC')->first();
            Contact::create([
                'contact_name' => $fullName,
                'contact_email' => $email,
                'contact_country' => strip_tags((string) $request->country),
                'contact_prefix' => strip_tags((string) $request->prefix),
                'contact_mobile' => $mobile,
                'contact_subject' => $subject,
                'contact_message' => $userMessage,
                'contact_ip' => $request->ip(),
                'contact_order' => (!empty($lastOrder)) ? $lastOrder->contact_order + 1 : 1,
                'contact_status' => '1',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $escapedName = e($fullName);
            $escapedEmail = e($email);
            $escapedMobile = e($mobile);
            $escapedSubject = e($subject);
            $escapedMsg = nl2br(e($userMessage));

            $fromName = 'Yanzzo';
            $subjectUser = 'Thank You for reaching out: Yanzzo is here to help !';
            $subjectAdmin = 'New Inquiry from Yanzzo By ' . $fullName;

            $messageHeaderUser =
                "<tr>
                        <td style='font-size:15px'>Hello {$escapedName},</td>
                    </tr>
                    <tr>
                        <td style='font-size:15px'>Thank you for reaching out to us.<br>We appreciate your interest in Yanzzo. Our team is currently reviewing your inquiry and we will get back to you shortly.<br>If you have any urgent questions or concerns, feel free to contact us directly at <a href='tel:919509914499'>+91 950 991 4499</a>.</td>
                    </tr><br>";

            $messageHeaderAdmin =
                "<tr>
                        <td style='font-size:15px'>Dear Administrator,</td>
                    </tr>
                    <tr>
                        <td style='font-size:15px'>{$escapedName} submitted contact form from website.</td>
                    </tr>
                    <tr>
                        <td style='font-size:15px'>Details are below</td>
                    </tr><br>";

            $message =
                "<tr>
                        <td style=\"font-size:15px; background:#dbeef4;\">
                            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                            <tr>
                                <td width=\"150\"><strong>Full Name: </strong></td>
                                <td align=\"left\" valign=\"top\">{$escapedName}</td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style=\"font-size:15px;\">
                            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                            <tr>
                                <td width=\"150\"><strong>Mobile: </strong></td>
                                <td align=\"left\" valign=\"top\">{$escapedMobile}</td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style=\"font-size:15px; background:#dbeef4;\">
                            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                            <tr>
                                <td width=\"150\"><strong>Email: </strong></td>
                                <td align=\"left\" valign=\"top\">{$escapedEmail}</td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style=\"font-size:15px;\">
                            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                            <tr>
                                <td width=\"150\"><strong>Subject: </strong></td>
                                <td align=\"left\" valign=\"top\">{$escapedSubject}</td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style=\"font-size:15px; background:#dbeef4;\">
                            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                            <tr>
                                <td width=\"150\"><strong>Message: </strong></td>
                                <td align=\"left\" valign=\"top\">{$escapedMsg}</td>
                            </tr>
                            </table>
                        </td>
                    </tr>";

            $messageFooterUser =
                "<br><tr>
                        <td style='font-size:15px'>Thank you,</td>
                    </tr>
                    <tr>
                        <td style='font-size:15px'>Yanzzo Team.</td>
                    </tr>";
            $messageFooterAdmin =
                "<br><br><tr>
                        <td style='font-size:15px'>Thank you,</td>
                    </tr>
                    <tr>
                        <td style='font-size:15px'>Yanzzo Team.</td>
                    </tr>";

            $fromEmail = defined('FROM_EMAIL') ? FROM_EMAIL : (config('mail.from.address') ?: 'no-reply@yanzzo.com');
            $this->sendMail($fromEmail, $email, $fromName, $fullName, $subjectUser, $messageHeaderUser . $message . $messageFooterUser);

            if (defined('ADMIN_EMAIL') && ADMIN_EMAIL != '') {
                $this->sendMail($fromEmail, ADMIN_EMAIL, $fromName, '', $subjectAdmin, $messageHeaderAdmin . $message . $messageFooterAdmin);
            }
            return 'success';
        } catch (\Exception $e) {
            Log::error('Contact Form Error: ', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response('wrong', 500);
        }
    }

    public function blog(Request $request)
    {
        try {
            //print_r($request->all()); die;
            //Start Pagination
            $pageno = max(1, (int) $request->input('page', 1));
            $limit = 9;
            $start = ($pageno - 1) * $limit;
            $pagecount = $limit * $pageno;
            //End Pagination

            $bcategoryNameArray = [];
            $pagesDetail = Pages::firstWhere('page_id', 4);
            if (!$pagesDetail) {
                abort(404);
            }
            $bcategoryDetail = Bcategory::where('bcategory_status', '1')
                ->orderBy('bcategory_order')
                ->get(['bcategory_id', 'bcategory_title', 'bcategory_slug'])
                ->toArray();
            for ($b = 0; $b < count($bcategoryDetail); $b++) {
                $bcategoryNameArray[$bcategoryDetail[$b]['bcategory_id']] = $bcategoryDetail[$b]['bcategory_title'];
            }

            $bcategorySlug = trim((string) $request->input('category', ''));
            $selectedCatId = null;
            if ($bcategorySlug !== '') {
                $selectedCatId = Bcategory::where('bcategory_slug', $bcategorySlug)
                    ->where('bcategory_status', '1')
                    ->value('bcategory_id');
            }

            $blogQuery = Blog::where('blog_status', '1')
                ->when($selectedCatId, function ($q) use ($selectedCatId) {
                    $q->where('bcategory_id', $selectedCatId);
                });

            // Load paginated blog cards for AJAX "Load More"
            if ($request->input('act') === 'load_blog') {
                $blogDetail = (clone $blogQuery)->orderBy('blog_order', 'DESC')->skip($start)->take($limit)->get()->toArray();
                $html = '';
                foreach ($blogDetail as $post) {
                    $postUrl = e(url('/' . $pagesDetail->page_slug . '/' . $post['blog_slug']));
                    $postTitle = e($post['blog_title']);
                    $postDate = e(date('d M, Y', strtotime($post['blog_date'])));
                    $postCat = e($bcategoryNameArray[$post['bcategory_id']] ?? 'Guide');
                    $postShort = e(\Illuminate\Support\Str::limit(strip_tags((string) ($post['blog_short_desc'] ?? '')), 110, '...'));
                    $imgHtml = '';
                    if (!empty($post['blog_image']) && is_file(public_path('/uploads/blog/' . $post['blog_image']))) {
                        $imgSrc = e(asset('/uploads/blog/' . $post['blog_image']));
                        $imgHtml = '<a href="' . $postUrl . '"><img src="' . $imgSrc . '" class="img-fluid" alt="' . $postTitle . '" loading="lazy"></a>';
                    }
                    $html .= '<div class="col-12 col-sm-12 col-md-6 col-lg-4 mb-4 d-flex">'
                        . '<div class="featured-venues-item w-100"><div class="listing-item h-100 d-flex flex-column">'
                        . '<div class="listing-img">' . $imgHtml . '</div>'
                        . '<div class="listing-content news-content d-flex flex-column flex-grow-1">'
                        . '<div class="listing-venue-owner d-flex justify-content-between align-items-center gap-2 mb-3">'
                        . '<span class="badge rounded-pill" style="background: rgba(13,110,122,0.1); color: #0d6e7a; font-weight: 600; padding: 7px 14px; font-size: 12px; line-height: 1.2;">' . $postCat . '</span>'
                        . '<div class="text-muted text-nowrap" style="font-size: 13px; display: inline-flex; align-items: center;"><i class="feather-calendar" style="margin-right: 6px;"></i>' . $postDate . '</div>'
                        . '</div>'
                        . '<h3 class="listing-title blog-title"><a href="' . $postUrl . '">' . $postTitle . '</a></h3>'
                        . '<p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.5;">' . $postShort . '</p>'
                        . '<div class="listing-button read-new text-center mt-auto"><a href="' . $postUrl . '"><span>Read Article</span></a></div>'
                        . '</div></div></div></div>';
                }
                return response($html);
            } else {
                $bcategoryName = '';
                $blogDetail = (clone $blogQuery)->orderBy('blog_order', 'DESC')->skip($start)->take($limit)->get()->toArray();
                $rows = (clone $blogQuery)->count();

                return view('blog')->with([
                    'pagesDetail' => $pagesDetail,
                    'bcategoryName' => $bcategoryName,
                    'bcategoryNameArray' => $bcategoryNameArray,
                    'bcategoryDetail' => $bcategoryDetail,
                    'bcategorySlug' => $bcategorySlug,
                    'blogDetail' => $blogDetail,
                    'pagecount' => $pagecount,
                    'rows' => $rows,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Blog page error: ' . $e->getMessage());
            abort(404);
        }
    }

    public function blogDetail($slug)
    {
        $bcategoryNameArray = $totalBlogArray = [];
        $pagesDetail = Pages::firstWhere('page_id', 4);
        if (!$pagesDetail) {
            abort(404);
        }
        $bcategoryDetail = Bcategory::get(['bcategory_id', 'bcategory_title', 'bcategory_slug'])->toArray();
        for ($b = 0; $b < count($bcategoryDetail); $b++) {
            $bcategoryNameArray[$bcategoryDetail[$b]['bcategory_id']] = $bcategoryDetail[$b]['bcategory_title'];
        }

        $totalBlog = Blog::select('bcategory.bcategory_id', DB::raw('COUNT(blog.blog_id) AS total_blog'))
            ->join('bcategory', 'blog.bcategory_id', 'bcategory.bcategory_id')
            ->groupBy('bcategory.bcategory_id')->get()->toArray();
        for ($t = 0; $t < count($totalBlog); $t++) {
            $totalBlogArray[$totalBlog[$t]['bcategory_id']] = $totalBlog[$t]['total_blog'];
        }

        $blogDetail = Blog::where('blog_slug', trim($slug))->where('blog_status', '1')->first();
        if (!$blogDetail) {
            abort(404);
        }
        $popularDetail = Blog::where(['blog_status' => '1', 'blog_popular_status' => '1'])->orderBy('blog_order', 'DESC')->take(6)->get(['blog_title', 'blog_slug'])->toArray();
        $recentDetail = Blog::where('blog_status', '1')->where('blog_id', '<>', $blogDetail->blog_id)->orderBy('blog_order', 'DESC')->take(3)->get(['blog_title', 'blog_slug', 'blog_image'])->toArray();
        return view('blogdetail')->with([
            'pagesDetail' => $pagesDetail,
            'bcategoryNameArray' => $bcategoryNameArray,
            'totalBlogArray' => $totalBlogArray,
            'bcategoryDetail' => $bcategoryDetail,
            'blogDetail' => $blogDetail,
            'popularDetail' => $popularDetail,
            'recentDetail' => $recentDetail,
        ]);
    }

    public function product(Request $request)
    {
        try {
            $pagesDetail = Pages::firstWhere('page_id', 3);
            if (!$pagesDetail) {
                return redirect('/404');
            }

            // Get selected slugs from URL
            $categorySlug = $request->category;
            $subcategorySlug = $request->subcategory;
            $categoryId = null;
            $subcategoryId = null;

            // Fetch active products with pagination
            $query = Product::with(['pimages', 'city', 'state'])->where('product_status', '1');

            // Apply category filter if slug exists
            if (!empty($categorySlug)) {
                $categoryId = Category::where('category_slug', trim($categorySlug))->value('category_id');
                if (!$categoryId) {
                    abort(404);
                }
                $query->where('category_id', $categoryId);
            }
            if (!empty($subcategorySlug)) {
                $subcategoryId = Category::where('category_slug', trim($subcategorySlug))->value('category_id');
                if (!$subcategoryId) {
                    abort(404);
                }
                $query->where('subcategory_id', $subcategoryId);
            }

            // Shared keyword search closure reused across catalog & faceted location counts
            $keyword = $request->q;
            $applyKeywordFilter = function ($q, bool $includeLocation = false) use ($keyword) {
                $q->where(function ($sub) use ($keyword, $includeLocation) {
                    $sub->where('product_title', 'like', '%' . $keyword . '%')
                        ->orWhere('product_model', 'like', '%' . $keyword . '%')
                        ->orWhere('product_short_desc', 'like', '%' . $keyword . '%')
                        ->orWhere('product_desc', 'like', '%' . $keyword . '%')
                        ->orWhere('product_meta_keyword', 'like', '%' . $keyword . '%')
                        ->orWhereHas('category', function ($q4) use ($keyword) {
                            $q4->where('category_title', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('subCategory', function ($q5) use ($keyword) {
                            $q5->where('category_title', 'like', '%' . $keyword . '%');
                        });
                    if ($includeLocation) {
                        $sub->orWhereHas('city', function ($q2) use ($keyword) {
                            $q2->where('city_name', 'like', '%' . $keyword . '%');
                        })
                        ->orWhereHas('state', function ($q3) use ($keyword) {
                            $q3->where('state_name', 'like', '%' . $keyword . '%');
                        });
                    }
                });
            };

            if (!empty($keyword)) {
                $applyKeywordFilter($query, true);
            }

            // Apply state filter if location exists in query
            $locationId = $request->location;
            if (!empty($locationId)) {
                $locations = is_array($locationId) ? $locationId : explode(',', $locationId);
                $query->whereIn('state_id', $locations);
            }

            // Apply city filter if city exists in query
            $cityId = $request->city;
            if (!empty($cityId)) {
                $query->where('city_id', $cityId);
            }

            // Sorting Logic
            $sortBy = $request->sort ?? 'newest';
            if ($sortBy == 'price-low') {
                $query->orderBy('product_price', 'ASC');
            } elseif ($sortBy == 'price-high') {
                $query->orderBy('product_price', 'DESC');
            } else {
                $query->orderBy('product_id', 'DESC');
            }

            $productDetail = $query->paginate(9);

            // Ensure pagination links maintain params
            $productDetail->appends(array_filter([
                'category' => $categorySlug,
                'subcategory' => $subcategorySlug,
                'location' => $locationId,
                'city' => $cityId,
                'sort' => $sortBy,
                'q' => $keyword,
            ]));

            $categoryDetail = Category::where('category_parent', 0)
                ->where('category_status', '1')
                ->with([
                    'subCategory' => function ($q) {
                        $q->where('category_status', '1')
                            ->withCount([
                                'product' => function ($q2) {
                                    $q2->where('product_status', '1');
                                }
                            ])
                            ->having('product_count', '>', 0)
                            ->orderBy('category_order');
                    }
                ])
                ->orderBy('category_order')
                ->get();

            $scopeFacetQuery = function ($q) use ($categoryId, $subcategoryId, $keyword, $applyKeywordFilter) {
                $q->where('product_status', '1');
                if (!empty($categoryId)) {
                    $q->where('category_id', $categoryId);
                }
                if (!empty($subcategoryId)) {
                    $q->where('subcategory_id', $subcategoryId);
                }
                if (!empty($keyword)) {
                    $applyKeywordFilter($q, false);
                }
            };

            $stateDetail = State::where('state_status', '1')
                ->withCount(['product' => $scopeFacetQuery])
                ->having('product_count', '>', 0)
                ->with([
                    'cities' => function ($q) use ($scopeFacetQuery) {
                        $q->where('city_status', '1')
                            ->withCount(['product' => $scopeFacetQuery])
                            ->having('product_count', '>', 0)
                            ->orderBy('city_name');
                    }
                ])
                ->orderBy('state_name')
                ->get();

            return view('product', compact(
                'pagesDetail',
                'productDetail',
                'categoryDetail',
                'categorySlug',
                'subcategorySlug',
                'stateDetail',
                'locationId',
                'cityId',
                'sortBy'
            ));
        } catch (\Exception $e) {
            Log::error('Machines page error: ' . $e->getMessage());
            return redirect('/404');
        }
    }

    public function productDetail($slug)
    {
        try {
            $pagesDetail = Pages::firstWhere('page_id', 3);
            if (!$pagesDetail) {
                return redirect('/404');
            }

            $productDetail = Product::with(['category', 'subCategory', 'customer', 'pimages', 'city'])
                ->where('product_slug', trim($slug))
                ->where('product_status', '1')
                ->first();
            if (!$productDetail) {
                abort(404);
            }

            // Increment product view count
            $productDetail->increment('product_view');

            // Avoid costly ORDER BY RAND() table scan; shuffle recent matching items in PHP
            $similarDetail = Product::with(['pimages', 'city'])->where('product_status', '1')
                ->where('product_id', '<>', $productDetail->product_id)
                ->where('category_id', $productDetail->category_id)
                ->when($productDetail->subcategory_id, function ($query) use ($productDetail) {
                    $query->where('subcategory_id', $productDetail->subcategory_id);
                })
                ->orderBy('product_id', 'DESC')
                ->take(9)
                ->get()
                ->shuffle()
                ->take(3)
                ->values();

            $isFavourite = false;
            if (Session::has('customer_id')) {
                $isFavourite = Favourite::where('customer_id', Session::get('customer_id'))
                    ->where('product_id', $productDetail->product_id)
                    ->exists();
            }

            return view('productDetail')->with([
                'pagesDetail' => $pagesDetail,
                'productDetail' => $productDetail,
                'similarDetail' => $similarDetail,
                'isFavourite' => $isFavourite
            ]);
        } catch (\Exception $e) {
            Log::error('Machines page error: ' . $e->getMessage());
            return redirect('/404');
        }
    }

    public function searchSuggestions(Request $request)
    {
        $keyword = trim($request->get('q', ''));
        if (empty($keyword) || strlen($keyword) < 3) {
            return response()->json([]);
        }

        $suggestions = [];

        // Products
        $products = Product::where('product_status', '1')
            ->where('product_title', 'like', '%' . $keyword . '%')
            ->select('product_title as text')
            ->limit(5)
            ->get();

        foreach ($products as $item) {
            $suggestions[] = [
                'type' => 'Product',
                'text' => $item->text,
            ];
        }

        // Categories
        $categories = Category::where('category_status', '1')
            ->where('category_parent', 0)
            ->where('category_title', 'like', '%' . $keyword . '%')
            ->select('category_title as text')
            ->limit(5)
            ->get();

        foreach ($categories as $item) {
            $suggestions[] = [
                'type' => 'Category',
                'text' => $item->text,
            ];
        }

        // Subcategories
        $subcategories = Category::where('category_status', '1')
            ->where('category_parent', '>', 0)
            ->where('category_title', 'like', '%' . $keyword . '%')
            ->select('category_title as text')
            ->limit(3)
            ->get();

        foreach ($subcategories as $item) {
            $suggestions[] = [
                'type' => 'Subcategory',
                'text' => $item->text,
            ];
        }

        // Return maximum 5 suggestions total
        return response()->json(array_slice($suggestions, 0, 5));
    }

    public function sendMail($fromEmail = '', $toEmail = '', $fromName = '', $toName = '', $subject = '', $message = '', $isAttachment = 0, $fileName = '')
    {
        $mail = new PHPMailer(true);
        try {
            $mail->AddAddress($toEmail, $toName);
            $mail->SetFrom($fromEmail, $fromName);
            $mail->Subject = $subject;
            $mail->AltBody = 'To view the message, please use an HTML compatible email viewer!'; // optional - MsgHTML will create an alternate automatically
            if ($isAttachment > 0 && $fileName != "") {
                $mail->AddAttachment('/home/pvja0pu1hp5k/public_html/public/uploads/career/' . $fileName);
            }
            $mail->MsgHTML($message);
            $mail->Send();
            //print_r($mail); die;
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function error404()
    {
        return response()->view('errors.404', [], 404);
    }

    public static function postMethod($url, $postFields)
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/x-www-form-urlencoded',
                'X-Api-Key: ' . config('services.sms.api_key', ''),
            ));
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
            $response = curl_exec($ch);
            curl_close($ch);

            return $response;
        } catch (\Exception $e) {
            Log::warning('postMethod error: ' . $e->getMessage());
            return null;
        }
    }
}
