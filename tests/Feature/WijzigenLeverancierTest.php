<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WijzigenLeverancierTest extends TestCase
{
    /**
     * Helper om een ingelogde Manager te verkrijgen.
     */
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
     * Test: Overzicht Leveranciers (/wijzigen-leveranciers) past server-side pagination toe met max 4 records.
     */
    public function test_wijzigen_leveranciers_overview_uses_server_side_pagination_max_4(): void
    {
        $user = $this->getManagerUser();

        // Pagina 1 toont maximaal 4 records
        $page1 = $this->actingAs($user)->get('/wijzigen-leveranciers?page=1');
        $page1->assertStatus(200);
        $page1->assertInertia(fn ($page) => $page->component('Leverancier/WijzigenIndex')
            ->has('leveranciers', 4)
            ->where('pagination.currentPage', 1)
            ->where('pagination.perPage', 4)
            ->where('pagination.total', 7)
            ->where('pagination.totalPages', 2)
        );

        // Pagina 2 toont de overige 3 records (De Bron, Quality Street en Hom Ken Food)
        $page2 = $this->actingAs($user)->get('/wijzigen-leveranciers?page=2');
        $page2->assertStatus(200);
        $page2->assertInertia(fn ($page) => $page->component('Leverancier/WijzigenIndex')
            ->has('leveranciers', 3)
            ->where('pagination.currentPage', 2)
            ->where('leveranciers.0.naam', 'De Bron')
            ->where('leveranciers.1.naam', 'Quality Street')
            ->where('leveranciers.2.naam', 'Hom Ken Food')
        );
    }

    /**
     * Test User Story 1 - Scenario 01:
     * Manager wijzigt Astra Sweets (Id = 2): Mobiel -> 06-39398825 en Straatnaam -> Den Dolderlaan.
     * Krijgt melding "De wijzigingen zijn doorgevoerd".
     */
    public function test_user_story_1_scenario_01_manager_can_update_astra_sweets(): void
    {
        $user = $this->getManagerUser();

        // 1. Bekijk Leverancier Details van Astra Sweets (Wireframe-03)
        $detailsResponse = $this->actingAs($user)->get('/wijzigen-leveranciers/2');
        $detailsResponse->assertStatus(200);
        $detailsResponse->assertInertia(fn ($page) => $page->component('Leverancier/Details')
            ->where('leverancier.naam', 'Astra Sweets')
            ->where('leverancier.straat', 'Den Dolderpad')
        );

        // 2. Open Wijzig Leveranciergegevens (Wireframe-04)
        $editResponse = $this->actingAs($user)->get('/wijzigen-leveranciers/2/wijzig');
        $editResponse->assertStatus(200);
        $editResponse->assertInertia(fn ($page) => $page->component('Leverancier/Edit')
            ->where('leverancier.naam', 'Astra Sweets')
        );

        // 3. Sla gewijzigde Mobiel (06-39398825) en Straatnaam (Den Dolderlaan) op
        $postResponse = $this->actingAs($user)->post('/wijzigen-leveranciers/2/wijzig', [
            'naam' => 'Astra Sweets',
            'contactpersoon' => 'Jasper del Monte',
            'leveranciernummer' => 'L1029284315',
            'mobiel' => '06-39398825',
            'straat' => 'Den Dolderlaan',
            'huisnummer' => '2',
            'postcode' => '1067RC',
            'stad' => 'Utrecht',
        ]);

        $postResponse->assertStatus(200);
        $postResponse->assertInertia(fn ($page) => $page->component('Leverancier/Edit')
            ->where('successMessage', 'De wijzigingen zijn doorgevoerd')
            ->where('errorMessage', null)
            ->where('leverancier.mobiel', '06-39398825')
            ->where('leverancier.straat', 'Den Dolderlaan')
        );

        // Herstel naar originele testdata
        DB::statement("UPDATE Leverancier SET Mobiel = '06-39398734' WHERE Id = 2");
        DB::statement("UPDATE Contact SET Straat = 'Den Dolderpad' WHERE Id = 2");
    }

    /**
     * Test User Story 1 - Scenario 02:
     * Manager probeert De Bron (Id = 5) te wijzigen: Mobiel -> 06-39398825.
     * Krijgt foutmelding "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens".
     */
    public function test_user_story_1_scenario_02_manager_cannot_update_de_bron_due_to_technical_error(): void
    {
        $user = $this->getManagerUser();

        $postResponse = $this->actingAs($user)->post('/wijzigen-leveranciers/5/wijzig', [
            'naam' => 'De Bron',
            'contactpersoon' => 'Remco Veenstra',
            'leveranciernummer' => 'L1023857736',
            'mobiel' => '06-39398825',
            'straat' => 'Leon van Bonstraat',
            'huisnummer' => '213',
            'postcode' => '145XC',
            'stad' => 'Lunteren',
        ]);

        $postResponse->assertStatus(200);
        $postResponse->assertInertia(fn ($page) => $page->component('Leverancier/Edit')
            ->where('successMessage', null)
            ->where('errorMessage', 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens')
        );

        // Controleer dat De Bron in de database NIET gewijzigd is
        $detailsResponse = $this->actingAs($user)->get('/wijzigen-leveranciers/5');
        $detailsResponse->assertStatus(200);
        $detailsResponse->assertInertia(fn ($page) => $page->component('Leverancier/Details')
            ->where('leverancier.naam', 'De Bron')
            ->where('leverancier.mobiel', '06-34291234')
        );
    }
}
