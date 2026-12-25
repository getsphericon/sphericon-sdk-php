# Sphericon PHP SDK

A PHP client of Sphericon's external API (`/api`), generated from its OpenAPI document with Kiota.
It needs PHP 8.2 or later.

Generated from Sphericon v0.20.2.

## Install

The package is not on Packagist yet; Composer installs it from GitHub:

```sh
composer config repositories.sphericon vcs https://github.com/getsphericon/sphericon-sdk-php
composer require sphericon/sdk
```

## Connect

Create an API token in the workspace's **Settings → Developers** and keep it on the server.

```php
use Sphericon\Client;
use Sphericon\Generated\Models\UpdateContactInput;

$client = Client::connect(getenv('SPHERICON_API_TOKEN'));
foreach ($client->contacts() as $contact) {
    echo $contact->getId(), PHP_EOL;
}

$contact = $client->api->contacts()->byContactId($id)->get()->wait();
$change = new UpdateContactInput();
$change->setFirstName(null);
$updated = $client->updateContact($id, $change, '"' . $contact->getRevision() . '"');
```

The client calls `https://api.sphericon.app`. **If you host Sphericon yourself, give it your
instance's HTTPS API URL**: `/api` on the app's address, or the root of the API's own host if it has
one. Without it your requests, with the data in them, go to `api.sphericon.app`:

```php
$client = Client::connect($token, 'https://crm.example.com/api');
```

The third argument of `Client::connect` takes Guzzle options.

`contacts()` fetches pages as you iterate. Updating a contact requires its current revision. An
omitted field keeps its value and an explicit null clears it. Other resources are available through
`$client->api`.

Every request carries `Sphericon-Version`, the API version the client was generated against, so an
instance that upgrades does not change what your server is answered.

## Develop

`mise install` brings the tools, `mise run test` runs the checks and `mise run generate` writes
`generated/` again. PHP 8.2 or later and Composer are yours to install. An operation or a type that
is wrong is reported to [Sphericon](https://github.com/getsphericon/sphericon/issues), whose
contract the client is generated from.