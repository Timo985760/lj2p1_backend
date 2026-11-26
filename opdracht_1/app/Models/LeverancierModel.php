<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use PDO;
use Throwable;

// Model (M): Verantwoordelijk voor database operaties met OOP, native PHP PDO en Stored Procedures
class LeverancierModel
{
    private PDO $pdo;

    // Constructor: Initialiseert de native PDO databaseverbinding
    public function __construct()
    {
        $this->pdo = DB::connection()->getPdo();
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    }

    // Functie: Roept Stored Procedure sp_GetAllLeveranciers aan (gesorteerd op aantal verschillende producten aflopend)
    public function getAllLeveranciersWithProductCount(): array
    {
        $sql = 'CALL sp_GetAllLeveranciers()';

        $statement = $this->pdo->prepare($sql);
        $statement->execute();
        $result = $statement->fetchAll();
        $statement->closeCursor();

        return $result;
    }

    // Functie (Opdracht 3): Roept Stored Procedure sp_GetLeveranciersCount aan voor server-side pagination
    public function getLeveranciersCount(): int
    {
        $sql = 'CALL sp_GetLeveranciersCount()';

        $statement = $this->pdo->prepare($sql);
        $statement->execute();
        $row = $statement->fetch();
        $statement->closeCursor();

        return $row ? (int) $row->TotalCount : 0;
    }

    // Functie (Opdracht 3): Roept Stored Procedure sp_GetLeveranciersPaginated aan (max 4 records per pagina)
    public function getLeveranciersPaginated(int $page = 1, int $perPage = 4): object
    {
        $currentPage = max(1, $page);
        $limit = max(1, $perPage);
        $total = $this->getLeveranciersCount();
        $totalPages = max(1, (int) ceil($total / $limit));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $limit;

        $sql = 'CALL sp_GetLeveranciersPaginated(:limit, :offset)';

        $statement = $this->pdo->prepare($sql);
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

    // Functie: Roept Stored Procedure sp_GetLeverancierById aan
    public function getLeverancierById(int $leverancierId): ?object
    {
        $sql = 'CALL sp_GetLeverancierById(:leverancierId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $statement->execute();
        $leverancier = $statement->fetch();
        $statement->closeCursor();

        return $leverancier ?: null;
    }

    // Functie (Opdracht 3): Roept Stored Procedure sp_GetLeverancierDetailsById aan voor Wireframe-03 & Wireframe-04
    public function getLeverancierDetailsById(int $leverancierId): ?object
    {
        $sql = 'CALL sp_GetLeverancierDetailsById(:leverancierId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $statement->execute();
        $details = $statement->fetch();
        $statement->closeCursor();

        return $details ?: null;
    }

    // Functie (Opdracht 3): Roept Stored Procedure sp_UpdateLeverancier aan (Scenario 01 slaagt, Scenario 02 De Bron faalt)
    public function updateLeverancier(int $leverancierId, array $data): bool
    {
        try {
            $sql = 'CALL sp_UpdateLeverancier(:leverancierId, :naam, :contactpersoon, :leveranciernummer, :mobiel, :straat, :huisnummer, :postcode, :stad)';

            $statement = $this->pdo->prepare($sql);
            $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
            $statement->bindValue(':naam', $data['naam'], PDO::PARAM_STR);
            $statement->bindValue(':contactpersoon', $data['contactpersoon'], PDO::PARAM_STR);
            $statement->bindValue(':leveranciernummer', $data['leveranciernummer'], PDO::PARAM_STR);
            $statement->bindValue(':mobiel', $data['mobiel'], PDO::PARAM_STR);
            $statement->bindValue(':straat', $data['straat'], PDO::PARAM_STR);
            $statement->bindValue(':huisnummer', (string) $data['huisnummer'], PDO::PARAM_STR);
            $statement->bindValue(':postcode', $data['postcode'], PDO::PARAM_STR);
            $statement->bindValue(':stad', $data['stad'], PDO::PARAM_STR);
            $statement->execute();

            $row = $statement->fetch();
            $statement->closeCursor();

            return $row && (int) $row->Success === 1;
        } catch (Throwable) {
            return false;
        }
    }

    // Functie: Roept Stored Procedure sp_GetProductsByLeverancier aan (gesorteerd op voorraad aflopend)
    public function getGeleverdeProductenByLeverancier(int $leverancierId): ?object
    {
        $leverancier = $this->getLeverancierById($leverancierId);

        if (! $leverancier) {
            return null;
        }

        $sql = 'CALL sp_GetProductsByLeverancier(:leverancierId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $statement->execute();
        $producten = $statement->fetchAll();
        $statement->closeCursor();

        return (object) [
            'leverancier' => $leverancier,
            'producten' => $producten,
            'hasProducts' => count($producten) > 0,
        ];
    }

    // Functie: Roept Stored Procedure sp_GetProductLeverancierInfo aan voor Wireframe-04 (Opdracht 2)
    public function getProductLeverancierInfo(int $leverancierId, int $productId): ?object
    {
        $sql = 'CALL sp_GetProductLeverancierInfo(:leverancierId, :productId)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $statement->bindValue(':productId', $productId, PDO::PARAM_INT);
        $statement->execute();
        $info = $statement->fetch();
        $statement->closeCursor();

        return $info ?: null;
    }

    // Functie: Roept Stored Procedure sp_AddProductLevering aan (geeft Success = 1 bij actief product, 0 bij inactief product)
    public function addProductLevering(
        int $leverancierId,
        int $productId,
        int $aantal,
        string $datumEerstVolgendeLevering
    ): bool {
        $sql = 'CALL sp_AddProductLevering(:leverancierId, :productId, :aantal, :datumEerstVolgendeLevering)';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $statement->bindValue(':productId', $productId, PDO::PARAM_INT);
        $statement->bindValue(':aantal', $aantal, PDO::PARAM_INT);
        $statement->bindValue(':datumEerstVolgendeLevering', $datumEerstVolgendeLevering, PDO::PARAM_STR);
        $statement->execute();

        $row = $statement->fetch();
        $statement->closeCursor();

        return $row && (int) $row->Success === 1;
    }
}
