# Quick start

## Create the client

Create a `Client` once, with your credentials. It is then given to every service:

```php
use Dbout\DendreoSdk\Client;
use Dbout\DendreoSdk\Config;

$client = new Client(
    (new Config())
        ->setApiKey('the-api-key')     // sent as `Authorization: Bearer the-api-key`
        ->setUsername('my-account')    // sent as the `of` header
);
```

`Config` also accepts:

| Method              | Default                   | Description                        |
|---------------------|---------------------------|------------------------------------|
| `setTimeout(float)` | `30`                      | Request timeout, in seconds        |
| `setProxy(?string)` | `null`                    | Proxy, e.g. `http://my-proxy:3128` |
| `setHost(string)`   | `https://api.dendreo.com` | API host                           |

### Your own Guzzle client

You can give your own [Guzzle](https://docs.guzzlephp.org) client (middlewares, retries, logs...) as the second argument of the `Client`. The `timeout` and `proxy` options of `Config` then have to be set on your client:

```php
$client = new Client($config, new \GuzzleHttp\Client(['timeout' => 10]));
```

## Make your first calls

Each resource of the API has its own service, see [Resources](../resources/index.md). For example with the participants:

```php
use Dbout\DendreoSdk\Api\ParticipantsApi;
use Dbout\DendreoSdk\Model\ParticipantFilter;
use Dbout\DendreoSdk\Model\ParticipantsStoreRequest;

$participants = new ParticipantsApi($client);

// List
$result = $participants->index(filter: (new ParticipantFilter())->setNom('Dupont'));
foreach ($result->getData() as $participant) {
    echo $participant->getPrenom() . ' ' . $participant->getNom();
}

// Retrieve
$participant = $participants->show(42)->getData();

// Create
$participant = $participants->store(
    (new ParticipantsStoreRequest())
        ->setIdEntreprise('7')
        ->setNom('Dupont')
        ->setPrenom('Marie')
        ->setStatutBpf(ParticipantsStoreRequest::STATUT_BPF_SALARIE)
)->getData();
```

Next, see [Services](../guide/services.md) for the filters, the relations and the pagination.
