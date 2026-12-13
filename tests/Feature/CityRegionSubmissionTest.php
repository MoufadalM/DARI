<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Property;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\RegionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityRegionSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RegionSeeder::class);
    }

    public function test_browser_string_ids_publish_a_property_in_the_selected_city(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        [$region, $city] = $this->rabatLocation();

        $this->actingAs($seller)
            ->post(route('properties.store'), [
                'title' => 'Appartement test à Rabat',
                'type' => 'apartment',
                'transaction' => 'sale',
                'region_id' => (string) $region->id,
                'city_id' => (string) $city->id,
                'address' => 'Agdal',
                'price' => 950000,
                'area' => 88,
                'bedrooms' => 2,
                'description' => 'Annonce envoyée avec les valeurs textuelles des Selects.',
            ])
            ->assertRedirect(route('properties.mine'));

        $this->assertDatabaseHas('properties', [
            'title' => 'Appartement test à Rabat',
            'region_id' => $region->id,
            'city_id' => $city->id,
            'region' => $region->name,
            'city' => $city->name,
        ]);
    }

    public function test_browser_string_ids_update_a_property_without_a_false_region_mismatch(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        [$region, $city] = $this->rabatLocation();
        $property = Property::query()->create([
            'user_id' => $seller->id,
            'title' => 'Maison à modifier',
            'type' => 'house',
            'transaction' => 'sale',
            'region' => $region->name,
            'region_id' => $region->id,
            'city' => $city->name,
            'city_id' => $city->id,
            'address' => 'Rabat',
            'price' => 1100000,
            'area' => 110,
            'description' => 'Annonce à modifier.',
            'status' => 'available',
        ]);

        $this->actingAs($seller)
            ->put(route('properties.update', $property), [
                'title' => 'Maison mise à jour',
                'type' => 'house',
                'transaction' => 'sale',
                'region_id' => (string) $region->id,
                'city_id' => (string) $city->id,
                'address' => 'Hassan',
                'price' => 1150000,
                'area' => 112,
                'description' => 'Annonce modifiée avec les valeurs textuelles des Selects.',
                'status' => 'available',
            ])
            ->assertRedirect(route('properties.mine'));

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Maison mise à jour',
            'region_id' => $region->id,
            'city_id' => $city->id,
        ]);
    }

    public function test_browser_string_ids_submit_a_complaint_in_the_selected_city(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        [$region, $city] = $this->rabatLocation();

        $this->actingAs($buyer)
            ->post(route('complaints.store'), [
                'title' => 'Lampadaire en panne',
                'category' => 'eclairage',
                'region_id' => (string) $region->id,
                'city_id' => (string) $city->id,
                'address' => 'Avenue test',
                'description' => 'Le lampadaire ne fonctionne plus.',
            ])
            ->assertRedirect(route('complaints.index'));

        $this->assertDatabaseHas('complaints', [
            'title' => 'Lampadaire en panne',
            'region_id' => $region->id,
            'city_id' => $city->id,
        ]);
    }

    /**
     * @return array{Region, City}
     */
    private function rabatLocation(): array
    {
        $region = Region::query()->where('name', 'Rabat-Salé-Kénitra')->firstOrFail();
        $city = $region->cities()->where('name', 'Rabat')->firstOrFail();

        return [$region, $city];
    }
}
