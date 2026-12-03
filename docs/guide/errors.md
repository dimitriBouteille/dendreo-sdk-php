# Errors

Every error throws an exception extending `Dbout\DendreoSdk\ApiException`, with the message returned by Dendreo:

| HTTP status | Exception                                             |
|-------------|-------------------------------------------------------|
| No response | `Dbout\DendreoSdk\Exception\ConnectionException`      |
| 400         | `Dbout\DendreoSdk\Exception\BadRequestException`      |
| 401         | `Dbout\DendreoSdk\Exception\AuthenticationException`  |
| 403         | `Dbout\DendreoSdk\Exception\ForbiddenException`       |
| 404         | `Dbout\DendreoSdk\Exception\NotFoundException`        |
| 409         | `Dbout\DendreoSdk\Exception\ConflictException`        |
| 422         | `Dbout\DendreoSdk\Exception\ValidationException`      |
| 429         | `Dbout\DendreoSdk\Exception\RateLimitException`       |
| 5xx         | `Dbout\DendreoSdk\Exception\ServerException`          |

```php
use Dbout\DendreoSdk\ApiException;
use Dbout\DendreoSdk\Exception\NotFoundException;
use Dbout\DendreoSdk\Exception\RateLimitException;
use Dbout\DendreoSdk\Exception\ValidationException;

try {
    $participants->store($request);
} catch (ValidationException $e) {
    $e->getErrors();            // ['email' => ['Cet email est déjà utilisé.']]
} catch (NotFoundException $e) {
    // ...
} catch (RateLimitException $e) {
    $e->getRetryAfter();        // seconds to wait, when the API sends the `Retry-After` header
} catch (ApiException $e) {
    $e->getCode();              // HTTP status
    $e->getResponseBody();
}
```

## Invalid requests

The requests are validated before being sent: a missing required field throws an `InvalidArgumentException` listing the invalid properties, without calling the API.

## Rate limits

The API allows 100 requests per 10 seconds and 100,000 requests per day (the monthly limit depends on your subscription), see the [rate limits](https://api.dendreo.com/docs-api/v2/). Over the limit, a `RateLimitException` is thrown.
