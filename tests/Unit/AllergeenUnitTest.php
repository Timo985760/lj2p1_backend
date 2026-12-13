<?php

namespace Tests\Unit;

use App\Models\AllergeenModel;
use App\Providers\AllergeenProvider;
use Tests\TestCase;

class AllergeenUnitTest extends TestCase
{
    /**
     * Unit Test 1:
     * Test de class-method AllergeenModel::getProductenMetAllergenenPaginated()
     * voor server-side paginatie (max 4 records per pagina), A-Z sortering en filtering op Lactose en Soja.
     */
    public function test_unit_get_producten_met_allergenen_paginated_returns_max_four_and_filters_by_allergeen(): void
    {
        $model = new AllergeenModel;

        // 1. Zonder filter: totaal 13 product-allergeen koppelingen, max 4 per pagina (4 pagina's)
        $page1 = $model->getProductenMetAllergenenPaginated(null, 1, 4);
        $this->assertCount(4, $page1->items);
        $this->assertSame(13, $page1->total);
        $this->assertSame(4, $page1->perPage);
        $this->assertSame(4, $page1->totalPages);
        $this->assertSame("Drop Ninja's", $page1->items[0]->ProductNaam);

        // 2. Filter op Lactose (AllergeenId = 4): Honingdrop, Kruis Drop, Zoute Ruitjes (A-Z)
        $lactose = $model->getProductenMetAllergenenPaginated(4, 1, 4);
        $this->assertCount(3, $lactose->items);
        $this->assertSame(3, $lactose->total);
        $this->assertSame('Honingdrop', $lactose->items[0]->ProductNaam);
        $this->assertSame('Kruis Drop', $lactose->items[1]->ProductNaam);
        $this->assertSame('Zoute Ruitjes', $lactose->items[2]->ProductNaam);

        // 3. Filter op Soja (AllergeenId = 5): Drop Ninja's, Turtles, Zoute Rijen, Zoute Ruitjes (A-Z)
        $soja = $model->getProductenMetAllergenenPaginated(5, 1, 4);
        $this->assertCount(4, $soja->items);
        $this->assertSame(4, $soja->total);
        $this->assertSame("Drop Ninja's", $soja->items[0]->ProductNaam);
        $this->assertSame('Turtles', $soja->items[1]->ProductNaam);
        $this->assertSame('Zoute Rijen', $soja->items[2]->ProductNaam);
        $this->assertSame('Zoute Ruitjes', $soja->items[3]->ProductNaam);
    }

    /**
     * Unit Test 2:
     * Test de class-methods AllergeenModel::getLeverancierInfoByProductId() en
     * AllergeenProvider::getLeverancierGegevensData() voor Scenario 02 (Kruis Drop -> met adres)
     * en Scenario 03 (Drop Ninja's -> zonder adres / Hom Ken Food).
     */
    public function test_unit_get_leverancier_info_by_product_id_handles_contact_and_missing_contact(): void
    {
        $model = new AllergeenModel;
        $provider = new AllergeenProvider($model);

        // Scenario 02: Kruis Drop (ProductId = 12) -> De Bron met adresgegevens
        $kruisDropInfo = $model->getLeverancierInfoByProductId(12);
        $this->assertNotNull($kruisDropInfo);
        $this->assertSame('De Bron', $kruisDropInfo->LeverancierNaam);
        $this->assertSame('Remco Veenstra', $kruisDropInfo->ContactPersoon);
        $this->assertSame('06-34291234', $kruisDropInfo->Mobiel);
        $this->assertSame('Lunteren', $kruisDropInfo->Stad);
        $this->assertSame('Leon van Bonstraat', $kruisDropInfo->Straat);
        $this->assertSame('213', $kruisDropInfo->Huisnummer);

        $kruisDropData = $provider->getLeverancierGegevensData(12);
        $this->assertTrue($kruisDropData['hasContact']);

        // Scenario 03: Drop Ninja's (ProductId = 14) -> Hom Ken Food zonder adresgegevens
        $dropNinjasInfo = $model->getLeverancierInfoByProductId(14);
        $this->assertNotNull($dropNinjasInfo);
        $this->assertSame('Hom Ken Food', $dropNinjasInfo->LeverancierNaam);
        $this->assertSame('Hom Ken', $dropNinjasInfo->ContactPersoon);
        $this->assertSame('06-23458477', $dropNinjasInfo->Mobiel);
        $this->assertNull($dropNinjasInfo->ContactId);
        $this->assertNull($dropNinjasInfo->Stad);

        $dropNinjasData = $provider->getLeverancierGegevensData(14);
        $this->assertFalse($dropNinjasData['hasContact']);
        $this->assertSame('Er zijn geen adresgegevens bekent', $dropNinjasData['geenAdresMelding']);
    }
}
