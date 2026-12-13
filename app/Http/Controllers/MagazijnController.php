<?php

namespace App\Http\Controllers;

use App\Providers\MagazijnProvider;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

// Controller (C): Verantwoordelijk voor het opvangen van HTTP verzoeken voor het magazijn (Opdracht 1)
class MagazijnController extends Controller
{
    private MagazijnProvider $magazijnProvider;

    // Dependency Injection: injecteert MagazijnProvider
    public function __construct(MagazijnProvider $magazijnProvider)
    {
        $this->magazijnProvider = $magazijnProvider;
    }

    // Functie: Toont Overzicht Magazijn Jamin gesorteerd op barcode inclusief paginatie
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Magazijn/Index', $this->magazijnProvider->getOverzichtData($page, 5));
    }

    // Functie: Toont leveringsinformatie van een specifiek product (US1 Scenario 01 & 02)
    public function levering(Request $request, int|string $productId): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Magazijn/Levering', $this->magazijnProvider->getLeveringData($productId, $page, 4));
    }

    // Functie: Toont allergeneninformatie van een specifiek product (US2 Scenario 01 & 02)
    public function allergenen(Request $request, int|string $productId): Response
    {
        $page = max(1, (int) $request->query('page', 1));

        return Inertia::render('Magazijn/Allergenen', $this->magazijnProvider->getAllergenenData($productId, $page, 4));
    }
}
