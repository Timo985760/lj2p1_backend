<?php

namespace App\Providers;

use App\Models\LeverancierModel;

// Provider (X): Bevat de businesslogica en databewerkingen zodat de controller skinny blijft
class LeverancierProvider
{
    private LeverancierModel $leverancierModel;

    // Ontvangt het OOP LeverancierModel
    public function __construct(LeverancierModel $leverancierModel)
    {
        $this->leverancierModel = $leverancierModel;
    }

    // Functie: Haalt leveranciers op voor Wireframe-01
    public function getOverzichtData(): array
    {
        return [
            'leveranciers' => $this->leverancierModel->getAllLeveranciersWithProductCount(),
        ];
    }

    // Functie: Formatteert geleverde producten voor Wireframe-02 & 03 (datums naar d-m-Y en zet hasProducts vlag)
    public function getGeleverdeProductenData(int|string $leverancierId): array
    {
        $id = (int) $leverancierId;
        if ($id <= 0) {
            abort(404, 'Ongeldig leverancier ID opgegeven');
        }

        $data = $this->leverancierModel->getGeleverdeProductenByLeverancier($id);

        if (!$data) {
            abort(404, 'Leverancier niet gevonden');
        }

        $producten = array_map(function ($prod) {
            return [
                'id' => (int) $prod->ProductId,
                'naam' => $prod->ProductNaam,
                'barcode' => $prod->Barcode,
                'isActief' => (int) $prod->IsActief === 1,
                'aantalInMagazijn' => $prod->AantalAanwezig,
                'verpakkingsEenheid' => $prod->VerpakkingsEenheid,
                'laatsteLevering' => !empty($prod->LaatsteLevering)
                    ? date('d-m-Y', strtotime($prod->LaatsteLevering))
                    : '-',
            ];
        }, $data->producten);

        return [
            'leverancier' => [
                'id' => (int) $data->leverancier->Id,
                'naam' => $data->leverancier->Naam,
                'contactpersoon' => $data->leverancier->ContactPersoon,
                'leveranciernummer' => $data->leverancier->LeverancierNummer,
                'mobiel' => $data->leverancier->Mobiel,
            ],
            'producten' => $producten,
            'hasProducts' => $data->hasProducts,
        ];
    }

    // Functie: Haalt de specifieke product- en leveranciergegevens op voor het invulformulier (Wireframe-04)
    public function getLeveringData(int|string $leverancierId, int|string $productId): array
    {
        $levId = (int) $leverancierId;
        $prodId = (int) $productId;
        if ($levId <= 0 || $prodId <= 0) {
            abort(404, 'Ongeldige parameters opgegeven');
        }

        $info = $this->leverancierModel->getProductLeverancierInfo($levId, $prodId);

        if (!$info) {
            abort(404, 'Product of leverancier niet gevonden');
        }

        return [
            'product' => [
                'id' => (int) $info->ProductId,
                'naam' => $info->ProductNaam,
                'barcode' => $info->Barcode,
                'isActief' => (int) $info->ProductIsActief === 1,
            ],
            'leverancier' => [
                'id' => (int) $info->LeverancierId,
                'naam' => $info->LeverancierNaam,
                'contactpersoon' => $info->ContactPersoon,
                'leveranciernummer' => $info->LeverancierNummer,
                'mobiel' => $info->Mobiel,
            ],
            'errorMessage' => null,
        ];
    }

    // Functie: Voegt levering toe via stored procedure sp_AddProductLevering en bouwt foutmelding indien inactief
    public function slaLeveringOp(int|string $leverancierId, int|string $productId, array $validated): array
    {
        $levId = (int) $leverancierId;
        $prodId = (int) $productId;
        $aantal = (int) $validated['aantal'];
        $datum = $validated['datumEerstVolgendeLevering'];

        $data = $this->getLeveringData($levId, $prodId);
        $success = $this->leverancierModel->addProductLevering($levId, $prodId, $aantal, $datum);

        // Scenario 02: Als product niet meer geproduceerd wordt (IsActief = 0), bouw foutmelding op
        if (!$success) {
            $data['product']['isActief'] = false;
            $data['errorMessage'] = "Het product {$data['product']['naam']} van de leverancier {$data['leverancier']['naam']} wordt niet meer geproduceerd";
            $data['submittedAantal'] = $aantal;
            $data['submittedDatum'] = $datum;

            return [
                'success' => false,
                'data' => $data,
            ];
        }

        // Scenario 01: Succesvol toegevoegd
        return [
            'success' => true,
            'leverancierId' => $levId,
        ];
    }
}
