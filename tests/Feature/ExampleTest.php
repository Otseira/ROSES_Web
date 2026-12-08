<?php

namespace Tests\Feature;

use App\Models\PengaturanAplikasi;
use Tests\Concerns\BuildsSqliteTestSchema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use BuildsSqliteTestSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildSqliteSchema();

        PengaturanAplikasi::create([
            'nama_instansi' => 'RSKB Ropanasuri',
            'latitude'      => '-0.947110',
            'longitude'     => '100.417180',
            'radius_meter'  => 100,
        ]);
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
