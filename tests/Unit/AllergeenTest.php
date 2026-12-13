<?php

namespace Tests\Unit;

use App\Models\Allergeen;
use Illuminate\Support\Facades\DB;
use PDO;
use Tests\TestCase;

class AllergeenTest extends TestCase
{
    private function maakTestDatabase(): PDO
    {
        $pdo = new PDO('sqlite::memory:');

        $pdo->exec("
            CREATE TABLE allergeen (
                Id INTEGER PRIMARY KEY,
                Naam TEXT,
                Omschrijving TEXT,
                IsActief INTEGER
            )
        ");

        $pdo->exec("
            CREATE TABLE product (
                Id INTEGER PRIMARY KEY,
                Naam TEXT,
                IsActief INTEGER
            )
        ");

        $pdo->exec("
            CREATE TABLE productperallergeen (
                Id INTEGER PRIMARY KEY,
                ProductId INTEGER,
                AllergeenId INTEGER,
                IsActief INTEGER
            )
        ");

        $pdo->exec("
            CREATE TABLE magazijn (
                Id INTEGER PRIMARY KEY,
                ProductId INTEGER,
                AantalAanwezig INTEGER,
                IsActief INTEGER
            )
        ");

        $connection = \Mockery::mock();
        $connection->shouldReceive('getPdo')
            ->andReturn($pdo);

        DB::shouldReceive('connection')
            ->andReturn($connection);

        return $pdo;
    }

    public function test_get_allergenen_geeft_actieve_allergenen_op_alfabetische_volgorde(): void
    {
        $pdo = $this->maakTestDatabase();

        $pdo->exec("
            INSERT INTO allergeen (Id, Naam, Omschrijving, IsActief)
            VALUES
                (1, 'Soja', 'Soja omschrijving', 1),
                (2, 'Lactose', 'Lactose omschrijving', 1),
                (3, 'Gluten', 'Gluten omschrijving', 0)
        ");

        $model = new Allergeen();

        $resultaat = $model->getAllergenen();

        $this->assertCount(2, $resultaat);
        $this->assertSame('Lactose', $resultaat[0]['Naam']);
        $this->assertSame('Soja', $resultaat[1]['Naam']);
    }

    public function test_get_producten_met_allergenen_filtert_op_geselecteerd_allergeen(): void
    {
        $pdo = $this->maakTestDatabase();

        $pdo->exec("
            INSERT INTO allergeen (Id, Naam, Omschrijving, IsActief)
            VALUES
                (4, 'Lactose', 'Bevat lactose', 1),
                (5, 'Soja', 'Bevat soja', 1)
        ");

        $pdo->exec("
            INSERT INTO product (Id, Naam, IsActief)
            VALUES
                (1, 'Zachte Drop', 1),
                (2, 'Kruis Drop', 1),
                (3, 'Drop ninja’s', 1)
        ");

        $pdo->exec("
            INSERT INTO productperallergeen (Id, ProductId, AllergeenId, IsActief)
            VALUES
                (1, 1, 4, 1),
                (2, 2, 4, 1),
                (3, 3, 5, 1)
        ");

        $model = new Allergeen();

        $resultaat = $model->getProductenMetAllergenen(4);

        $this->assertCount(2, $resultaat);
        $this->assertSame('Kruis Drop', $resultaat[0]['ProductNaam']);
        $this->assertSame('Zachte Drop', $resultaat[1]['ProductNaam']);
        $this->assertSame('Lactose', $resultaat[0]['AllergeenNaam']);
    }
}
