<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;



class DonationController extends Controller
{
    public function store(Request $request, $id)
    {
    $campaign = Campaign::findOrFail($id);

    if (!$campaign->is_active) {
        return response()->json(['error' => 'Campaign closed'], 400);
    }
    $data = $request->validate([
    'amount' => ['required', 'numeric', 'min:0.01', 'regex:/^\d+(\.\d{1,2})?$/']
    ], [
    'amount.required' => 'Amount is required.',
    'amount.numeric'  => 'Amount must be a number.',
    'amount.min'      => 'Amount must be at least 0.01.',
    'amount.regex'    => 'Amount can have максимум 2 decimal places.'
    ]);
    Donation::create([
        'campaign_id' => $id,
        'amount' => $data['amount']
    ]);

    $campaign->current_amount += $data['amount'];

    // Automatisch sluiten
    if ($campaign->current_amount >= $campaign->goal_amount) {
        $campaign->is_active = false;
    }

    $campaign->save();

    return response()->json(['message' => 'Donation added'], 201);
    }

    public function index($id)
    {
        return response()->json(
            Donation::where('campaign_id', $id)->get()
        );
    }
}