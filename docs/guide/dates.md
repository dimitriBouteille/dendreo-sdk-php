# Dates

Dates are returned as `\DateTime` objects.

## Date-times: Paris time

The API sends date-times without timezone (`2026-01-31 09:00:00`), in Paris time (`Europe/Paris`): the SDK creates them in this timezone, whatever the default timezone of PHP. The `\DateTime` values sent to the API are converted to Paris time.

```php
$participant = $participants->show(42)->getData();
$participant->getCreatedAt()->getTimezone()->getName(); // "Europe/Paris"
```

## Dates entered in Dendreo: local time of the training centre

The dates entered in Dendreo (start and end of a training session...) are the local time of the training centre, as entered. For a centre outside the Paris timezone, use the wall-clock value and ignore the timezone:

```php
$start = $actionDeFormation->getDateEffectiveDebut()?->format('Y-m-d H:i:s');
```

Some of these dates are returned as strings, in the format of the API: check the type of the field on the page of the resource, in [Resources](../resources/index.md).

## Filters

Date filters expect their values in the timezone of the filtered field, and accept an operator (`>=`, `<=`, `>`, `<`, `=`, `<>`):

```php
$filter = (new ParticipantFilter())->setCreatedAt(['>=2026-01-01', '<=2026-12-31']);
```

See *Dates et fuseau horaire* in the [API documentation](https://api.dendreo.com/docs-api/v2/).
