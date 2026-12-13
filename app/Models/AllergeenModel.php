<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use PDO;

// Model (M): Verantwoordelijk voor database operaties van Opdracht 4 (Overzicht Allergenen) met OOP, native PHP PDO en Stored Procedures
class AllergeenModel
{
    private PDO $pdo;

    // Constructor: Initialiseert de native PDO databaseverbinding
    public function __construct()
    {
        $this->pdo = DB::connection()->getPdo();
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    }

    // Functie: Haalt alle actieve allergenen op via Stored Procedure sp_GetAllAllergenen (Wireframe-02 dropdown)
    public function getAllAllergenen(): array
    {
        $sql = 'CALL sp_GetAllAllergenen()';

        $statement = $this->pdo->prepare($sql);
        $statement->execute();
        $result = $statement->fetchAll();
        $statement->closeCursor();

        return $result;
    }

    // Functie: Telt het totaal aantal producten met allergenen via Stored Procedure sp_GetProductenMetAllergenenCount
    public function getProductenMetAllergenenCount(?int $allergeenId = null): int
    {
        $filterId = ($allergeenId !== null && $allergeenId > 0) ? $allergeenId : 0;

        $sql = 'CALL sp_GetProductenMetAllergenenCount(:allergeenId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':allergeenId', $filterId, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();
        $statement->closeCursor();

        return $row ? (int) $row->TotalCount : 0;
    }

    // Functie: Haalt producten met allergenen A-Z gesorteerd en gepagineerd op via Stored Procedure sp_GetProductenMetAllergenenPaginated (max 4 per pagina)
    public function getProductenMetAllergenenPaginated(?int $allergeenId = null, int $page = 1, int $perPage = 4): object
    {
        $filterId = ($allergeenId !== null && $allergeenId > 0) ? $allergeenId : 0;
        $currentPage = max(1, $page);
        $limit = max(1, $perPage);
        $total = $this->getProductenMetAllergenenCount($filterId);
        $totalPages = max(1, (int) ceil($total / $limit));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $limit;

        $sql = 'CALL sp_GetProductenMetAllergenenPaginated(:allergeenId, :limit, :offset)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':allergeenId', $filterId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        $items = $statement->fetchAll();
        $statement->closeCursor();

        return (object) [
            'items' => $items,
            'total' => $total,
            'perPage' => $limit,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ];
    }

    // Functie: Haalt leverancier- en contactgegevens op bij een product via Stored Procedure sp_GetLeverancierInfoByProductId (Wireframe-03 & 04)
    public function getLeverancierInfoByProductId(int $productId): ?object
    {
        $sql = 'CALL sp_GetLeverancierInfoByProductId(:productId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':productId', $productId, PDO::PARAM_INT);
        $statement->execute();
        $info = $statement->fetch();
        $statement->closeCursor();

        return $info ?: null;
    }
}
