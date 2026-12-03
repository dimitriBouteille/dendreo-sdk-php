# Services

Each resource of the API has its own service, in the `Dbout\DendreoSdk\Api` namespace: `ParticipantsApi`, `EntreprisesApi`... The [Resources](../resources/index.md) section lists them, with their methods, filters and fields.

All services work the same way. They are created with the [client](../getting-started/quick-start.md):

```php
use Dbout\DendreoSdk\Api\ParticipantsApi;

$participants = new ParticipantsApi($client);
```

## List

`index()` returns one page of results. Filters are set on a filter object (`ParticipantFilter`, `EntrepriseFilter`...), `include` loads related resources, `sort` sorts the list (prefix a field by `-` for a descending order):

```php
use Dbout\DendreoSdk\Model\ParticipantFilter;

$filter = (new ParticipantFilter())
    ->setNom('Dupont')
    ->setId([12, 15])                                   // several values
    ->setCreatedAt(['>=2026-01-01', '<=2026-12-31']);   // date filters accept an operator: >=, <=, >, <, =, <>

$result = $participants->index(
    filter: $filter,
    include: ['entreprise', 'centres'],
    sort: ['-created_at'],
    page: 1,
    per_page: 50,                                       // 15 by default, 100 at most
);

foreach ($result->getData() as $participant) {
    echo $participant->getPrenom() . ' ' . $participant->getNom();
}
```

The filters, `include` and `sort` values of each resource are listed on its page, in [Resources](../resources/index.md). A value that is not allowed throws a `BadRequestException`: this is the case of most `include` values of the API v1 (`modules`, `participants`, `formateurs`...), the error message gives the endpoint that replaces them.

### Relations

The relations loaded with `include` are typed in the models, for example `$participant->getEntreprise()` with `include: ['entreprise']`. Without the `include`, they are `null`.

### Pagination

To go through every page, follow `links.next` until it is `null`:

```php
$page = 1;
do {
    $result = $participants->index(filter: $filter, page: $page++, per_page: 100);
    foreach ($result->getData() as $participant) {
        // ...
    }
} while ($result->getLinks()->getNext() !== null);
```

## Retrieve

```php
$participant = $participants->show(42, include: ['entreprise'])->getData();
```

## Create

```php
use Dbout\DendreoSdk\Model\ParticipantsStoreRequest;

$request = (new ParticipantsStoreRequest())
    ->setIdEntreprise('7')
    ->setNom('Dupont')
    ->setPrenom('Marie')
    ->setStatutBpf(ParticipantsStoreRequest::STATUT_BPF_SALARIE)
    ->setEmail('marie.dupont@example.com');

$participant = $participants->store($request)->getData();
```

The request is validated before being sent: a missing required field throws an `InvalidArgumentException` listing the invalid properties.

## Update, delete, restore

```php
use Dbout\DendreoSdk\Model\ParticipantsUpdateRequest;

$participants->update(42, (new ParticipantsUpdateRequest())->setPortable('0601020304'));
$participants->destroy(42);
$participants->restore(42);
```

## Extending a service

Services can be extended, for example to add your own shortcuts:

```php
use Dbout\DendreoSdk\Api\ParticipantsApi;
use Dbout\DendreoSdk\Model\ParticipantFilter;

class MyParticipantsApi extends ParticipantsApi
{
    public function findByEmail(string $email): array
    {
        return $this->index(filter: (new ParticipantFilter())->setEmail($email))->getData();
    }
}

$participants = new MyParticipantsApi($client);
```
