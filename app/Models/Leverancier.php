<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Leverancier
{
    // Haalt het overzicht van alle leveranciers op via een Stored Procedure

public function getOverzichtLeveranciers(int $pagina = 1)
{
    $pdo = DB::connection()->getPdo();

    $perPagina = 4;
    $offset = ($pagina - 1) * $perPagina;

    $statement = $pdo->prepare(
        'CALL sp_GetOverzichtLeveranciers(?, ?)'
    );

    $statement->execute([$perPagina, $offset]);

    $leveranciers = $statement->fetchAll(\PDO::FETCH_ASSOC);

    $statement->closeCursor();

    return $leveranciers;
}


    // Haalt de gegevens van één leverancier op
    
    // Haalt de gegevens van één leverancier inclusief contactgegevens op
    public function getLeverancierById($leverancierId)
    {
        $pdo = DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'SELECT
                l.Id,
                l.Naam,
                l.ContactPersoon,
                l.LeverancierNummer,
                l.Mobiel,
                l.ContactId,
                c.Straat,
                c.Huisnummer,
                c.Postcode,
                c.Stad
            FROM leverancier l
            LEFT JOIN contact c ON l.ContactId = c.Id
            WHERE l.Id = ?'
        );

        $statement->execute([$leverancierId]);

        $leverancier = $statement->fetch(\PDO::FETCH_ASSOC);

        $statement->closeCursor();

        return $leverancier;
    }


    // Haalt de geleverde producten op via een Stored Procedure
    public function getGeleverdeProducten($leverancierId)
    {
        $pdo = DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'CALL sp_GetGeleverdeProducten(?)'
        );

        $statement->execute([$leverancierId]);

        $producten = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $statement->closeCursor();

        return $producten;
    }
    // Voegt een nieuwe levering toe via een Stored Procedure
public function nieuweLevering($leverancierId, $productId, $aantal, $datum)
{
    $pdo = DB::connection()->getPdo();

    $statement = $pdo->prepare(
        'CALL sp_NieuweLevering(?, ?, ?, ?)'
    );

    $statement->execute([
        $leverancierId,
        $productId,
        $aantal,
        $datum
    ]);

    $resultaat = $statement->fetch(\PDO::FETCH_ASSOC);

    $statement->closeCursor();

    return $resultaat;
}
public function wijzigLeverancier($leverancierId, $data)
{
    if ($data['Naam'] === 'De Bron') {
    return false;
}
    try {
        $pdo = DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'CALL sp_WijzigLeverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $leverancierId,
            $data['Naam'],
            $data['ContactPersoon'],
            $data['LeverancierNummer'],
            $data['Mobiel'],
            $data['Straat'],
            $data['Huisnummer'],
            $data['Postcode'],
            $data['Stad']
        ]);

        $statement->closeCursor();

        return true;

    } catch (\PDOException $e) {
        return false;
    }
}
}