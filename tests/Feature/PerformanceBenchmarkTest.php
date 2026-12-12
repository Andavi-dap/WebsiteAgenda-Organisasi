<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Kegiatan;

class PerformanceBenchmarkTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_dashboard_and_search_performance(): void
    {
        $this->seed(\Database\Seeders\PerformanceTestSeeder::class);
        $start = microtime(true);
        $response = $this->withSession(['user' => ['id' => 1, 'nama' => 'Admin', 'jabatan' => 'Ketua Umum']])->get('/');
        $durationDashboard = (microtime(true) - $start) * 1000;

        $response->assertStatus(200);

        // Benchmark client-side search simulation / query response
        $startSearch = microtime(true);
        $results = Kegiatan::where('nama_kegiatan', 'like', '%Kegiatan%')->take(20)->get();
        $durationSearch = (microtime(true) - $startSearch) * 1000;

        $this->assertNotEmpty($results);

        // Output metrics for reporting
        echo "\n[NFR-01 & NFR-02 Benchmark Metrics]\n";
        echo "- Total Kegiatan in DB: " . Kegiatan::count() . "\n";
        echo "- Dashboard Load Time: " . round($durationDashboard, 2) . " ms\n";
        echo "- Search Query Response Time: " . round($durationSearch, 2) . " ms\n";
    }
}
