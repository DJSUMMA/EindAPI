<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    \App\Models\Campaign::factory(10)->create()->each(function ($campaign) {
        \App\Models\Donation::factory(rand(3, 10))->create([
            'campaign_id' => $campaign->id
        ]);
    });
}
}
