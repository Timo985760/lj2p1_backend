<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use PDO;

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

    // Functie: Roept Stored Procedure sp_GetProductsByLeverancier aan (gesorteerd op voorraad aflopend)
    public function getGeleverdeProductenByLeverancier(int $leverancierId): ?object
    {
        $leverancier = $this->getLeverancierById($leverancierId);

        if (!$leverancier) {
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

    // Functie: Roept Stored Procedure sp_GetProductLeverancierInfo aan voor Wireframe-04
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
