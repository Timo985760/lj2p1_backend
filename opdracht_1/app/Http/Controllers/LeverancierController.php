<?php

namespace App\Http\Controllers;

use App\Providers\LeverancierProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

// Controller (C): Verantwoordelijk voor het opvangen van HTTP verzoeken voor leveranciers
class LeverancierController extends Controller
{
    private LeverancierProvider $leverancierProvider;

    // Dependency Injection: Laravel injecteert de LeverancierProvider automatisch in de constructor
    public function __construct(LeverancierProvider $leverancierProvider)
    {
        $this->leverancierProvider = $leverancierProvider;
    }

    // Functie: Toont Wireframe-01 (Overzicht leveranciers gesorteerd op aantal producten)
    public function index(): Response
    {
        return Inertia::render('Leverancier/Index', $this->leverancierProvider->getOverzichtData());
    }

    // Functie: Toont Wireframe-02 & 03 (Geleverde producten per leverancier of redirect bij geen producten)
    public function producten(int|string $leverancierId): Response
    {
        return Inertia::render('Leverancier/Producten', $this->leverancierProvider->getGeleverdeProductenData($leverancierId));
    }

    // Functie: Toont Wireframe-04 (Het formulier om een nieuwe levering toe te voegen)
    public function createLevering(int|string $leverancierId, int|string $productId): Response
    {
        return Inertia::render('Leverancier/Levering', $this->leverancierProvider->getLeveringData($leverancierId, $productId));
    }

    // Functie: Verwerkt het toevoegen van een levering (Scenario 01: opslaan en redirect, Scenario 02: foutmelding bij inactief product)
    public function storeLevering(Request $request, int|string $leverancierId, int|string $productId): RedirectResponse|Response
    {
        // Valideer de formulierinvoer
        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datumEerstVolgendeLevering' => ['required', 'date'],
        ]);

        // Laat de provider de levering toevoegen via het model en stored procedure
        $result = $this->leverancierProvider->slaLeveringOp($leverancierId, $productId, $validated);

        // Als product inactief is (Winegums), toon foutmelding op Wireframe-04
        if (!$result['success']) {
            return Inertia::render('Leverancier/Levering', $result['data']);
        }

        // Bij succes sturen we terug naar het overzicht van geleverde producten
        return redirect()->route('leverancier.producten', ['leverancierId' => $result['leverancierId']]);
    }
}
