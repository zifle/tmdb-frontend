<?php

namespace Tests\Feature;

use App\Library\TMDB\TMDB;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TmdbTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function testAuthentication(): void
    {
        $tmdb = new TMDB();
        $response = $tmdb->callAPI('authentication');

        $this->assertArrayHasKey('success', $response);
        $this->assertEquals(true, $response['success']);
    }

    public function testAccessTokenSet(): void
    {
        $tmdb = new TMDB();

        $this->assertNotEmpty($tmdb->getAccessToken());
    }

    public function testDetails():void
    {
        $tmdb = new TMDB();

        $this->assertFalse(Cache::has('TMDB_details'));
        $details = $tmdb->getDetails();
        $this->assertArrayHasKey('images', $details);
        $this->assertArrayHasKey('change_keys', $details);

        $this->assertTrue(Cache::has('TMDB_details'));
    }
}
