
<?php

namespace Tests\Feature;

use App\Support\TemporaryDownloadLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TemporaryDownloadLinkTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/downloads', function (Request $request) {
            return response()->json([
                'file' => $request->query('file'),
            ]);
        })->name('downloads.show')->middleware('signed');
    }

    public function test_it_generates_a_temporary_signed_url(): void
    {
        $url = TemporaryDownloadLink::generate(
            'downloads.show',
            ['file' => 'report.pdf'],
            30
        );

        $this->assertStringContainsString(
            'signature=',
            $url
        );

        $this->assertStringContainsString(
            'expires=',
            $url
        );
    }

    public function test_valid_signed_url_allows_access(): void
    {
        $url = TemporaryDownloadLink::generate(
            'downloads.show',
            ['file' => 'report.pdf'],
            30
        );

        $response = $this->get($url);

        $response->assertOk()
            ->assertJson([
                'file' => 'report.pdf',
            ]);
    }

    public function test_expired_url_is_rejected(): void
    {
        $url = TemporaryDownloadLink::generate(
            'downloads.show',
            ['file' => 'report.pdf'],
            30
        );

        $this->travel(31)->minutes();

        $this->get($url)->assertForbidden();
    }

    public function test_modified_url_is_rejected(): void
    {
        $url = TemporaryDownloadLink::generate(
            'downloads.show',
            ['file' => 'report.pdf'],
            30
        );

        $modifiedUrl = str_replace(
            'report.pdf',
            'other.pdf',
            $url
        );

        $this->get($modifiedUrl)->assertForbidden();
    }

    public function test_zero_expiration_is_rejected(): void
    {
        $this->expectException(
            \InvalidArgumentException::class
        );

        TemporaryDownloadLink::generate(
            'downloads.show',
            ['file' => 'report.pdf'],
            0
        );
    }
}
