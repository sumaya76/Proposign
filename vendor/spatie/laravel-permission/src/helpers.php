<?php

use App\Models\AdminRequest;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

use App\Models\Page;
use App\Models\Plan;
use App\Models\Category;
use App\Models\UserPlan;
use Illuminate\Http\UploadedFile;

// --------------------------------------- Dashboard Counters
if (! function_exists('dashboardCounters')) {
    function dashboardCounters()
    {
        $userId = auth()->id();

        return [
            (object)[
                'title' => ($count = \App\Models\Client::where("user_id", $userId)->where('status', 0)->count()) > 1 ? 'Clients' : 'Client',
                'count' => $count,
                'url'   => route('users.clients'),
                'icon'  => 'fa-users',
                'color' => 'primary',
            ],
            (object)[
                'title' => ($count = \App\Models\Proposal::where("user_id", $userId)->count()) > 1 ? 'Total Proposals' : 'Total Proposal',
                'count' => $count,
                'url'   => route('users.proposal.send'),
                'icon'  => 'fa-clipboard-list',
                'color' => 'success',
            ],
            (object)[
                'title' => ($count = \App\Models\Team::where("user_id", $userId)->where('status', 0)->count()) > 1 ? 'Total Teams' : 'Total Team',
                'count' => $count,
                'url'   => route('users.teams'),
                'icon'  => 'fa-users',
                'color' => 'info',
            ],
            (object)[
                'title' => ($count = Category::where('is_active', 1)->where('user_id', $userId)->withCount('category_proposals')->get()->sum('category_proposals_count')) > 1 ? 'Total Templates' : 'Total Template',
                'count' => $count,
                'url'   => route('users.template', 'my'),
                'icon'  => 'fa-grid-2',
                'color' => 'secondary',
            ],
            (object)[
                'title' => 'Proposal Inbox',
                'count' => getProposalCount('inbox'),
                'url'   => route('users.proposals.inbox'),
                'icon'  => 'fa-inbox-in',
                'color' => 'warning',
            ],
            (object)[
                'title' => 'Proposal Send',
                'count' => getProposalCount('send'),
                'url'   => route('users.proposals.send'),
                'icon'  => 'fa-inbox-out',
                'color' => 'danger',
            ]
        ];
    }
}
// --------------------------------------- Plan Functions Start
if (! function_exists('plans')) {
    function plans()
    {
        $plans = Plan::where('status', 1)->with('items')->orderBy('price', 'asc')->get();
        foreach ($plans as $plan) {
            $discountPrice = ($plan->price / 100) * $plan->discount;
            $plan->price = $plan->price - $discountPrice;
            foreach ($plan->items as $item) {
                $item->sub_title = str_replace(['/*', '*/'], '', $item->sub_title);
            }
        }
        return $plans;
    }
}

if (! function_exists('planInformation')) {
    function planInformation()
    {
        $user = auth()->user();
        $userPlan = $user->user_plans->where('status', 1)->first();
        $createDate = Carbon::parse($userPlan->created_at);
        $endDate = Carbon::parse($userPlan->end_at);
        $nowDate = Carbon::now();
        $pricingModel = 'data-toggle="modal" data-target="#pricingModal"';
        if ($nowDate->lt($endDate)) {
            $diffInDays = $nowDate->diffInDays($endDate);
            $diffInHours = $nowDate->diffInHours($endDate);
            $remaining = $diffInDays > 0 ? ($diffInDays < 11 ? 'Remaining ' . $diffInDays . ($diffInDays > 1 ? ' days' : ' day') : '') : ('Remaining ' . $diffInHours . ($diffInHours > 1 ? ' hours' : ' hour'));
            $colorClass = getSetting('default_plan')->value ==  $userPlan->plan_id ? 'warning' : 'success';
            $upgradeButton = getSetting('default_plan')->value ==  $userPlan->plan_id ? ' <button class="btn btn-sm btn-' . $colorClass . '" ' . $pricingModel . '>Upgrade Plan</button> ' : ' <button class="btn btn-sm btn-' . $colorClass . '" ' . $pricingModel . '>Change Plan</button> ';
            $html = '<div class="alert alert-' . $colorClass . ' m-0 py-2" role="alert">You are on the <strong>' . $userPlan->plan->title . '</strong> plan. ' . $remaining . $upgradeButton . '</div>';
        } else {
            $html = '<li class="nav-item dropdown no-arrow">' .
                '    <button class="btn btn-sm btn-secondary" ' . $pricingModel . '>' .
                '        <i class="fa-solid fa-messages-question pr-1"></i> Buy Plan' .
                '    </button>' .
                '</li>';
        }
        return $html;
    }
}

if (! function_exists('checkClintLimit')) {
    function checkClintLimit()
    {
        $user = auth()->user();
        $userPlan = $user->user_plans->where('status', 1)->first();
        $plan_clients  = App\Models\Client::where('user_id', auth()->user()->id)->whereBetween('created_at', [$userPlan->created_at, $userPlan->end_at])->get();
        // return $userPlan->plan->max_client."<".$plan_clients->count();
        if ($userPlan->plan->max_client > $plan_clients->count()) {
            return true;
        } else {
            return false;
        }
    }
}

if (! function_exists('checkProposalLimit')) {
    function checkProposalLimit()
    {
        $user = auth()->user();
        $userPlan = $user->user_plans->where('status', 1)->first();
        $plan_proposals  = App\Models\Proposal::where('user_id', auth()->user()->id)->whereBetween('created_at', [$userPlan->created_at, $userPlan->end_at])->get();
        // return $userPlan->plan->max_proposal."<".$plan_proposals->count();
        if ($userPlan->plan->max_proposal > $plan_proposals->count()) {
            return true;
        } else {
            return false;
        }
    }
}

if (! function_exists('assignPlan')) {
    function assignPlan($user_id, $plan_id)
    {
        $oldPlan = UserPlan::where('user_id', $user_id)->where('status', 1)->first();
        if ($oldPlan) {
            UserPlan::where('user_id', $user_id)->update(['status' => 0]);
        }
        $newPlan = new UserPlan();
        $newPlan->user_id = $user_id;
        $newPlan->plan_id = $plan_id;
        $newPlan->status = 1;
        $plan = Plan::where('id', $plan_id)->first();
        $nowDate = Carbon::now();
        if ($plan->validation == 1) {
            // Add 1 month
            $planDuration = $nowDate->copy()->addMonth();
        } else {
            // Add 1 year
            $planDuration = $nowDate->copy()->addYear();
        }
        $newPlan->end_at = $planDuration;
        return $newPlan->save();
    }
}

if (! function_exists('getExchangeRateToPrice')) {
    function getExchangeRateToPrice($from, $to, $base_price)
    {
        $from_code = getCurrencyCodeBySymbol($from);
        $to_code = getCurrencyCodeBySymbol($to);

        $req_url = 'https://v6.exchangerate-api.com/v6/' . env('EXCHANGE_API_KEY') . '/latest/' . $from_code;
        $response_json = @file_get_contents($req_url);

        if ($response_json !== false) {
            try {
                $response = json_decode($response_json);
                if ($response->result === 'success') {
                    $rate = $response->conversion_rates->{$to_code} ?? null;
                    return $rate ? round($base_price * $rate, 2) : null;
                }
            } catch (\Exception $e) {
                \Log::error('Exchange rate decode error: ' . $e->getMessage());
            }
        }

        return null;
    }
}

if (! function_exists('getCurrencyCodeBySymbol')) {
    function getCurrencyCodeBySymbol($symbol)
    {
        $currencyJson = file_get_contents(public_path('storage/currency.json'));
        $currencyObject = json_decode($currencyJson);

        foreach ($currencyObject as $code => $data) {
            if (isset($data->symbol) && $data->symbol === $symbol) {
                return $code;
            }
        }
        return null;
    }
}

if (! function_exists('getCurrencySymbolByCode')) {
    function getCurrencySymbolByCode($code)
    {
        $currencyJson = file_get_contents(public_path('storage/currency.json'));
        $currencyObject = json_decode($currencyJson);

        return $currencyObject->$code->symbol ?? null;
    }
}

if (!function_exists('priceWithCurrency')) {
    function priceWithCurrency($price, $currency = null)
    {
        $currency = $currency ?? getSetting('currency')->value;
        $priceToNumber = number_format($price, 2);
        if (getSetting('currency_position')->value == 'left') {
            $addCurrency = $currency . ' ' . $priceToNumber;
        } else {
            $addCurrency = $priceToNumber . ' ' . $currency;
        }
        return $addCurrency;
    }
}


// --------------------------------------- Plan Functions End

// --------------------------------------- Proposal Functions Start

if (! function_exists('getClientsForProposal')) {
    function getClientsForProposal()
    {
        try {
            $clients = App\Models\Client::where('user_id', Auth()->user()->id)
                ->where('status', 0)
                ->get();
            
            // Attempt to load userInfo relationship
            $clients->load('userInfo');
            
            // Handle deleted or missing users
            return $clients->map(function ($client) {
                if (!$client->userInfo) {
                    // Create a dummy user object for deleted users
                    $client->userInfo = (object)[
                        'id' => null,
                        'first_name' => '',
                        'last_name' => '',
                        'email' => 'N/A',
                        'phone' => 'N/A',
                        'address' => 'N/A',
                    ];
                }
                return $client;
            });
        } catch (\Exception $e) {
            \Log::error('Error in getClientsForProposal: ' . $e->getMessage());
            return collect([]); // Return empty collection on error
        }
    }
}

if (! function_exists('getProposalCount')) {
    function getProposalCount($type = '')
    {
        if ($type == 'inbox') {
            $proposals = App\Models\Proposal::where('status', '!=', 3)->where('status', 1)->where('client_id', Auth()->user()->id)->with('clientSignature')->get();
            return $proposals->count();
        } else if ($type == 'send') {
            $proposals = App\Models\Proposal::where('status', '!=', 3)->where('user_id', Auth()->user()->id)->with('clientSignature')->get();
            return $proposals->count();
        } else if ($type == 'signed') {
            // $proposals = App\Models\Proposal::where('status', 2)->where('user_id', Auth()->user()->id)->with('clientSignature')->get();
            $proposals = App\Models\Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator', 'signatures')
                ->whereHas('signatures', function ($q) {
                    $q->where('user_id', Auth()->user()->id);
                    $q->where('status', 1);
                })
                ->orderBy('id', 'desc')
                ->get();
            return $proposals->count();
        } else if ($type == 'manage') {
            $proposals = App\Models\Proposal::where('status', '!=', 3)->where('manage', 1)->with('clientSignature')->get();
            return $proposals->count();
        } else {
            $proposals = App\Models\Proposal::where('status', '!=', 3)->where('user_id', Auth()->user()->id)->orWhere('client_id', Auth()->user()->id)->with('clientSignature')->get();
            return $proposals->count();
        }
    }
}

if (! function_exists('getTeamRequestCount')) {
    function getTeamRequestCount()
    {
        $teams = App\Models\Team::where('team_user_status', '<', 2)->where('team_user_id', Auth()->user()->id)->get();
        return $teams->count();
    }
}

if (! function_exists('proposalCount')) {
    function proposalCount()
    {
        if (Auth()->user()->role_id == 3) {
            $proposals = App\Models\Proposal::where('client_id', Auth()->user()->id)->get();
        } else {
            $proposals = App\Models\Proposal::where('user_id', Auth()->user()->id)->get();
        }
        return $proposals->count();
    }
}
// --------------------------------------- Proposal Functions End

if (! function_exists('getPages')) {
    function getPages()
    {
        return Page::where('status', 1)->get();
    }
}

if (! function_exists('getPagesSlug')) {
    function getPagesSlug()
    {
        $slug = request()->route()->getName();
        $page = Page::where('slug', $slug)->where('status', 1)->first();
        if ($page) {
            return $page;
        } else {
            return null;
        }
    }
}

if (!function_exists('getPagesSlugField')) {
    function getPagesSlugField($section, $field)
    {
        $page = getPagesSlug();
        if ($page) {
            $section = getPagesSlug()->sections->where('identity', $section)->where('status', 1)->first();
            // dd($section->status);
            if ($section) {
                $field = $section->fields->where('identity', $field)->first();
                if ($field) {
                    return $field;
                } else {
                    return (object) ['value' => null];
                }
            } else {
                return (object) ['value' => null];
            }
        } else {
            return (object) ['value' => null];
        }
    }
}

if (! function_exists('getPagesSlugToSection')) {
    function getPagesSlugToSection($slug, $section, $field)
    {
        $page = Page::where('slug', $slug)->where('status', 1)->first();
        if ($page) {
            $section = $page->sections->where('identity', $section)->where('status', 1)->first();
            if ($section) {
                $field = $section->fields->where('identity', $field)->first();
                if ($field) {
                    return $field;
                } else {
                    return (object) ['value' => null];
                }
            } else {
                return (object) ['value' => null];
            }
        } else {
            return (object) ['value' => null];
        }
    }
}


if (! function_exists('getModelForGuard')) {
    /**
     * @return string|null
     */
    function getModelForGuard(string $guard)
    {
        return collect(config('auth.guards'))
            ->map(function ($guard) {
                if (! isset($guard['provider'])) {
                    return;
                }

                return config("auth.providers.{$guard['provider']}.model");
            })->get($guard);
    }
}

if (! function_exists('setPermissionsTeamId')) {
    /**
     * @param  int|string|\Illuminate\Database\Eloquent\Model  $id
     */
    function setPermissionsTeamId($id)
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId($id);
    }
}

if (! function_exists('getPermissionsTeamId')) {
    /**
     * @return int|string
     */
    function getPermissionsTeamId()
    {
        return app(\Spatie\Permission\PermissionRegistrar::class)->getPermissionsTeamId();
    }
}

if (! function_exists('getUserName')) {
    /**
     * @return int|string
     */
    function getUserName($id = null)
    {
        if ($id != null) {
            $user = App\Models\User::find($id);
            if ($user) {
                return $user->first_name . " " . $user->last_name;
            }
            return "";
        } else {
            return Auth()->user()->first_name . " " . Auth()->user()->last_name;
        }
    }
}


if (! function_exists('getAvatar')) {
    /**
     * @return int|string
     */
    function getAvatar($id = null)
    {
        if ($id != null) {
            $user = App\Models\User::find($id);
            if ($user) {
                if ($user->first_name != "" && $user->last_name != "") {
                    return "https://ui-avatars.com/api/?name=" . $user->first_name . "+" . $user->last_name;
                } else {
                    return asset('admin/img/undraw_profile.svg');
                }
            }
            return "https://ui-avatars.com/api/?name=Deleted+User&background=cccccc";
        } else {
            if (Auth()->user()->first_name != "" && Auth()->user()->last_name != "") {
                return "https://ui-avatars.com/api/?name=" . Auth()->user()->first_name . "+" . Auth()->user()->last_name . "&background=random";
            } else {
                return asset('admin/img/undraw_profile.svg');
            }
        }
    }
}

if (! function_exists('getUserAvatar')) {
    /**
     * @return int|string
     */
    function getUserAvatar($id)
    {
        $user = App\Models\User::find($id);
        if ($user) {
            if ($user->first_name != "" && $user->last_name != "") {
                return "https://ui-avatars.com/api/?name=" . $user->first_name . "+" . $user->last_name . "&background=random";
            } else {
                return asset('admin/img/undraw_profile.svg');
            }
        }
        return "https://ui-avatars.com/api/?name=Deleted+User&background=cccccc";
    }
}

if (! function_exists('getSetting')) {
    function getSetting($name)
    {
        $setting = App\Models\Setting::where('name', $name)->first();
        if ($setting) {
            return $setting;
        } else {
            return (object) ['value' => null];
        }
    }
}

if (!function_exists('settings')) {
    function settings($settingName)
    {
        $settingsRow = App\Models\Setting::where('name', $settingName)->get();
        $settings = genarateSettingsData($settingsRow);
        return $settings;
    }

    function genarateSettingsData($datas)
    {
        if ($datas->count() > 0) {
            $newData = array();
            foreach ($datas as $key => $data) {
                $newData[$data->type] = $data->value;
            }
            return (object) $newData;
        } else {
            return null;
        }
    }
}

if (! function_exists('youtubeVideoThumbnails')) {
    function youtubeVideoThumbnails($thumbnails)
    {
        if ($thumbnails->maxres != null && $thumbnails->maxres->url != null) {
            return $thumbnails->maxres->url;
        } else if ($thumbnails->standard != null && $thumbnails->standard->url != null) {
            return $thumbnails->standard->url;
        } else if ($thumbnails->high != null && $thumbnails->high->url != null) {
            return $thumbnails->high->url;
        } else if ($thumbnails->medium != null && $thumbnails->medium->url != null) {
            return $thumbnails->medium->url;
        } else {
            return $thumbnails->default->url;
        }
    }
}

if (! function_exists('clientCount')) {
    function clientCount()
    {
        return App\Models\Client::where('user_id', Auth()->user()->id)->get()->count();
    }
}

if (!function_exists('contactUsInformation')) {
    function contactUsInformation()
    {
        $contactUsInformation = ContactUsInformation::where('status', 1)->first();
        return $contactUsInformation;
    }
}


if (!function_exists('pages')) {
    function pages($pageName, $pageSection)
    {
        $pagesRow = Page::where('page_name', $pageName)->where('page_section', $pageSection)->get();
        $pages = genaratePageData($pagesRow);
        return $pages;
    }

    function genaratePageData($datas)
    {
        if ($datas->count() > 0) {
            $newData = array();
            foreach ($datas as $key => $data) {
                $newData[$data->type] = $data->value;
            }
            return (object) $newData;
        } else {
            return null;
        }
    }
}

if (!function_exists('moneyFormat')) {
    function moneyFormat($amount)
    {
        setlocale(LC_MONETARY, 'en_US');
        return number_format($amount, 2, '.', ',');
    }
}

if (!function_exists('privacyPolicy')) {
    function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicy::where('status', 1)->first();
        return $privacyPolicy;
    }
}

if (!function_exists('termsCondition')) {
    function termsCondition()
    {
        $termsCondition = Term::where('status', 1)->first();
        return $termsCondition;
    }
}

if (!function_exists('requestForVodcast')) {
    function requestForVodcast()
    {
        $getRequest = AdminRequest::where('requested_user_id', Auth()->user()->id)->first();
        if ($getRequest) {
            if ($getRequest->status == 1) {
                return '<span class="bg-warning p-1 px-2 rounded text-light mr-1"><i class="fa-solid fa-clock fa-spin-pulse"></i>&nbsp;Request Pending...</span>';
            } else if ($getRequest->status == 2) {
                return '<span class="bg-success p-1 px-2 rounded text-light mr-1"><i class="fa-sharp fa-solid fa-badge-check fa-fade"></i>&nbsp;Vodcaster</span>';
            } else if ($getRequest->status == 3) {
                return '<span class="bg-danger p-1 px-2 rounded text-light mr-1"><i class="fa-solid fa-seal-exclamation fa-fade"></i>&nbsp;Declined</span>';
            } else {
                return null;
            }
        } else {
            return null;
        }
    }
}

if (!function_exists('requestData')) {
    function requestData()
    {
        $req = AdminRequest::where('requested_user_id', Auth()->user()->id)->first();
        if ($req) {
            return $req;
        } else {
            return null;
        }
    }
}

if (!function_exists('requestPendingCount')) {
    function requestPendingCount()
    {
        return AdminRequest::where('status', 1)->get()->count();
    }
}

function getAspectRatio($fsize) // width height like "500x500"
{
    $size = explode('x', $fsize);
    $width = (int)$size[0];
    $height = (int)$size[1];
    $greatestCommonDivisor = static function ($width, $height) use (&$greatestCommonDivisor) {
        return ($width % $height) ? $greatestCommonDivisor($height, $width % $height) : $height;
    };

    $divisor = $greatestCommonDivisor($width, $height);

    return $width / $divisor . '/' . $height / $divisor;
}

function addImage($data, UploadedFile $image)
{
    return \App\Models\Image::create([
        'path' => getFileNameAfterImageUpload($image),
        'imageable_type' => get_class($data),
        'imageable_id' => $data->id,
    ]);
}

function getFileNameAfterImageUpload(UploadedFile $image)
{
    $filename = null;
    $filename = date('Ymdmhs') . uniqid() . '.' . $image->getClientOriginalExtension();
    $image->move(public_path('/uploads/document'), $filename);
    return $filename;
}