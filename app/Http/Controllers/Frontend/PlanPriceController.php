<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Plan;
use App\Models\PlanRequest;

class PlanPriceController extends Controller
{
    public function index(){
        $plans = Plan::where('status', 1)->with('items')->orderBy('price', 'asc')->get();
        foreach($plans as $plan){
            $discountPrice = ($plan->price / 100) * $plan->discount;
            $plan->price = $plan->price - $discountPrice;
            foreach($plan->items as $item){
                $item->sub_title = str_replace(['/*', '*/'],'',$item->sub_title);
            }
        }
        return view('frontend.pricing.index', compact('plans'));
    }

    public function getPricing(Request $request){
        $plans = Plan::where('status', 1)->with('items')->orderBy('price', 'asc')->get();
        foreach($plans as $plan){
            $discountPrice = ($plan->price / 100) * $plan->discount;
            $plan->new_price = getExchangeRateToPrice(getSetting('currency')->value, $request->selected_currency, (float)($plan->price - $discountPrice));
            foreach($plan->items as $item){
                if (preg_match('#/\*(.*?)\*/#', $item->sub_title, $matches)) {
                    $new_price = getExchangeRateToPrice(getSetting('currency')->value, $request->selected_currency, (float)$matches[1]);
                    $item->new_sub_title = str_replace($matches[0], $new_price, $item->sub_title);
                    $item->new_sub_title = $this->changeCurrencyInText($request, $item->new_sub_title);
                }

                if($item->new_sub_title == null){
                    if (preg_match('/' . getSetting('currency')->value . '/', $item->sub_title, $matches)) {
                        $item->new_sub_title = $this->changeCurrencyInText($request, $item->sub_title);
                    }
                }

            }
        }
        return response()->json($plans, 200);
    }

    public function changeCurrencyInText($request, $text){
        return str_replace(getSetting('currency')->value, $request->selected_currency, $text);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'phone'          => 'nullable|string|max:20',
            'business_name'  => 'nullable|string|max:255',
            'linkedin'       => 'nullable|url|max:255',
            'webside_url'    => 'nullable|url|max:255',
            'message'        => 'nullable|string',
            'plan_title'     => 'required'
        ]);
        // Insert into database
        PlanRequest::create($validated);

        return redirect()->back()->with('info', 'Your Plan Request has been submitted!');
    }
}
