<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Libraries\CommonFunction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Models\Order;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Stripe;
use Stripe\Checkout\Session;

use App\Mail\ClientVerifyMail;
use App\Mail\ClientAddMail;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function purchase(Request $request)
    {
        if($request->payment_option	== 1){
            return $this->paypalPayment($request);
        }else{
            return $this->stripePayment($request);
        }
    }

    public function paypalPayment(Request $request)
    {
        // return $request->all();

        // Reuse or create a new order
        if (!empty($request->order_id)) {
            $existingOrder = Order::find($request->order_id);
            if (!$existingOrder) {
                return back()->with('error', 'Invalid order ID.');
            }

            $request->merge([
                'plan_id' => $existingOrder->plan_id,
                'currency' => getCurrencySymbolByCode($existingOrder->currency)
            ]);
        }

        $plan = Plan::find($request->plan_id);
        if (!$plan) {
            return back()->with('error', 'Selected plan not found.');
        }

        $currency_code = getCurrencyCodeBySymbol($request->currency);
        $converted_price = getExchangeRateToPrice(getSetting('currency')->value, $request->currency, $plan->price);
        $discounted_price = $converted_price - ($converted_price * $plan->discount / 100);
        $plan->new_price = number_format($discounted_price, 2, '.', '');

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        $provider->setAccessToken($token);

        if(isset($request->order_id) || $request->order_id != null){
            $newOrder = Order::find($request->order_id);
        }else{
            $newOrder = new Order();
        }
        $newOrder->user_id = auth()->id();
        $newOrder->plan_id = $request->plan_id;
        $newOrder->amount = number_format($plan->new_price, 2, '.', '');
        $newOrder->currency = $currency_code;
        $newOrder->payment_status = 0;
        $newOrder->payment_method = 1;
        if($newOrder->save()){
            $encrypted = encrypt([
                'order_id' => $newOrder->id,
                'plan_id' => $request->plan_id,
                'currency' => $request->currency,
                'plan_price' => number_format($plan->new_price, 2, '.', '')
            ]);

            // Example order data
            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('users.payment.success', ['data' => $encrypted]),
                    "cancel_url" => route('users.payment.cancel', ['data' => $encrypted])
                ],
                "purchase_units" => [
                    [
                        "amount" => [
                            "currency_code" => $currency_code,
                            "value" => number_format($plan->new_price, 2, '.', ''),
                            "breakdown" => [
                                "item_total" => [
                                    "currency_code" => $currency_code,
                                    "value" => number_format($plan->new_price, 2, '.', ''),
                                ]
                            ]
                        ],
                        "items" => [
                            [
                                "name" => $plan->title,
                                "description" => $plan->description,
                                "quantity" => "1",
                                "unit_amount" => [
                                    "currency_code" => $currency_code,
                                    "value" => number_format($plan->new_price, 2, '.', '')
                                ]
                            ]
                        ]
                    ]
                ]
            ]);

            // return $response;
            if ($response && isset($response['id'])) {
                $newOrder->update(['order_id' => $response['id']]);
                foreach ($response['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        return redirect()->away($link['href']);
                    }
                }
            }

            return back()->with('error', 'Unable to initiate PayPal payment.');
        }

    }

    public function stripePayment(Request $request)
    {
        // return $request->all();
         // Reuse or create a new order
         if (!empty($request->order_id)) {
            $existingOrder = Order::find($request->order_id);
            if (!$existingOrder) {
                return back()->with('error', 'Invalid order ID.');
            }

            $request->merge([
                'plan_id' => $existingOrder->plan_id,
                'currency' => getCurrencySymbolByCode($existingOrder->currency)
            ]);
        }

        $plan = Plan::find($request->plan_id);
        if (!$plan) {
            return back()->with('error', 'Selected plan not found.');
        }

        $currency_code = getCurrencyCodeBySymbol($request->currency);
        $converted_price = getExchangeRateToPrice(getSetting('currency')->value, $request->currency, $plan->price);
        $discounted_price = $converted_price - ($converted_price * $plan->discount / 100);
        $plan->new_price = number_format($discounted_price, 2, '.', '');
        $amount_in_cents = (int) round($plan->new_price * 100);

        // Set your Stripe API key.
        $stripe = Stripe::setApiKey(env('STRIPE_SECRET'));

        if(isset($request->order_id) || $request->order_id != null){
            $newOrder = Order::find($request->order_id);
        }else{
            $newOrder = new Order();
        }
        $newOrder->user_id = auth()->id();
        $newOrder->plan_id = $request->plan_id;
        $newOrder->amount = number_format($plan->new_price, 2, '.', '');
        $newOrder->currency = $currency_code;
        $newOrder->payment_status = 0;
        $newOrder->payment_method = 1;
        if($newOrder->save()){
            $encrypted = encrypt([
                'order_id' => $newOrder->id,
                'plan_id' => $request->plan_id,
                'currency' => $request->currency,
                'plan_price' => number_format($plan->new_price, 2, '.', '')
            ]);

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => $currency_code,
                        'product_data' => [
                            'name' => $plan->title,
                        ],
                        'unit_amount' => $amount_in_cents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'customer_email' => Auth()->user()->email,
                'success_url' => route('users.payment.success', ['data' => $encrypted]),
                'cancel_url' => route('users.payment.cancel', ['data' => $encrypted]),
            ]);

            if ($session && isset($session['id'])) {
                $newOrder->update(['order_id' => $session['id']]);
                return redirect($session->url);
            }

            return back()->with('error', 'Unable to initiate Stripe payment.');
        }
    }

    public function success(Request $request)
    {
        $decrypted = decrypt($request->data);
        $oldOrder = Order::find($decrypted['order_id']);
        $oldOrder->payment_status = 1;
        if($oldOrder->save()){
            assignPlan($oldOrder->user_id, $oldOrder->plan_id);
            return redirect()->route('users.billing.index')->with('success', "Your payment is failed");
        }else{
            return redirect()->route('users.billing.index')->with('error', "There is some problem, please contact the admin.");
        }
    }
    public function cancel(Request $request)
    {
        $decrypted = decrypt($request->data);
        $oldOrder = Order::find($decrypted['order_id']);
        $oldOrder->payment_status = 2;
        if($oldOrder->save()){
            return redirect()->route('users.billing.index')->with('error', "Your payment is failed");
        }else{
            return redirect()->route('users.billing.index')->with('error', "There is some problem, please contact the admin.");
        }
    }




}
