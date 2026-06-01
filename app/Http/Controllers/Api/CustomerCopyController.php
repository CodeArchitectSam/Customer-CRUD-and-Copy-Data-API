<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Customer2;
use Illuminate\Http\JsonResponse;

class CustomerCopyController extends Controller
{
    public function copy(): JsonResponse
    {
        $customers = Customer::all();

        if ($customers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No records found in Customer table to copy.',
            ], 404);
        }

        $copied = 0;
        $skipped = 0;
        foreach ($customers as $customer) {
            $record = Customer2::firstOrCreate(
                ['name' => $customer->name],
                $customer->only([
                    'name', 'address', 'city', 'phone', 'postbox',
                    'region', 'company', 'contact_email',
                ]),
            );
            if ($record->wasRecentlyCreated) {
                $copied++;
            } else {
                $skipped++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Copied {$copied} record(s), skipped {$skipped} duplicate(s).",
            'copied' => $copied,
            'skipped' => $skipped,
        ]);
    }
}
