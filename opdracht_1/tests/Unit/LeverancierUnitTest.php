<?php

namespace Tests\Unit;

use App\Models\LeverancierModel;
use App\Providers\LeverancierProvider;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LeverancierUnitTest extends TestCase
{
    /**
     * Unit Test 1:
     * Test de class-methods voor server-side paginatie (max 4 records per pagina)
     * in LeverancierProvider::paginateArray() en LeverancierModel::getLeveranciersPaginated().
     */
    public function test_unit_pagination_returns_max_four_records_per_page(): void
    {
        $model = new LeverancierModel;
        $provider = new LeverancierProvider($model);

        // 1. Test class-method LeverancierProvider::paginateArray met 6 dummy items en max 4 per pagina
        $dummyItems = ['Venco', 'Astra Sweets', 'Haribo', 'Basset', 'De Bron', 'Quality Street'];

        $page1 = $provider->paginateArray($dummyItems, 1, 4);
        $this->assertCount(4, $page1['items']);
        $this->assertSame(1, $page1['pagination']['currentPage']);
        $this->assertSame(2, $page1['pagination']['totalPages']);
        $this->assertSame(6, $page1['pagination']['total']);
        $this->assertFalse($page1['pagination']['hasPrev']);
        $this->assertTrue($page1['pagination']['hasNext']);

        $page2 = $provider->paginateArray($dummyItems, 2, 4);
        $this->assertCount(2, $page2['items']);
        $this->assertSame(['De Bron', 'Quality Street'], $page2['items']);
        $this->assertSame(2, $page2['pagination']['currentPage']);
        $this->assertTrue($page2['pagination']['hasPrev']);
        $this->assertFalse($page2['pagination']['hasNext']);

        // 2. Test class-method LeverancierModel::getLeveranciersPaginated via Stored Procedure
        $dbPage1 = $model->getLeveranciersPaginated(1, 4);
        $this->assertCount(4, $dbPage1->items);
        $this->assertSame(6, $dbPage1->total);
        $this->assertSame(2, $dbPage1->totalPages);

        $dbPage2 = $model->getLeveranciersPaginated(2, 4);
        $this->assertCount(2, $dbPage2->items);
    }

    /**
     * Unit Test 2:
     * Test de class-method LeverancierModel::updateLeverancier() voor zowel
     * Scenario 01 (Astra Sweets, Id = 2 -> true) als Scenario 02 (De Bron, Id = 5 -> false).
     */
    public function test_unit_update_leverancier_succeeds_for_astra_sweets_and_fails_for_de_bron(): void
    {
        $model = new LeverancierModel;

        // Scenario 01: Wijzig Astra Sweets (Id = 2) -> Mobiel: 06-39398825, Straat: Den Dolderlaan
        $resultAstra = $model->updateLeverancier(2, [
            'naam' => 'Astra Sweets',
            'contactpersoon' => 'Jasper del Monte',
            'leveranciernummer' => 'L1029284315',
            'mobiel' => '06-39398825',
            'straat' => 'Den Dolderlaan',
            'huisnummer' => '2',
            'postcode' => '1067RC',
            'stad' => 'Utrecht',
        ]);

        $this->assertTrue($resultAstra);

        $updatedAstra = $model->getLeverancierDetailsById(2);
        $this->assertNotNull($updatedAstra);
        $this->assertSame('06-39398825', $updatedAstra->Mobiel);
        $this->assertSame('Den Dolderlaan', $updatedAstra->Straat);

        // Herstel Astra Sweets naar originele testdata
        DB::statement("UPDATE Leverancier SET Mobiel = '06-39398734' WHERE Id = 2");
        DB::statement("UPDATE Contact SET Straat = 'Den Dolderpad' WHERE Id = 2");

        // Scenario 02: Wijzig De Bron (Id = 5) -> Mobiel: 06-39398825 (faalt door technische storing)
        $resultDeBron = $model->updateLeverancier(5, [
            'naam' => 'De Bron',
            'contactpersoon' => 'Remco Veenstra',
            'leveranciernummer' => 'L1023857736',
            'mobiel' => '06-39398825',
            'straat' => 'Leon van Bonstraat',
            'huisnummer' => '213',
            'postcode' => '145XC',
            'stad' => 'Lunteren',
        ]);

        $this->assertFalse($resultDeBron);

        $unchangedDeBron = $model->getLeverancierDetailsById(5);
        $this->assertNotNull($unchangedDeBron);
        $this->assertSame('06-34291234', $unchangedDeBron->Mobiel);
    }
}
