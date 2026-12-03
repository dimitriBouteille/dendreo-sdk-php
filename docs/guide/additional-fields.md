# Additional fields

The additional fields of your account are returned under their own name, but they are not part of the models: each account has its own. Read them with the array syntax:

```php
$participant = $participants->show(42)->getData();
$value = $participant['my_additional_field'] ?? null;
```

The additional fields can also be used as filters on some lists, see the description of the `index()` method on the page of the resource, in [Resources](../resources/index.md).
