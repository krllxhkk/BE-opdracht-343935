<?php

namespace Tests\Unit;

use App\Models\Leverancier;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class LeverancierTest extends TestCase
{
    public function test_de_bron_wijziging_wordt_niet_doorgevoerd(): void
    {
        $model = new Leverancier();

        $data = [
            'Naam' => 'De Bron',
            'ContactPersoon' => 'Test persoon',
            'LeverancierNummer' => 'TEST123',
            'Mobiel' => '06-39398825',
            'Straat' => 'Teststraat',
            'Huisnummer' => '1',
            'Postcode' => '1234AB',
            'Stad' => 'Utrecht',
        ];

        $resultaat = $model->wijzigLeverancier(2, $data);

        $this->assertFalse($resultaat);
    }

    public function test_wijziging_geeft_false_bij_database_storing(): void
    {
        $connection = \Mockery::mock();

        DB::shouldReceive('connection')
            ->once()
            ->andReturn($connection);

        $connection->shouldReceive('getPdo')
            ->once()
            ->andThrow(new PDOException('Database storing'));

        $model = new Leverancier();

        $data = [
            'Naam' => 'Test Leverancier',
            'ContactPersoon' => 'Test persoon',
            'LeverancierNummer' => 'TEST123',
            'Mobiel' => '06-39398825',
            'Straat' => 'Teststraat',
            'Huisnummer' => '1',
            'Postcode' => '1234AB',
            'Stad' => 'Utrecht',
        ];

        $resultaat = $model->wijzigLeverancier(1, $data);

        $this->assertFalse($resultaat);
    }
}
