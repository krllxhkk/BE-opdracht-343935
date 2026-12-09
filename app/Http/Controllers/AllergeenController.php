<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    // Toon het overzicht van producten met allergenen.
    public function overzicht(Request $request): View
    {
        $allergeenModel = new Allergeen();

        // Haal alle allergenen op voor de keuzelijst.
        $allergenen = $allergeenModel->getAllergenen();

        // Controleer het gekozen allergeen.
        $validated = $request->validate([
            'allergeen' => ['nullable', 'integer', 'exists:allergeen,Id'],
        ]);

        $allergeenId = $validated['allergeen'] ?? null;

        // Haal de producten op.
        $producten = collect(
            $allergeenModel->getProductenMetAllergenen($allergeenId)
        );

        // Toon maximaal 4 producten per pagina.
        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $perPagina = 4;

        $productenPagina = $producten->forPage($pagina, $perPagina);

        $producten = new LengthAwarePaginator(
            $productenPagina,
            $producten->count(),
            $perPagina,
            $pagina,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('allergeen.overzicht', [
            'allergenen' => $allergenen,
            'producten' => $producten,
            'gekozenAllergeen' => $allergeenId,
        ]);
    }

    // Toon de allergeneninformatie van een product.
    public function show(int $productId): View
    {
        $product = \Illuminate\Support\Facades\DB::table('product')
            ->where('Id', $productId)
            ->first();

        $allergenen = \Illuminate\Support\Facades\DB::table('productperallergeen')
            ->join(
                'allergeen',
                'productperallergeen.AllergeenId',
                '=',
                'allergeen.Id'
            )
            ->where('productperallergeen.ProductId', $productId)
            ->select('allergeen.Naam', 'allergeen.Omschrijving')
            ->orderBy('allergeen.Naam', 'asc')
            ->get();

        if ($allergenen->isEmpty()) {
            return view('allergeen.geen-allergenen', [
                'product' => $product,
            ]);
        }

        return view('allergeen.index', [
            'product' => $product,
            'allergenen' => $allergenen,
        ]);
    }

    // Toon de leveranciersgegevens van een product.
    public function leverancier(int $productId): View
    {
        $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'SELECT
                l.Naam AS LeverancierNaam,
                l.ContactPersoon,
                l.Mobiel,
                c.Stad,
                c.Straat,
                c.Huisnummer
             FROM productperleverancier ppl
             INNER JOIN leverancier l
                ON l.Id = ppl.LeverancierId
             LEFT JOIN contact c
                ON c.Id = l.ContactId
             WHERE ppl.ProductId = ?
             ORDER BY ppl.DatumLevering DESC
             LIMIT 1'
        );

        $statement->execute([$productId]);

        $leverancier = $statement->fetch(\PDO::FETCH_ASSOC);

        $statement->closeCursor();

        if (!$leverancier) {
            abort(404, 'Geen leverancier gevonden voor dit product.');
        }

        return view('allergeen.leverancier', [
            'leverancier' => $leverancier,
        ]);
    }

}
