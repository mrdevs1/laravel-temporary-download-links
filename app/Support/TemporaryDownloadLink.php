
<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;
use InvalidArgumentException;

class TemporaryDownloadLink
{
    /**
     * Generate a temporary signed download URL.
     */
    public static function generate(
        string $routeName,
        array $parameters = [],
        int $expirationMinutes = 30
    ): string {
        if ($expirationMinutes < 1) {
            throw new InvalidArgumentException(
                'Expiration must be at least one minute.'
            );
        }

        return URL::temporarySignedRoute(
            $routeName,
            now()->addMinutes($expirationMinutes),
            $parameters
        );
    }
}
