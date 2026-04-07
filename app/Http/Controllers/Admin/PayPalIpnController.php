<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayPalIpnController extends Controller
{
    public function __construct(
        private PayPalService $payPalService
    ) {}

    public function handle(Request $request)
    {
        $ipnData = $request->all();

        Log::info('PayPal IPN received raw', $ipnData);

        // =============================================
        // STEP 1: Verify with PayPal (IPN handshake)
        // =============================================
        $verified = $this->payPalService->verifyIpn($ipnData);

        if (!$verified) {
            Log::warning('PayPal IPN verification failed', $ipnData);
            // Return 200 even on failure — PayPal expects 200 always
            return response('INVALID', 200);
        }

        // =============================================
        // STEP 2: Process verified IPN data
        // =============================================
        $this->payPalService->handleIpn($ipnData);

        return response('OK', 200);
    }
}
