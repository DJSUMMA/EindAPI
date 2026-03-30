<?php

use App\Models\Campaign;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('campaigns endpoint werkt', function () {
    $response = $this->get('/api/campaigns');
    $response->assertStatus(200);
});

test('kan campaign aanmaken', function () {
    $response = $this->postJson('/api/campaigns', [
        'title' => 'Test',
        'description' => 'Beschrijving',
        'goal_amount' => 100
    ]);

    $response->assertStatus(201);
});

test('validatie faalt zonder title', function () {
    $response = $this->postJson('/api/campaigns', [
        'description' => 'Beschrijving',
        'goal_amount' => 100
    ]);

    $response->assertStatus(422);
});

test('kan campaign ophalen', function () {
    $campaign = Campaign::factory()->create();

    $response = $this->get("/api/campaigns/{$campaign->id}");

    $response->assertStatus(200);
});

test('kan campaign updaten', function () {
    $campaign = Campaign::factory()->create();

    $response = $this->putJson("/api/campaigns/{$campaign->id}", [
        'title' => 'Updated'
    ]);

    $response->assertStatus(200);

    expect($campaign->fresh()->title)->toBe('Updated');
});

test('kan campaign verwijderen', function () {
    $campaign = Campaign::factory()->create();

    $response = $this->delete("/api/campaigns/{$campaign->id}");

    $response->assertStatus(200);

    $this->assertDatabaseMissing('campaigns', [
        'id' => $campaign->id
    ]);
});

test('kan doneren aan campaign', function () {
    $campaign = Campaign::factory()->create([
        'goal_amount' => 100,
        'current_amount' => 0
    ]);

    $response = $this->postJson("/api/campaigns/{$campaign->id}/donate", [
        'amount' => 25
    ]);

    $response->assertStatus(201);

    expect($campaign->fresh()->current_amount)->toBe(25);
});

test('donatie met negatieve waarde faalt', function () {
    $campaign = Campaign::factory()->create();

    $response = $this->postJson("/api/campaigns/{$campaign->id}/donate", [
        'amount' => -10
    ]);

    $response->assertStatus(422);
});

test('campaign sluit bij behalen doelbedrag', function () {
    $campaign = Campaign::factory()->create([
        'goal_amount' => 50,
        'current_amount' => 40,
        'is_active' => true
    ]);

    $this->postJson("/api/campaigns/{$campaign->id}/donate", [
        'amount' => 10
    ]);

    $campaign->refresh();

    expect($campaign->is_active)->toBeFalse();
    expect($campaign->current_amount)->toBe(50);
});

test('kan geen donatie doen op gesloten campaign', function () {
    $campaign = Campaign::factory()->create([
        'is_active' => false
    ]);

    $response = $this->postJson("/api/campaigns/{$campaign->id}/donate", [
        'amount' => 10
    ]);

    $response->assertStatus(400);
});

test('kan donaties ophalen van campaign', function () {
    $campaign = Campaign::factory()->create();

    $this->postJson("/api/campaigns/{$campaign->id}/donate", [
        'amount' => 20
    ]);

    $response = $this->get("/api/campaigns/{$campaign->id}/donations");

    $response->assertStatus(200);
});