<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_renders_with_results_and_assets_in_layout_stacks(): void
    {
        $owner = User::factory()->create(['role' => 'landlord']);
        for ($index = 0; $index < 10; $index++) {
            $this->property($owner, ['slug' => 'rental-'.$index]);
        }
        $this->property($owner, ['slug' => 'missing', 'latitude' => null]);
        $this->property($owner, ['slug' => 'invalid', 'latitude' => 91]);
        $this->property($owner, ['slug' => 'pending', 'status' => 'pending']);
        $this->property($owner, ['slug' => 'other-city', 'city' => 'Karachi']);

        $response = $this->get('/properties?city=Lahore');
        $response->assertOk()->assertSee('id="rentio-map"', false);
        $response->assertViewHas('mapProperties', function ($locations) {
            return $locations->count() === 10
                && $locations->every(fn ($location) =>
                    $location['latitude'] === 31.5204
                    && $location['longitude'] === 74.3587
                    && str_contains($location['url'], '/properties/rental-')
                );
        });

        $html = $response->getContent();
        $this->assertLessThan(strpos($html, '</head>'), strpos($html, 'leaflet.css'));
        $this->assertLessThan(strpos($html, '</body>'), strpos($html, 'initializeRentioMap'));
        $this->assertLessThan(strpos($html, 'initializeRentioMap'), strpos($html, 'leaflet.js'));
        $this->assertLessThan(strpos($html, 'id="rentio-map"'), strpos($html, '<body'));
        $this->assertSame(1, substr_count($html, 'id="rentio-map"'));
    }

    public function test_empty_map_keeps_default_view_and_valid_zero_coordinates(): void
    {
        $this->get('/properties')->assertOk()
            ->assertSee('id="rentio-map"', false)
            ->assertSee('No mapped rentals match these filters')
            ->assertSee('No properties found')
            ->assertViewHas('mapProperties', fn ($locations) => $locations->isEmpty());

        $this->property(User::factory()->create(), ['latitude' => 0, 'longitude' => 0]);
        $this->get('/properties')->assertOk()->assertViewHas('mapProperties',
            fn ($locations) => $locations->count() === 1
                && $locations->first()['latitude'] === 0.0
                && $locations->first()['longitude'] === 0.0
        );
    }

    private function property(User $owner, array $attributes = []): Property
    {
        return Property::create(array_replace([
            'user_id' => $owner->id, 'title' => 'Garden apartment', 'slug' => 'garden-apartment',
            'description' => 'A quiet rental.', 'city' => 'Lahore', 'area' => 'Gulberg',
            'property_type' => 'apartment', 'rental_type' => 'monthly', 'price' => 45000,
            'status' => 'approved', 'latitude' => 31.5204, 'longitude' => 74.3587,
        ], $attributes));
    }
}