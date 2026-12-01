<?php

use App\Lib\GoogleAuthenticator;
use App\Models\Extension;
use App\Models\Frontend;
use App\Models\GeneralSetting;
use Carbon\Carbon;
use App\Lib\Captcha;
use App\Lib\ClientInfo;
use App\Lib\CurlRequest;
use App\Lib\FileManager;
use App\Models\Coupon;
use App\Notify\Notify;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;


function slug($string)
{
    return Illuminate\Support\Str::slug($string);
}

function verificationCode($length)
{
    if ($length == 0)
        return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1) . '9';
    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters = '1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function systemDetails()
{
    $system['name'] = gs()->site_name;
    $system['version'] = '2.0.0';
    $system['build_version'] = '2.0.3';
    return $system;
}

function activeTemplate($asset = false)
{
    $general = gs();
    $template = $general->active_template;
    if ($asset)
    return 'assets/presets/' . $template . '/';
    return 'presets.' . $template . '.';
}

function activeTemplateName()
{
    $general = gs();
    $template = $general->active_template;
    return $template;
}

function loadReCaptcha()
{
    return Captcha::reCaptcha();
}

function loadCustomCaptcha($width = '100%', $height = 46, $bgColor = '#003')
{
    return Captcha::customCaptcha($width, $height, $bgColor);
}

function verifyCaptcha()
{
    return Captcha::verify();
}

function loadExtension($key)
{
    return \Illuminate\Support\Facades\Cache::remember('extension_' . $key, 86400, function () use ($key) {
        $analytics = Extension::where('act', $key)->where('status', 1)->first();
        return $analytics ? $analytics->generateScript() : '';
    });
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHJKMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function getAmount($amount, $length = 2)
{
    $amount = round($amount, $length);
    return $amount + 0;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false)
{
    $separator = '';
    if ($separate) {
        $separator = ',';
    }
    $printAmount = number_format($amount, $decimal, '.', $separator);
    if ($exceptZeros) {
        $exp = explode('.', $printAmount);
        if ($exp[1] * 1 == 0) {
            $printAmount = $exp[0];
        }
    }
    return $printAmount;
}


function removeElement($array, $value)
{
    return array_diff($array, (is_array($value) ? $value : array($value)));
}

function cryptoQR($wallet)
{
    return "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=$wallet&choe=UTF-8";
}


function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}


function titleToKey($text)
{
    return strtolower(str_replace(' ', '_', $text));
}


function strLimit($title = null, $length = 10)
{
    return Str::limit($title, $length);
}


function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}


function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}


function getTemplates()
{
    $param['purchasecode'] = env("PURCHASECODE");
    $param['website'] = @$_SERVER['HTTP_HOST'] . @$_SERVER['REQUEST_URI'] . ' - ' . env("APP_URL");
    $url = 'https://license.wstacks.com/updates/templates/' . systemDetails()['name'];
    $response = CurlRequest::curlPostContent($url, $param);
    if ($response) {
        return $response;
    } else {
        return null;
    }
}


function getPageSections($arr = false)
{
    $jsonUrl = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections/builder/builder.json';
    $sections = json_decode(file_get_contents($jsonUrl), true) ?: [];

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('custom_sections')) {
            $customSections = \App\Models\CustomSection::where('status', 1)->get();
            foreach ($customSections as $cs) {
                $imgSize = match($cs->layout_type) {
                    'banner_slider' => '1920x450',
                    'promo_box'     => '800x400',
                    default         => '400x300',
                };

                $sections[$cs->key] = [
                    'builder'      => true,
                    'no_selection' => false,
                    'name'         => $cs->name . ' (Custom)',
                    'is_custom'    => true,
                    'layout_type'  => $cs->layout_type,
                    'content'      => [
                        'heading'    => 'text',
                        'subheading' => 'text',
                    ],
                    'element'      => [
                        'images' => [
                            'item_image' => [
                                'size' => $imgSize
                            ]
                        ],
                        'title'         => 'text',
                        'sale_tag'      => 'text',
                        'cashback_text' => 'text',
                        'link'          => 'text',
                        'modal'         => true,
                    ]
                ];
            }
        }
    } catch (\Throwable $e) {}

    if ($arr) {
        ksort($sections);
        return $sections;
    }

    return json_decode(json_encode($sections));
}

function getImage($image, $size = null)
{
    $clean = '';
    $normalized = ltrim(str_replace('\\', '/', (string) $image), '/');
    if (preg_match('#^assets/images/(?!_webp/)(.+)\.(png|jpe?g)$#i', $normalized, $m)) {
        $webpRel = 'assets/images/_webp/' . $m[1] . '.webp';
        if ((file_exists($webpRel) && is_file($webpRel)) || (file_exists(base_path('../' . $webpRel)) && is_file(base_path('../' . $webpRel)))) {
            return asset($webpRel) . $clean;
        }
    }
    if ((file_exists($image) && is_file($image)) || (file_exists(base_path('../' . $image)) && is_file(base_path('../' . $image)))) {
        return asset($image) . $clean;
    }
    if ($size) {
        return route('placeholder.image', $size);
    }
    return asset('assets/images/general/default.png');
}

function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true)
{
    $general = GeneralSetting::first();
    $globalShortCodes = [
        'site_name' => $general->site_name,
        'site_currency' => $general->cur_text,
        'currency_symbol' => $general->cur_sym,
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->userColumn = getColumnName($user);
    $notify->send();
}

function getColumnName($user)
{
    $array = explode("\\", get_class($user));
    return strtolower(end($array)) . '_id';
}

function getPaginate($paginate = 21)
{
    return $paginate;
}

function paginateLinks($data)
{
    return $data->appends(request()->all())->links();
}


function menuActive($routeName, $type = null, $param = null)
{
    if ($type == 3)
        $class = 'side-menu--open';
    elseif ($type == 2)
        $class = 'sidebar-submenu__open';
    else
        $class = 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value))
                return $class;
        }
    } elseif (request()->routeIs($routeName)) {
        if ($param) {
            if (request()->route(@$param[0]) == @$param[1])
                return $class;
            else
                return;
        }
        return $class;
    }
}


function fileUploader($file, $location, $size = null, $old = null, $thumb = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location;
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->upload();
    return $fileManager->filename;
}

function fileManager()
{
    return new FileManager();
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function getFileExt($key)
{
    return fileManager()->$key()->extensions;
}

function diffForHumans($date)
{
    $lang = session()->get('lang');
    Carbon::setlocale($lang);
    return Carbon::parse($date)->diffForHumans();
}


function showDateTime($date, $format = 'M Y, h:i A')
{
    $lang = session()->get('lang');
    Carbon::setlocale($lang);
    return Carbon::parse($date)->translatedFormat($format);
}


function getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false)
{
    try {
        $cacheVersion = \Illuminate\Support\Facades\Cache::get('frontend_cache_version');
        if (!$cacheVersion) {
            $cacheVersion = time();
            \Illuminate\Support\Facades\Cache::forever('frontend_cache_version', $cacheVersion);
        }
        $cacheKey = "frontend_{$cacheVersion}_{$dataKeys}_" . ($singleQuery ? '1' : '0') . '_' . ($limit ?? 'all') . '_' . ($orderById ? '1' : '0');

        return \Illuminate\Support\Facades\Cache::remember($cacheKey, 86400, function () use ($dataKeys, $singleQuery, $limit, $orderById) {
            if ($singleQuery) {
                return Frontend::where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
            } else {
                $article = Frontend::query();
                $article->when($limit != null, function ($q) use ($limit) {
                    return $q->limit($limit);
                });
                if ($orderById) {
                    return $article->where('data_keys', $dataKeys)->orderBy('id')->get();
                } else {
                    return $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
                }
            }
        });
    } catch (\Throwable $e) {
        if ($singleQuery) {
            return Frontend::where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
        } else {
            $article = Frontend::query();
            $article->when($limit != null, function ($q) use ($limit) {
                return $q->limit($limit);
            });
            if ($orderById) {
                return $article->where('data_keys', $dataKeys)->orderBy('id')->get();
            } else {
                return $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
            }
        }
    }
}




function verifyG2fa($user, $code, $secret = null)
{
    $authenticator = new GoogleAuthenticator();
    if (!$secret) {
        $secret = $user->tsc;
    }
    $oneCode = $authenticator->getCode($secret);
    $userCode = $code;
    if ($oneCode == $userCode) {
        $user->tv = 1;
        $user->save();
        return true;
    } else {
        return false;
    }
}


function urlPath($routeName, $routeParam = null)
{
    if ($routeParam == null) {
        $url = route($routeName);
    } else {
        $url = route($routeName, $routeParam);
    }
    $basePath = route('home');
    $path = str_replace($basePath, '', $url);
    return $path;
}


function showMobileNumber($number)
{
    $length = strlen($number);
    return substr_replace($number, '***', 2, $length - 4);
}

function showEmailAddress($email)
{
    $endPosition = strpos($email, '@') - 1;
    return substr_replace($email, '***', 1, $endPosition);
}


function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"] ?? request()->ip() ?? '127.0.0.1';
    //Deep detect ip
    if (filter_var(@$_SERVER['HTTP_FORWARDED'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(@$_SERVER['HTTP_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}


function appendQuery($key, $value)
{
    return request()->fullUrlWithQuery([$key => $value]);
}

function dateSort($a, $b)
{
    return strtotime($a) - strtotime($b);
}

function dateSorting($arr)
{
    usort($arr, "dateSort");
    return $arr;
}

function gs()
{
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }
    return $general;
}

function sysInfo()
{
    $system['name'] = gs()->site_name;
    $system['version'] = '10.2.0';
    $system['build_version'] = '10.3.3';
    $system['admin_version'] = '10.2.0';
    return $system;
}

function isExpired($couponId) {
    $coupon = Coupon::where('id', $couponId)->orderBy('id', 'desc')->first();

    if ($coupon && $coupon->expire_date >= now()) {
        $couponDate = Carbon::parse($coupon->expire_date)->format('d-m-Y');
        // Coupon is active
        return 'Expire at: '.$couponDate;
    } else {
        // Coupon is expired
        return '<span class="text--danger">Expired</span>';
    }
}

function appendTrackingSource($link, $user = null, $orderId = null, $options = [])
{
    if (!$user && auth()->check()) {
        $user = auth()->user();
    }
    if (empty($link)) {
        return $link;
    }

    $cleanUsername = $user ? str_replace(['-', ' '], '', $user->username) : 'guest';
    $userId = $user ? $user->id : 0;
    $trackingId = $cleanUsername . '_' . $userId;
    if ($orderId) {
        // source is strictly username_userid
    }

    // 1. Generate or retrieve unique click_id and distinct sub_id
    $clickId = $options['click_id'] ?? ('clk_' . time() . '_' . strtolower(\Illuminate\Support\Str::random(10)));
    $subId   = $options['sub_id']   ?? (str_starts_with($clickId, 'clk_') ? ('sub_' . substr($clickId, 4)) : ('sub_' . time() . '_' . strtolower(\Illuminate\Support\Str::random(10))));

    // 2. Dynamic generation based on user, campaign, and merchant
    $siteName = config('app.name', 'CouponsEfra');
    $utmSource = !empty($options['utm_source']) 
        ? $options['utm_source'] 
        : request('utm_source', ($user ? $cleanUsername : strtolower(str_replace(' ', '', $siteName))));
    
    $utmMedium = !empty($options['utm_medium']) 
        ? $options['utm_medium'] 
        : request('utm_medium', 'affiliate');

    $merchantSlug = !empty($options['merchant']) 
        ? \Illuminate\Support\Str::slug($options['merchant']) 
        : 'general_merchant';

    $campaign = !empty($options['campaign']) 
        ? \Illuminate\Support\Str::slug($options['campaign']) 
        : request('utm_campaign', request('campaign', 'deals_campaign'));

    $utmTerm = !empty($options['utm_term']) 
        ? \Illuminate\Support\Str::slug($options['utm_term']) 
        : request('utm_term', (!empty($options['title']) ? \Illuminate\Support\Str::slug($options['title']) : $merchantSlug));

    // 3. Replace placeholder tags (both raw and urlencoded)
    $macros = [
        '{publisher_id}_{source}'         => $trackingId,
        '%7Bpublisher_id%7D_%7Bsource%7D' => $trackingId,
        '{source}'                       => $trackingId,
        '%7Bsource%7D'                   => $trackingId,
        '{user_id}'                      => $userId,
        '%7Buser_id%7D'                  => $userId,
        '{order_id}'                     => $orderId ?? 0,
        '%7Border_id%7D'                 => $orderId ?? 0,
        '{click_id}'                     => $clickId,
        '%7Bclick_id%7D'                 => $clickId,
        '{irclid}'                       => $clickId,
        '%7Birclid%7D'                   => $clickId,
        '{sub1}'                         => $subId,
        '%7Bsub1%7D'                     => $subId,
        '{sub2}'                         => $orderId ?? 0,
        '%7Bsub2%7D'                     => $orderId ?? 0,
        '{p1}'                           => $clickId,
        '%7Bp1%7D'                       => $clickId,
        '{p2}'                           => $trackingId,
        '%7Bp2%7D'                       => $trackingId,
        '{p3}'                           => $orderId ?? 0,
        '{username}'                     => $cleanUsername,
        '%7Busername%7D'                 => $cleanUsername,
        '{userId}'                       => $userId,
        '%7BuserId%7D'                   => $userId,
        '{subid}'                        => $subId,
        '%7Bsubid%7D'                    => $subId,
        '{sub_id}'                       => $subId,
        '%7Bsub_id%7D'                   => $subId,
        '{aff_sub}'                      => $subId,
        '%7Baff_sub%7D'                  => $subId,
        '{sid}'                          => $subId,
        '%7Bsid%7D'                      => $subId,
        '{ascsubtag}'                    => $subId,
        '%7Bascsubtag%7D'                => $subId,
        '%7Bp3%7D'                       => $orderId ?? 0,
    ];

    foreach ($macros as $find => $replace) {
        if (strpos($link, $find) !== false) {
            $link = str_replace($find, $replace, $link);
        }
    }

    // 4. Parse URL and append required tracking parameters
    $parsedUrl = parse_url($link);
    $existingParams = [];
    if (!empty($parsedUrl['query'])) {
        parse_str($parsedUrl['query'], $existingParams);
    }

    // Target tracking params: p1, sub1, p2, sub2, click_id, irclid, utm_source, utm_medium, utm_campaign, utm_term, source
    // Along with merchant & network standards (Admitad, Cuelinks, Flipkart, Amazon, CJ, Rakuten, vCommission, ShareASale)
    $trackingParams = [
        'click_id'     => $clickId,
        'irclid'       => $clickId,
        'p1'           => $clickId,
        'sub1'         => $subId,
        'subid'        => $subId,       // Admitad, Cuelinks, EarnKaro
        'sub_id'       => $subId,       // Involve Asia, HasOffers
        'aff_sub'      => $subId,       // vCommission
        'affExtParam1' => $subId,       // Flipkart
        'ascsubtag'    => $subId,       // Amazon
        'sid'          => $subId,       // Commission Junction (CJ)
        'afftrack'     => $subId,       // ShareASale
        'u1'           => $subId,       // Rakuten / LinkShare
        'utm_source'   => $utmSource,
        'utm_medium'   => $utmMedium,
        'utm_campaign' => $campaign,
        'utm_term'     => $utmTerm,
        'source'       => $trackingId,
        'p2'           => (string) ($orderId ?? 0),
        'sub2'         => (string) ($orderId ?? 0),
        'username'     => $cleanUsername,
        'user_id'      => (string) $userId,
        'userId'       => (string) $userId,
    ];

    foreach ($trackingParams as $key => $val) {
        if (!isset($existingParams[$key])) {
            $existingParams[$key] = $val;
        }
    }

    $scheme   = isset($parsedUrl['scheme']) ? $parsedUrl['scheme'] . '://' : '';
    $host     = $parsedUrl['host'] ?? '';
    $port     = isset($parsedUrl['port']) ? ':' . $parsedUrl['port'] : '';
    $path     = $parsedUrl['path'] ?? '';
    $fragment = isset($parsedUrl['fragment']) ? '#' . $parsedUrl['fragment'] : '';
    $query    = !empty($existingParams) ? '?' . http_build_query($existingParams) : '';

    return $scheme . $host . $port . $path . $query . $fragment;
}

function formatShortNumber($num, $precision = 2) {
    $num = (float) $num;
    if ($num >= 1000000) {
        $val = round($num / 1000000, $precision);
        return ($val == floor($val) ? (int)$val : $val) . 'M';
    } elseif ($num >= 1000) {
        $val = round($num / 1000, $precision);
        return ($val == floor($val) ? (int)$val : $val) . 'K';
    }
    return floor($num) == $num ? (string)(int)$num : number_format($num, 2);
}

function convertInrToUsd($inr, $rate = 89.1) {
    if (!$inr || $inr <= 0) return '0';
    $usd = (float)$inr / $rate;
    if ($usd >= 1000) {
        return formatShortNumber($usd, 2);
    }
    return number_format($usd, 2);
}