<?php

namespace App\Providers;

use App\Models\AllergeenModel;

// Provider: Bevat de businesslogica, validatie en datatransformatie voor Opdracht 4 (Overzicht Allergenen)
class AllergeenProvider
{
    private AllergeenModel $allergeenModel;

    // Dependency Injection: ontvangt AllergeenModel
    public function __construct(AllergeenModel $allergeenModel)
    {
        $this->allergeenModel = $allergeenModel;
    }

    // Functie (Scenario 01, 02 & 03 - Wireframe-02): Haalt allergenen dropdown en gepagineerde producten (max 4) op
    public function getOverzichtAllergenenData(?int $allergeenId = null, int $page = 1, int $perPage = 4): array
    {
        $rawAllergenen = $this->allergeenModel->getAllAllergenen();

        $allergenen = array_map(function ($alg) {
            return [
                'id' => (int) $alg->Id,
                'naam' => $alg->Naam,
                'omschrijving' => $alg->Omschrijving,
            ];
        }, $rawAllergenen);

        $validAllergeenIds = array_column($allergenen, 'id');
        $selectedAllergeenId = null;
        $errorMessage = null;

        if ($allergeenId !== null && $allergeenId !== 0) {
            if ($allergeenId > 0 && in_array($allergeenId, $validAllergeenIds, true)) {
                $selectedAllergeenId = $allergeenId;
            } else {
                $errorMessage = 'Het geselecteerde allergeen is ongeldig. Alle producten met allergenen worden getoond.';
            }
        }

        $paginated = $this->allergeenModel->getProductenMetAllergenenPaginated($selectedAllergeenId, $page, $perPage);

        $producten = array_map(function ($item) {
            return [
                'productId' => (int) $item->ProductId,
                'productNaam' => $item->ProductNaam,
                'allergeenId' => (int) $item->AllergeenId,
                'allergeenNaam' => $item->AllergeenNaam,
                'allergeenOmschrijving' => $item->AllergeenOmschrijving,
                'aantalAanwezig' => $item->AantalAanwezig !== null ? (int) $item->AantalAanwezig : null,
            ];
        }, $paginated->items);

        return [
            'allergenen' => $allergenen,
            'selectedAllergeenId' => $selectedAllergeenId,
            'producten' => $producten,
            'errorMessage' => $errorMessage,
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

    // Functie (Scenario 02 & 03 - Wireframe-03 & 04): Haalt leverancier- en contactgegevens op voor een specifiek product
    public function getLeverancierGegevensData(int|string $productId, ?int $allergeenId = null): array
    {
        if (! is_numeric($productId) || (int) $productId <= 0) {
            abort(404, 'Ongeldig product ID opgegeven');
        }

        $id = (int) $productId;
        $info = $this->allergeenModel->getLeverancierInfoByProductId($id);

        if (! $info) {
            abort(404, 'Leverancier gegevens voor dit product niet gevonden');
        }

        $hasContact = $info->ContactId !== null
            && $info->Stad !== null
            && $info->Straat !== null
            && $info->Huisnummer !== null;

        return [
            'product' => [
                'id' => (int) $info->ProductId,
                'naam' => $info->ProductNaam,
            ],
            'leverancier' => [
                'id' => (int) $info->LeverancierId,
                'naam' => $info->LeverancierNaam,
                'contactpersoon' => $info->ContactPersoon,
                'leveranciernummer' => $info->LeverancierNummer,
                'mobiel' => $info->Mobiel,
                'contactId' => $info->ContactId !== null ? (int) $info->ContactId : null,
                'stad' => $info->Stad,
                'straat' => $info->Straat,
                'huisnummer' => $info->Huisnummer,
                'postcode' => $info->Postcode,
            ],
            'hasContact' => $hasContact,
            'geenAdresMelding' => 'Er zijn geen adresgegevens bekent',
            'selectedAllergeenId' => ($allergeenId !== null && $allergeenId > 0) ? $allergeenId : null,
        ];
    }
}
