<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class OverzichtAllergenenTest extends TestCase
{
    private function getManagerUser(): User
    {
        $user = User::where('email', 'manager@jamin.nl')->first();
        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Timo Swart (Manager)',
                'email' => 'manager@jamin.nl',
                'password' => bcrypt('password'),
                'rolename' => 'Manager',
            ]);
        }

        return $user;
    }

    /**
     * Test User Story 1 - Scenario 01:
     * Overzicht Allergenen toont alle producten met allergenen A-Z met max 4 records per pagina,
     * en bij selectie van Lactose worden uitsluitend producten met Lactose getoond.
     */
    public function test_scenario_01_overzicht_allergenen_paginated_a_to_z_and_filters_lactose(): void
    {
        $user = $this->getManagerUser();

        // 1. Overzicht zonder filter (pagina 1 -> max 4 records, A-Z gesorteerd)
        $response = $this->actingAs($user)->get('/overzicht-allergenen');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Allergeen/Index')
            ->has('allergenen', 5)
            ->has('producten', 4)
            ->where('selectedAllergeenId', null)
            ->where('pagination.currentPage', 1)
            ->where('pagination.perPage', 4)
            ->where('pagination.total', 13)
            ->where('pagination.totalPages', 4)
            ->where('producten.0.productNaam', "Drop Ninja's")
        );

        // 2. Pagina 4 toont het laatste resterende record (13 = 4+4+4+1)
        $page4 = $this->actingAs($user)->get('/overzicht-allergenen?page=4');
        $page4->assertStatus(200);
        $page4->assertInertia(fn ($page) => $page->component('Allergeen/Index')
            ->has('producten', 1)
            ->where('pagination.currentPage', 4)
        );

        // 3. Filter op Lactose (allergeenId = 4) -> alleen Honingdrop, Kruis Drop, Zoute Ruitjes
        $lactoseResponse = $this->actingAs($user)->get('/overzicht-allergenen?allergeenId=4');
        $lactoseResponse->assertStatus(200);
        $lactoseResponse->assertInertia(fn ($page) => $page->component('Allergeen/Index')
            ->where('selectedAllergeenId', 4)
            ->has('producten', 3)
            ->where('producten.0.productNaam', 'Honingdrop')
            ->where('producten.1.productNaam', 'Kruis Drop')
            ->where('producten.2.productNaam', 'Zoute Ruitjes')
            ->where('producten.1.allergeenNaam', 'Lactose')
        );
    }

    /**
     * Test User Story 1 - Scenario 02:
     * Klikken op ? bij Kruis Drop (ProductId = 12) toont Overzicht Leverancier gegevens
     * van De Bron met volledige adresgegevens (Wireframe-03).
     */
    public function test_scenario_02_leverancier_gegevens_for_kruis_drop_shows_address(): void
    {
        $user = $this->getManagerUser();

        $response = $this->actingAs($user)->get('/overzicht-allergenen/leverancier/12?allergeenId=4');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Allergeen/Leverancier')
            ->where('product.naam', 'Kruis Drop')
            ->where('hasContact', true)
            ->where('leverancier.naam', 'De Bron')
            ->where('leverancier.contactpersoon', 'Remco Veenstra')
            ->where('leverancier.mobiel', '06-34291234')
            ->where('leverancier.stad', 'Lunteren')
            ->where('leverancier.straat', 'Leon van Bonstraat')
            ->where('leverancier.huisnummer', '213')
            ->where('selectedAllergeenId', 4)
        );
    }

    /**
     * Test User Story 1 - Scenario 03:
     * Filteren op Soja (allergeenId = 5) en klikken op ? bij Drop Ninja's (ProductId = 14)
     * toont Hom Ken Food met de mededeling "Er zijn geen adresgegevens bekent" (Wireframe-04).
     */
    public function test_scenario_03_filter_soja_and_drop_ninjas_shows_no_address_message(): void
    {
        $user = $this->getManagerUser();

        // 1. Filter op Soja (allergeenId = 5)
        $sojaResponse = $this->actingAs($user)->get('/overzicht-allergenen?allergeenId=5');
        $sojaResponse->assertStatus(200);
        $sojaResponse->assertInertia(fn ($page) => $page->component('Allergeen/Index')
            ->where('selectedAllergeenId', 5)
            ->has('producten', 4)
            ->where('producten.0.productNaam', "Drop Ninja's")
            ->where('producten.0.allergeenNaam', 'Soja')
        );

        // 2. Klik op ? bij Drop Ninja's (ProductId = 14) -> Hom Ken Food zonder adresgegevens
        $levResponse = $this->actingAs($user)->get('/overzicht-allergenen/leverancier/14?allergeenId=5');
        $levResponse->assertStatus(200);
        $levResponse->assertInertia(fn ($page) => $page->component('Allergeen/Leverancier')
            ->where('product.naam', "Drop Ninja's")
            ->where('hasContact', false)
            ->where('leverancier.naam', 'Hom Ken Food')
            ->where('leverancier.contactpersoon', 'Hom Ken')
            ->where('leverancier.mobiel', '06-23458477')
            ->where('geenAdresMelding', 'Er zijn geen adresgegevens bekent')
        );
    }

    /**
     * Test validatie en foutafhandeling bij ongeldige query/route parameters.
     */
    public function test_validation_and_error_handling(): void
    {
        $user = $this->getManagerUser();

        // Ongeldig allergeenId toont nette foutmelding en valt terug op alle allergenen
        $invalidFilter = $this->actingAs($user)->get('/overzicht-allergenen?allergeenId=999');
        $invalidFilter->assertStatus(200);
        $invalidFilter->assertInertia(fn ($page) => $page->component('Allergeen/Index')
            ->where('selectedAllergeenId', null)
            ->where('errorMessage', 'Het geselecteerde allergeen is ongeldig. Alle producten met allergenen worden getoond.')
        );

        // Niet-bestaand productId geeft 404
        $notFound = $this->actingAs($user)->get('/overzicht-allergenen/leverancier/999');
        $notFound->assertStatus(404);

        // Ongeldig niet-numeriek productId geeft 404
        $invalidId = $this->actingAs($user)->get('/overzicht-allergenen/leverancier/abc');
        $invalidId->assertStatus(404);
    }
}
