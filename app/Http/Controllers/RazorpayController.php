<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\Error as RazorpayError;

class RazorpayController extends Controller
{
    /**
     * STEP 1: Create a Razorpay Order (POST /api/create-order)
     */
    public function createOrder(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => ['required', 'integer', 'min:100'],
            'currency' => ['nullable', 'string', 'size:3'],
            'receipt' => ['nullable', 'string', 'max:40'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Invalid order request. Amount must be at least 100 paise (₹1.00).',
                'details' => $validator->errors(),
            ], 400);
        }

        $keyId = (string) config('services.razorpay.key_id');
        $keySecret = (string) config('services.razorpay.key_secret');

        if ($keyId === '' || $keySecret === '') {
            return response()->json([
                'error' => 'Razorpay API credentials are not configured.',
            ], 401);
        }

        $amount = (int) $request->input('amount');
        $currency = strtoupper((string) $request->input('currency', 'INR'));
        $receipt = (string) ($request->input('receipt') ?: 'ADM-' . strtoupper(substr(md5(uniqid('', true)), 0, 8)));

        try {
            $api = new Api($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'amount' => $amount,
                'currency' => $currency,
                'receipt' => $receipt,
            ]);
        } catch (RazorpayError $e) {
            $httpCode = (int) $e->getHttpStatusCode();
            Log::error('Razorpay order creation failed', [
                'code' => $httpCode,
                'message' => $e->getMessage(),
            ]);

            if ($httpCode === 401 || str_contains(strtolower($e->getMessage()), 'authentication')) {
                return response()->json([
                    'error' => 'Razorpay authentication failed. Please verify your API keys.',
                ], 401);
            }

            return response()->json([
                'error' => 'Unable to create Razorpay order: ' . $e->getMessage(),
            ], 500);
        } catch (\Throwable $e) {
            Log::error('Unexpected Razorpay error', ['message' => $e->getMessage()]);

            return response()->json([
                'error' => 'Payment gateway temporarily unavailable. Please try again.',
            ], 500);
        }

        $orderId = (string) $razorpayOrder['id'];

        // Persist a pending local Order when checkout customer fields are provided
        if ($request->filled(['full_name', 'email', 'phone', 'address', 'city', 'state', 'pincode'])) {
            $itemsRaw = $request->input('items_json');
            $items = is_array($request->input('items'))
                ? $request->input('items')
                : (is_string($itemsRaw) ? (json_decode($itemsRaw, true) ?: []) : []);

            $subtotal = (int) $request->input('subtotal', (int) round($amount / 100));
            $shipping = (int) $request->input('shipping', 0);
            $total = (int) $request->input('total', (int) round($amount / 100));

            Order::create([
                'order_reference' => $receipt,
                'full_name' => (string) $request->input('full_name'),
                'email' => (string) $request->input('email'),
                'phone' => (string) $request->input('phone'),
                'address' => (string) $request->input('address'),
                'city' => (string) $request->input('city'),
                'state' => (string) $request->input('state'),
                'pincode' => (string) $request->input('pincode'),
                'payment_method' => 'razorpay',
                'razorpay_order_id' => $orderId,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'items' => $items,
            ]);
        }

        return response()->json([
            'order_id' => $orderId,
            'amount' => (int) $razorpayOrder['amount'],
            'currency' => (string) $razorpayOrder['currency'],
            'key_id' => $keyId,
            'receipt' => $receipt,
        ]);
    }

    /**
     * STEP 3: Verify Razorpay Payment Signature (POST /api/verify-payment)
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'verified' => false,
                'error' => 'Missing required payment verification fields.',
                'details' => $validator->errors(),
            ], 400);
        }

        $keySecret = (string) config('services.razorpay.key_secret');
        if ($keySecret === '') {
            return response()->json([
                'verified' => false,
                'error' => 'Razorpay secret key is not configured.',
            ], 500);
        }

        $orderId = (string) $request->input('razorpay_order_id');
        $paymentId = (string) $request->input('razorpay_payment_id');
        $signature = (string) $request->input('razorpay_signature');

        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);

        if (! hash_equals($expectedSignature, $signature)) {
            Log::warning('Razorpay signature mismatch', [
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
            ]);

            return response()->json([
                'verified' => false,
                'error' => 'Payment signature verification failed.',
            ], 400);
        }

        $order = Order::where('razorpay_order_id', $orderId)->first();
        $orderRef = $orderId;

        if ($order) {
            $order->update([
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
                'status' => 'paid',
            ]);
            $orderRef = $order->order_reference;
        }

        return response()->json([
            'verified' => true,
            'status' => 'paid',
            'order_id' => $orderId,
            'payment_id' => $paymentId,
            'order_reference' => $orderRef,
            'message' => "Payment verified! Order {$orderRef} (Payment ID: {$paymentId}) is confirmed.",
        ]);
    }
}
