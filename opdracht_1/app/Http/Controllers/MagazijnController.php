<?php

namespace App\Http\Controllers;

use App\Providers\MagazijnProvider;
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

    // Functie: Toont Overzicht Magazijn Jamin gesorteerd op barcode
    public function index(): Response
    {
        return Inertia::render('Magazijn/Index', $this->magazijnProvider->getOverzichtData());
    }

    // Functie: Toont leveringsinformatie van een specifiek product (US1 Scenario 01 & 02)
    public function levering(int|string $productId): Response
    {
        return Inertia::render('Magazijn/Levering', $this->magazijnProvider->getLeveringData($productId));
    }

    // Functie: Toont allergeneninformatie van een specifiek product (US2 Scenario 01 & 02)
    public function allergenen(int|string $productId): Response
    {
        return Inertia::render('Magazijn/Allergenen', $this->magazijnProvider->getAllergenenData($productId));
    }
}
