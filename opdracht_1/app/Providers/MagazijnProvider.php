<?php

namespace App\Providers;

use App\Models\MagazijnModel;

// Provider (X): Bevat databewerkingen voor het magazijn, leveringen en allergenen
class MagazijnProvider
{
    private MagazijnModel $magazijnModel;

    // Ontvangt het OOP MagazijnModel
    public function __construct(MagazijnModel $magazijnModel)
    {
        $this->magazijnModel = $magazijnModel;
    }

    // Functie: Haalt magazijnproducten op
    public function getOverzichtData(): array
    {
        return [
            'products' => $this->magazijnModel->getAllProductsWithStock(),
        ];
    }

    // Functie: Formatteert leveringen en verwachte leverdatum voor Opdracht 1 US1
    public function getLeveringData(int|string $productId): array
    {
        $id = (int) $productId;
        if ($id <= 0) {
            abort(404, 'Ongeldig product ID opgegeven');
        }

        $deliveryData = $this->magazijnModel->getProductDeliveryInfo($id);

        if (!$deliveryData) {
            abort(404, 'Product niet gevonden');
        }

        $verwachteDatumGeformatteerd = null;
        if (!empty($deliveryData->verwachteLevering)) {
            $verwachteDatumGeformatteerd = date('d-m-Y', strtotime($deliveryData->verwachteLevering));
        }

        $leveringenGeformatteerd = array_map(function ($lev) {
            return [
                'id' => $lev->Id,
                'productNaam' => $lev->ProductNaam,
                'datumLevering' => !empty($lev->DatumLevering) ? date('d-m-Y', strtotime($lev->DatumLevering)) : '-',
                'aantal' => $lev->Aantal,
                'datumEerstVolgendeLevering' => !empty($lev->DatumEerstVolgendeLevering) ? date('d-m-Y', strtotime($lev->DatumEerstVolgendeLevering)) : '-',
            ];
        }, $deliveryData->leveringen);

        return [
            'product' => [
                'id' => $deliveryData->product->ProductId,
                'naam' => $deliveryData->product->ProductNaam,
                'barcode' => $deliveryData->product->Barcode,
                'aantalAanwezig' => $deliveryData->aantalAanwezig,
            ],
            'leverancier' => $deliveryData->leverancier,
            'leveringen' => $leveringenGeformatteerd,
            'hasStock' => $deliveryData->hasStock,
            'verwachteLevering' => $verwachteDatumGeformatteerd,
        ];
    }

    // Functie: Formatteert allergenenlijst voor Opdracht 1 US2
    public function getAllergenenData(int|string $productId): array
    {
        $id = (int) $productId;
        if ($id <= 0) {
            abort(404, 'Ongeldig product ID opgegeven');
        }

        $allergenenData = $this->magazijnModel->getProductAllergensInfo($id);

        if (!$allergenenData) {
            abort(404, 'Product niet gevonden');
        }

        $allergenenLijst = array_map(function ($alg) {
            return [
                'id' => $alg->Id,
                'naam' => $alg->Naam,
                'omschrijving' => $alg->Omschrijving,
            ];
        }, $allergenenData->allergenen);

        return [
            'product' => [
                'id' => $allergenenData->product->ProductId,
                'naam' => $allergenenData->product->ProductNaam,
                'barcode' => $allergenenData->product->Barcode,
            ],
            'allergenen' => $allergenenLijst,
            'hasAllergens' => $allergenenData->hasAllergens,
        ];
    }
}
