<?php

namespace App\Providers;

use App\Models\MagazijnModel;

// Provider (X): Bevat databewerkingen voor het magazijn, leveringen en allergenen inclusief paginatie
class MagazijnProvider
{
    private MagazijnModel $magazijnModel;

    // Ontvangt het OOP MagazijnModel
    public function __construct(MagazijnModel $magazijnModel)
    {
        $this->magazijnModel = $magazijnModel;
    }

    // Functie: Hulpfunctie voor paginatie op overzichten met meerdere records
    public function paginateArray(array $items, int $page = 1, int $perPage = 5): array
    {
        $total = count($items);
        $limit = max(1, $perPage);
        $totalPages = max(1, (int) ceil($total / $limit));
        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $limit;

        return [
            'items' => array_values(array_slice($items, $offset, $limit)),
            'pagination' => [
                'currentPage' => $currentPage,
                'perPage' => $limit,
                'total' => $total,
                'totalPages' => $totalPages,
                'hasPrev' => $currentPage > 1,
                'hasNext' => $currentPage < $totalPages,
            ],
        ];
    }

    // Functie: Haalt magazijnproducten op inclusief paginatie
    public function getOverzichtData(int $page = 1, int $perPage = 5): array
    {
        $products = $this->magazijnModel->getAllProductsWithStock();
        $paginated = $this->paginateArray($products, $page, $perPage);

        return [
            'products' => $products,
            'paginatedProducts' => $paginated['items'],
            'pagination' => $paginated['pagination'],
        ];
    }

    // Functie: Formatteert leveringen en verwachte leverdatum voor Opdracht 1 US1 inclusief paginatie
    public function getLeveringData(int|string $productId, int $page = 1, int $perPage = 4): array
    {
        $id = (int) $productId;
        if ($id <= 0) {
            abort(404, 'Ongeldig product ID opgegeven');
        }

        $deliveryData = $this->magazijnModel->getProductDeliveryInfo($id);

        if (! $deliveryData) {
            abort(404, 'Product niet gevonden');
        }

        $verwachteDatumGeformatteerd = null;
        if (! empty($deliveryData->verwachteLevering)) {
            $verwachteDatumGeformatteerd = date('d-m-Y', strtotime($deliveryData->verwachteLevering));
        }

        $leveringenGeformatteerd = array_map(function ($lev) {
            return [
                'id' => $lev->Id,
                'productNaam' => $lev->ProductNaam,
                'datumLevering' => ! empty($lev->DatumLevering) ? date('d-m-Y', strtotime($lev->DatumLevering)) : '-',
                'aantal' => $lev->Aantal,
                'datumEerstVolgendeLevering' => ! empty($lev->DatumEerstVolgendeLevering) ? date('d-m-Y', strtotime($lev->DatumEerstVolgendeLevering)) : '-',
            ];
        }, $deliveryData->leveringen);

        $paginated = $this->paginateArray($leveringenGeformatteerd, $page, $perPage);

        return [
            'product' => [
                'id' => $deliveryData->product->ProductId,
                'naam' => $deliveryData->product->ProductNaam,
                'barcode' => $deliveryData->product->Barcode,
                'aantalAanwezig' => $deliveryData->aantalAanwezig,
            ],
            'leverancier' => $deliveryData->leverancier,
            'leveringen' => $leveringenGeformatteerd,
            'paginatedLeveringen' => $paginated['items'],
            'pagination' => $paginated['pagination'],
            'hasStock' => $deliveryData->hasStock,
            'verwachteLevering' => $verwachteDatumGeformatteerd,
        ];
    }

    // Functie: Formatteert allergenenlijst voor Opdracht 1 US2 inclusief paginatie
    public function getAllergenenData(int|string $productId, int $page = 1, int $perPage = 4): array
    {
        $id = (int) $productId;
        if ($id <= 0) {
            abort(404, 'Ongeldig product ID opgegeven');
        }

        $allergenenData = $this->magazijnModel->getProductAllergensInfo($id);

        if (! $allergenenData) {
            abort(404, 'Product niet gevonden');
        }

        $allergenenLijst = array_map(function ($alg) {
            return [
                'id' => $alg->Id,
                'naam' => $alg->Naam,
                'omschrijving' => $alg->Omschrijving,
            ];
        }, $allergenenData->allergenen);

        $paginated = $this->paginateArray($allergenenLijst, $page, $perPage);

        return [
            'product' => [
                'id' => $allergenenData->product->ProductId,
                'naam' => $allergenenData->product->ProductNaam,
                'barcode' => $allergenenData->product->Barcode,
            ],
            'allergenen' => $allergenenLijst,
            'paginatedAllergenen' => $paginated['items'],
            'pagination' => $paginated['pagination'],
            'hasAllergens' => $allergenenData->hasAllergens,
        ];
    }
}
