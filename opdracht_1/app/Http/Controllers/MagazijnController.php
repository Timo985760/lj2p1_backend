<?php

namespace App\Http\Controllers;

use App\Providers\MagazijnProvider;
use Inertia\Inertia;
use Inertia\Response;

class MagazijnController extends Controller
{
    private MagazijnProvider $magazijnProvider;

    public function __construct(MagazijnProvider $magazijnProvider)
    {
        $this->magazijnProvider = $magazijnProvider;
    }

    public function index(): Response
    {
        return Inertia::render('Magazijn/Index', $this->magazijnProvider->getOverzichtData());
    }

    public function levering(int|string $productId): Response
    {
        return Inertia::render('Magazijn/Levering', $this->magazijnProvider->getLeveringData($productId));
    }

    public function allergenen(int|string $productId): Response
    {
        return Inertia::render('Magazijn/Allergenen', $this->magazijnProvider->getAllergenenData($productId));
    }
}
