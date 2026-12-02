@php
    $pSlug = is_array($product) ? ($product['product_slug'] ?? '') : ($product->product_slug ?? '');
    $pTitle = is_array($product) ? ($product['product_title'] ?? '') : ($product->product_title ?? '');
    $pSold = is_array($product) ? ($product['product_is_sold'] ?? '0') : ($product->product_is_sold ?? '0');
    $pModel = is_array($product) ? ($product['product_model'] ?? 'N/A') : ($product->product_model ?? 'N/A');
    $pShort = is_array($product) ? ($product['product_short_desc'] ?? '') : ($product->product_short_desc ?? '');
    $pPrice = is_array($product) ? ($product['product_price'] ?? 0) : ($product->product_price ?? 0);

    if (is_array($product)) {
        $pImages = $product['pimages'] ?? [];
        $firstImg = (is_array($pImages) && count($pImages) > 0) ? ($pImages[0]['pimage_image'] ?? '') : '';
        $cityName = $product['city']['city_name'] ?? 'N/A';
    } else {
        $firstImg = ($product->pimages && $product->pimages->count() > 0) ? ($product->pimages[0]->pimage_image ?? '') : '';
        $cityName = $product->city->city_name ?? 'N/A';
    }

    $imgUrl = ($firstImg !== '') ? asset('uploads/product/' . $firstImg) : asset('image/product-img.jpg');
    $isLoggedCustomer = session()->has('customer_id') && (int) session('customer_id') > 0;
@endphp

<div class="featured-venues-item h-100 w-100" style="padding: 5px;">
    <div class="listing-item listing-item-grid h-100 mb-0 d-flex flex-column" style="background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 24px rgba(0,0,0,0.08); transition: 0.3s; border: 1px solid #f0f0f0;">
        <div class="listing-img" style="position: relative; height: 200px; overflow: hidden;">
            @if($pSold == '1')
                <div class="fav-item-ls" style="position: absolute; top: 10px; right: 10px; z-index: 2;">
                    <span class="badge bg-danger text-white px-3 py-2" style="font-weight: 700; text-transform: uppercase; border-radius: 6px;">SOLD OUT</span>
                </div>
            @endif
            <a href="{{ url('machines/' . $pSlug) }}" class="h-100 w-100 d-block">
                <img src="{{ $imgUrl }}" class="img-fluid h-100 w-100 object-fit-cover" alt="{{ $pTitle }}" loading="lazy">
            </a>
        </div>
        <div class="listing-content d-flex flex-column flex-grow-1" style="padding: 20px;">
            <h3 class="listing-title mb-3" style="font-size: 17px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6em;">
                <a href="{{ url('machines/' . $pSlug) }}">{{ $pTitle }}</a>
            </h3>
            <div class="listing-details-group d-flex justify-content-between align-items-center gap-2 mb-3">
                <div class="white-bg d-flex align-items-center review shadow-sm py-1 px-2 border rounded flex-shrink-0">
                    <span class="dark-yellow-bg d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 22px; font-size: 11px; border-radius: 4px;">
                        Year
                    </span>
                    <span class="text-dark fw-bold" style="font-size: 12px;">{{ $pModel ?: 'N/A' }}</span>
                </div>
                <div class="white-bg d-flex align-items-center review shadow-sm py-1 px-2 border rounded" style="min-width: 0; max-width: 58%;">
                    <span class="dark-yellow-bg d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 25px; height: 22px; font-size: 11px; border-radius: 4px;">
                        <i class="feather-map-pin"></i>
                    </span>
                    <span class="text-dark fw-bold text-truncate" style="font-size: 12px;" title="{{ $cityName }}">{{ $cityName }}</span>
                </div>
            </div>
            <div class="listing-details-group coach-btn mb-3 flex-grow-1">
                <p class="mb-0 small text-muted" style="line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.9em;">
                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $pShort), 95, '...') }}
                </p>
            </div>
            <div class="avalbity-review mt-auto">
                <ul class="d-block w-100">
                    <li class="w-100 mb-2">
                        <div class="avalibity-datecontent px-3 py-2 border border-primary rounded bg-light text-center">
                            @if($isLoggedCustomer)
                                <h5 class="mb-0 fw-bold text-primary text-nowrap"><i class="fa-solid fa-indian-rupee-sign"></i> {{ \App\Helpers\FormatHelper::formatIndianPrice($pPrice) }}/-</h5>
                            @else
                                <h5 class="mb-0 fw-bold text-primary text-nowrap"><i class="fa-solid fa-indian-rupee-sign"></i> XXXXX/-</h5>
                            @endif
                        </div>
                    </li>
                    <li class="w-100">
                        <a href="{{ url('machines/' . $pSlug) }}" class="btn btn-primary w-100 btn-sm py-2 text-nowrap"><i class="feather-eye me-2"></i>View details</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
