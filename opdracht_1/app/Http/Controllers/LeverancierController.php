<?php

namespace App\Http\Controllers;

use App\Providers\LeverancierProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LeverancierController extends Controller
{
    private LeverancierProvider $leverancierProvider;

    public function __construct(LeverancierProvider $leverancierProvider)
    {
        $this->leverancierProvider = $leverancierProvider;
    }

    public function index(): Response
    {
        return Inertia::render('Leverancier/Index', $this->leverancierProvider->getOverzichtData());
    }

    public function producten(int|string $leverancierId): Response
    {
        return Inertia::render('Leverancier/Producten', $this->leverancierProvider->getGeleverdeProductenData($leverancierId));
    }

    public function createLevering(int|string $leverancierId, int|string $productId): Response
    {
        return Inertia::render('Leverancier/Levering', $this->leverancierProvider->getLeveringData($leverancierId, $productId));
    }

    public function storeLevering(Request $request, int|string $leverancierId, int|string $productId): RedirectResponse|Response
    {
        $validated = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datumEerstVolgendeLevering' => ['required', 'date'],
        ]);

        $result = $this->leverancierProvider->slaLeveringOp($leverancierId, $productId, $validated);

        if (!$result['success']) {
            return Inertia::render('Leverancier/Levering', $result['data']);
        }

        return redirect()->route('leverancier.producten', ['leverancierId' => $result['leverancierId']]);
    }
}
