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

    // Functie: Hulpfunctie voor server-side paginatie van een array met records
    public function paginateArray(array $items, int $page = 1, int $perPage = 4): array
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

    // Functie: Haalt leveranciers op voor Opdracht 2 Wireframe-01 inclusief paginatie metadata (max 4 per pagina)
    public function getOverzichtData(int $page = 1, int $perPage = 4): array
    {
        $allLeveranciers = $this->leverancierModel->getAllLeveranciersWithProductCount();
        $paginated = $this->paginateArray($allLeveranciers, $page, $perPage);

        return [
            'leveranciers' => $allLeveranciers,
            'paginatedLeveranciers' => $paginated['items'],
            'pagination' => $paginated['pagination'],
        ];
    }

    // Functie (Opdracht 3): Haalt leveranciers gepagineerd op via Stored Procedure sp_GetLeveranciersPaginated (max 4 records)
    public function getWijzigenOverzichtData(int $page = 1, int $perPage = 4): array
    {
        $paginated = $this->leverancierModel->getLeveranciersPaginated($page, $perPage);

        $leveranciers = array_map(function ($lev) {
            return [
                'id' => (int) $lev->Id,
                'naam' => $lev->Naam,
                'contactpersoon' => $lev->ContactPersoon,
                'leveranciernummer' => $lev->LeverancierNummer,
                'mobiel' => $lev->Mobiel,
                'straat' => $lev->Straat ?? '',
                'huisnummer' => $lev->Huisnummer ?? '',
                'postcode' => $lev->Postcode ?? '',
                'stad' => $lev->Stad ?? '',
            ];
        }, $paginated->items);

        return [
            'leveranciers' => $leveranciers,
            'pagination' => [
                'currentPage' => $paginated->currentPage,
                'perPage' => $paginated->perPage,
                'total' => $paginated->total,
                'totalPages' => $paginated->totalPages,
                'hasPrev' => $paginated->currentPage > 1,
                'hasNext' => $paginated->currentPage < $paginated->totalPages,
            ],
        ];
    }

    // Functie (Opdracht 3): Haalt alle details van een leverancier + adresgegevens op voor Wireframe-03 & Wireframe-04
    public function getLeverancierDetailsData(int|string $leverancierId): array
    {
        $id = (int) $leverancierId;
        if ($id <= 0) {
            abort(404, 'Ongeldig leverancier ID opgegeven');
        }

        $details = $this->leverancierModel->getLeverancierDetailsById($id);

        if (! $details) {
            abort(404, 'Leverancier niet gevonden');
        }

        return [
            'leverancier' => [
                'id' => (int) $details->Id,
                'naam' => $details->Naam,
                'contactpersoon' => $details->ContactPersoon,
                'leveranciernummer' => $details->LeverancierNummer,
                'mobiel' => $details->Mobiel,
                'contactId' => $details->ContactId ? (int) $details->ContactId : null,
                'straat' => $details->Straat ?? '',
                'huisnummer' => $details->Huisnummer ?? '',
                'postcode' => $details->Postcode ?? '',
                'stad' => $details->Stad ?? '',
                'isActief' => (int) $details->IsActief === 1,
                'contactIsActief' => (int) $details->ContactIsActief === 1,
            ],
            'successMessage' => null,
            'errorMessage' => null,
        ];
    }

    // Functie (Opdracht 3): Verwerkt het wijzigen van een leverancier (Scenario 01: Astra Sweets slaagt, Scenario 02: De Bron faalt)
    public function wijzigLeverancier(int|string $leverancierId, array $validated): array
    {
        $id = (int) $leverancierId;
        if ($id <= 0) {
            abort(404, 'Ongeldig leverancier ID opgegeven');
        }

        $existing = $this->leverancierModel->getLeverancierDetailsById($id);
        if (! $existing) {
            abort(404, 'Leverancier niet gevonden');
        }

        $success = $this->leverancierModel->updateLeverancier($id, $validated);

        if ($success) {
            $updatedData = $this->getLeverancierDetailsData($id);
            $updatedData['successMessage'] = 'De wijzigingen zijn doorgevoerd';

            return [
                'success' => true,
                'data' => $updatedData,
            ];
        }

        // Scenario 02: Technische storing bij De Bron
        return [
            'success' => false,
            'data' => [
                'leverancier' => [
                    'id' => (int) $existing->Id,
                    'naam' => $validated['naam'],
                    'contactpersoon' => $validated['contactpersoon'],
                    'leveranciernummer' => $validated['leveranciernummer'],
                    'mobiel' => $validated['mobiel'],
                    'contactId' => $existing->ContactId ? (int) $existing->ContactId : null,
                    'straat' => $validated['straat'],
                    'huisnummer' => (string) $validated['huisnummer'],
                    'postcode' => $validated['postcode'],
                    'stad' => $validated['stad'],
                ],
                'successMessage' => null,
                'errorMessage' => 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens',
            ],
        ];
    }

    // Functie: Formatteert geleverde producten voor Wireframe-02 & 03 (Opdracht 2) inclusief paginatie
    public function getGeleverdeProductenData(int|string $leverancierId, int $page = 1, int $perPage = 4): array
    {
        $id = (int) $leverancierId;
        if ($id <= 0) {
            abort(404, 'Ongeldig leverancier ID opgegeven');
        }

        $data = $this->leverancierModel->getGeleverdeProductenByLeverancier($id);

        if (! $data) {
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
                'laatsteLevering' => ! empty($prod->LaatsteLevering)
                    ? date('d-m-Y', strtotime($prod->LaatsteLevering))
                    : '-',
            ];
        }, $data->producten);

        $paginated = $this->paginateArray($producten, $page, $perPage);

        return [
            'leverancier' => [
                'id' => (int) $data->leverancier->Id,
                'naam' => $data->leverancier->Naam,
                'contactpersoon' => $data->leverancier->ContactPersoon,
                'leveranciernummer' => $data->leverancier->LeverancierNummer,
                'mobiel' => $data->leverancier->Mobiel,
            ],
            'producten' => $producten,
            'paginatedProducten' => $paginated['items'],
            'pagination' => $paginated['pagination'],
            'hasProducts' => $data->hasProducts,
        ];
    }

    // Functie: Haalt de specifieke product- en leveranciergegevens op voor het invulformulier (Opdracht 2 Wireframe-04)
    public function getLeveringData(int|string $leverancierId, int|string $productId): array
    {
        $levId = (int) $leverancierId;
        $prodId = (int) $productId;
        if ($levId <= 0 || $prodId <= 0) {
            abort(404, 'Ongeldige parameters opgegeven');
        }

        $info = $this->leverancierModel->getProductLeverancierInfo($levId, $prodId);

        if (! $info) {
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
        if (! $success) {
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
