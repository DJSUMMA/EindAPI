<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;


class CampaignController extends Controller
{
    public function index()
    {
        return response()->json(Campaign::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'goal_amount' => 'required|numeric|min:1'
        ]);

        $campaign = Campaign::create($data);

        return response()->json($campaign, 201);
    }

    public function show($id)
    {
        return response()->json(Campaign::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $campaign->update($request->only(['title', 'description', 'goal_amount']));

        return response()->json($campaign);
    }

    public function destroy($id)
    {
        Campaign::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}