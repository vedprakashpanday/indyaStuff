<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\DB;


class PayPalAjaxController extends Controller
{
    // Step 1: Create Order
    public function createOrder(Request $request)
    {

        session([
            'paypal_amount' => $request->amount,
            'paypal_shipping' => $request->address,
            'paypal_items' => $request->input('qty'), // qty is your array of items
        ]);


        try {
            $paypal = new PayPalClient;
            $paypal->setApiCredentials(config('paypal'));
            $token = $paypal->getAccessToken();
            $paypal->setAccessToken($token);

            $order = $paypal->createOrder([
                "intent" => "CAPTURE",
                "purchase_units" => [[
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->amount
                    ]
                ]],
                "application_context" => [
                        "return_url" => url('/checkout') . "?paypal=1", // 👈 sends user back to same checkout page
                        "cancel_url" => route('paypal.cancel'),
                    ]
            ]);

            return response()->json($order);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // Step 2: Capture Order
    public function captureOrder(Request $request)
    {
        try {
            $paypal = new PayPalClient;
            $paypal->setApiCredentials(config('paypal'));
            $token = $paypal->getAccessToken();
            $paypal->setAccessToken($token);

            $response = $paypal->capturePaymentOrder($request->token);

            if (isset($response['status']) && $response['status'] === 'COMPLETED') {
                       // --- Your Order Insert Logic ---
            $user_id = session('id');
            $amount = session('paypal_amount');      // we’ll set this before creating order
            $shipping = session('paypal_shipping');  // same for shipping
            // $items = session('paypal_items');        // same for cart items
            $order_id = $response['id'];             // PayPal order ID

            $billing = DB::table('users')
                ->select('Address', 'mobile')
                ->where('id', '=', $user_id)
                ->first();

            $status = 'pending';
            $tracking_id = '';

                    $cart = session('products'); // this should have all products added earlier
                    $quantities = session('paypal_items'); // [10, 5, 3 etc.]

                    if ($cart && is_array($cart)) {
                        foreach ($cart as $index => $product) {
                            DB::table('order')->insert([
                                'order_id' => $order_id,
                                'pro_id' => $product['id'],                     // from session cart
                                'quantity' => $quantities[$index] ?? 1,         // match index
                                'user_id' => $user_id,
                                'billing_address' => $billing->Address ?? '',
                                'shipping_address' => $shipping ?? '',
                                'mobile' => $billing->mobile ?? '',
                                'amount' => $amount,
                                'status' => $status,
                                'tracking_id' => $tracking_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

            // Clear cart/session
            session()->forget('products');
            session()->forget(['paypal_amount', 'paypal_shipping', 'paypal_items']);

            return response()->json([
                'success' => true,
                'message' => 'Payment Successful!',
                'paypal_response' => $response
            ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment not completed!',
                'paypal_response' => $response
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function cancel()
    {
        return "❌ Payment Cancelled!";
    }
}
