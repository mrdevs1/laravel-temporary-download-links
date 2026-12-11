
# Laravel Temporary Download Links

A reusable helper for generating secure, time-limited URLs in Laravel applications.

This project uses Laravel's temporary signed URL functionality to protect download links from URL manipulation and unauthorized access after expiration.

## Features

- Generate temporary signed URLs.
- Configure link expiration in minutes.
- Protect URLs against parameter modification.
- Validate signatures using Laravel middleware.
- No additional dependencies.

## Requirements

- PHP 8.2+
- Laravel 12.x

## Installation

Copy the following file into your Laravel application:

`app/Support/TemporaryDownloadLink.php`

No additional package installation is required.

## Usage

Import the helper:

```php
use App\Support\TemporaryDownloadLink;
```

### Generate a temporary download link

```php
$url = TemporaryDownloadLink::generate(
    'downloads.show',
    ['file' => 'report.pdf'],
    30
);
```

The generated URL will expire after 30 minutes.

### Protect the download route

Add a named route with the `signed` middleware:

```php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/downloads', function (Request $request) {
    $file = $request->query('file');

    return response()->json([
        'file' => $file,
    ]);
})->name('downloads.show')->middleware('signed');
```

Laravel automatically rejects invalid or expired signed URLs.

### Use the generated URL

```php
return response()->json([
    'download_url' => $url,
]);
```

## Custom expiration

The third argument controls the expiration time in minutes.

```php
$url = TemporaryDownloadLink::generate(
    'downloads.show',
    ['file' => 'invoice.pdf'],
    60
);
```

This link expires after 60 minutes.

## Testing

Run the tests:

```bash
php artisan test --filter=TemporaryDownloadLinkTest
```

## Security Notes

- Use named routes for generating download links.
- Always apply the `signed` middleware to protected routes.
- Do not expose private files through publicly accessible storage paths.
- Check user permissions separately when a file must belong to a specific user.
- Use reasonable expiration periods.
- A signed URL does not automatically provide one-time access or prevent link sharing.

## License

MIT
