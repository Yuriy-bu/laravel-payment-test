<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\User;
use App\Services\PaymentService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function pay(PaymentRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $user = User::where('api_token', $data['api_token'])->firstOrFail();

            $payment = (new PaymentService())->handle(
                $user->id,
                $data['amount'],
                $data['method'],
            );

            return response()->json([
                'status' => $payment->status,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found.',
            ], 404);

        } catch (Exception $e) {
            Log::error('Error while creating payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Error processing payment.',
            ], 500);
        }
    }
}
