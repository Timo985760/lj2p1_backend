<?php

namespace App\Http\Controllers;

use App\Providers\LeverancierProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

// Controller (C): Verantwoordelijk voor het opvangen van HTTP verzoeken voor leveranciers (Opdracht 2 & Opdracht 3)
class LeverancierController extends Controller
{
    private LeverancierProvider $leverancierProvider;

    // Dependency Injection: Laravel injecteert de LeverancierProvider automatisch in de constructor
    public function __construct(LeverancierProvider $leverancierProvider)
    {
        $this->leverancierProvider = $leverancierProvider;
    }

    // Functie (Opdracht 2): Toont Overzicht leveranciers gesorteerd op aantal producten met paginatie
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Leverancier/Index', $this->leverancierProvider->getOverzichtData($page, 4));
    }

    // Functie (Opdracht 2): Toont Geleverde producten per leverancier of redirect bij geen producten
    public function producten(Request $request, int|string $leverancierId): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Leverancier/Producten', $this->leverancierProvider->getGeleverdeProductenData($leverancierId, $page, 4));
    }

    // Functie (Opdracht 2): Toont het formulier om een nieuwe levering toe te voegen
    public function createLevering(int|string $leverancierId, int|string $productId): Response
    {
        return Inertia::render('Leverancier/Levering', $this->leverancierProvider->getLeveringData($leverancierId, $productId));
    }

    // Functie (Opdracht 2): Verwerkt het toevoegen van een levering
    public function storeLevering(Request $request, int|string $leverancierId, int|string $productId): RedirectResponse|Response
    {
        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datumEerstVolgendeLevering' => ['required', 'date'],
        ]);

        $result = $this->leverancierProvider->slaLeveringOp($leverancierId, $productId, $validated);

        if (! $result['success']) {
            return Inertia::render('Leverancier/Levering', $result['data']);
        }

        return redirect()->route('leverancier.producten', ['leverancierId' => $result['leverancierId']]);
    }

    // Functie (Opdracht 3 - Wireframe-02): Toont Overzicht Leveranciers met server-side pagination (max 4 records)
    public function wijzigenIndex(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Leverancier/WijzigenIndex', $this->leverancierProvider->getWijzigenOverzichtData($page, 4));
    }

    // Functie (Opdracht 3 - Wireframe-03): Toont Leverancier Details van de geselecteerde leverancier
    public function details(int|string $leverancierId): Response
    {
        return Inertia::render('Leverancier/Details', $this->leverancierProvider->getLeverancierDetailsData($leverancierId));
    }

    // Functie (Opdracht 3 - Wireframe-04): Toont formulier Wijzig Leveranciergegevens
    public function edit(int|string $leverancierId): Response
    {
        return Inertia::render('Leverancier/Edit', $this->leverancierProvider->getLeverancierDetailsData($leverancierId));
    }

    // Functie (Opdracht 3 - Scenario 01 & Scenario 02): Verwerkt het opslaan van gewijzigde leveranciergegevens
    public function update(Request $request, int|string $leverancierId): Response
    {
        $validated = $request->validate([
            'naam' => ['required', 'string', 'max:50'],
            'contactpersoon' => ['required', 'string', 'max:50'],
            'leveranciernummer' => ['required', 'string', 'max:20'],
            'mobiel' => ['required', 'string', 'max:15'],
            'straat' => ['required', 'string', 'max:100'],
            'huisnummer' => ['required', 'string', 'max:10'],
            'postcode' => ['required', 'string', 'max:10'],
            'stad' => ['required', 'string', 'max:50'],
        ]);

        $result = $this->leverancierProvider->wijzigLeverancier($leverancierId, $validated);

        return Inertia::render('Leverancier/Edit', $result['data']);
    }
}
