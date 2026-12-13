<?php

namespace App\Http\Controllers;

use App\Providers\AllergeenProvider;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

// Controller (C): Verantwoordelijk voor HTTP verzoeken van Opdracht 4 (Overzicht Allergenen)
class AllergeenController extends Controller
{
    private AllergeenProvider $allergeenProvider;

    // Dependency Injection: Laravel injecteert AllergeenProvider automatisch
    public function __construct(AllergeenProvider $allergeenProvider)
    {
        $this->allergeenProvider = $allergeenProvider;
    }

    // Functie (Scenario 01 - Wireframe-02): Toont Overzicht Allergenen met keuzelijst en server-side pagination (max 4)
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $rawAllergeenId = $request->query('allergeenId');
        $allergeenId = null;

        if ($rawAllergeenId !== null && $rawAllergeenId !== '') {
            $allergeenId = is_numeric($rawAllergeenId) ? (int) $rawAllergeenId : -1;
        }

        return Inertia::render(
            'Allergeen/Index',
            $this->allergeenProvider->getOverzichtAllergenenData($allergeenId, $page, 4)
        );
    }

    // Functie (Scenario 02 & 03 - Wireframe-03 & 04): Toont Overzicht leverancier gegevens van het gekozen product
    public function leverancier(Request $request, int|string $productId): Response
    {
        $rawAllergeenId = $request->query('allergeenId');
        $allergeenId = ($rawAllergeenId !== null && is_numeric($rawAllergeenId)) ? (int) $rawAllergeenId : null;

        return Inertia::render(
            'Allergeen/Leverancier',
            $this->allergeenProvider->getLeverancierGegevensData($productId, $allergeenId)
        );
    }
}
