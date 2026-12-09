<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Allergeen
{
    // Haalt alle allergenen op voor de keuzelijst.
    public function getAllergenen()
    {
        $pdo = DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'SELECT Id, Naam
            FROM allergeen
            WHERE IsActief = 1
            ORDER BY Naam ASC'
        );

        $statement->execute();

        $allergenen = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $statement->closeCursor();

        return $allergenen;
    }

    // Haalt producten met allergenen op.
    public function getProductenMetAllergenen($allergeenId = null)
    {
        $pdo = DB::connection()->getPdo();

        $sql = '
            SELECT
                p.Id AS ProductId,
                p.Naam AS ProductNaam,
                a.Naam AS AllergeenNaam,
                a.Omschrijving AS Omschrijving,
                m.AantalAanwezig
            FROM product p
            INNER JOIN productperallergeen pa
                ON pa.ProductId = p.Id
            INNER JOIN allergeen a
                ON a.Id = pa.AllergeenId
            LEFT JOIN magazijn m
                ON m.ProductId = p.Id
                AND m.IsActief = 1
            WHERE p.IsActief = 1
                AND pa.IsActief = 1
                AND a.IsActief = 1
        ';

        $parameters = [];

        if ($allergeenId !== null) {
            $sql .= ' AND a.Id = ?';
            $parameters[] = $allergeenId;
        }

        $sql .= ' ORDER BY p.Naam ASC';

        $statement = $pdo->prepare($sql);
        $statement->execute($parameters);

        $producten = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $statement->closeCursor();

        return $producten;
    }

}
