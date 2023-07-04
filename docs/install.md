# Installation

Installez le plugin à votre projet Sylius avec la commande suivante :

```bash
$ composer require akki/sylius-decreasing-price-plugin
```

Après l'installation, vérifiez que le plugin est bien déclaré dans votre projet dans le fichier `config/bundles.php`.
Si ce n'est pas le cas, ajoutez la ligne suivante dans le fichier :

```php
<?php

return [
    ...,
    Akki\Plugin\SyliusDecreasingPricePlugin\AkkiSyliusDecreasingPricePlugin::class => ['all' => true],
];
```

Importer dans le fichier `config/packages/_sylius.yaml` de votre Sylius la configuration du plugin en ajoutant la ligne
suivante :

```yaml
imports:
  - { resource: "@AkkiSyliusDecreasingPricePlugin/Resources/config/config.yaml" }
```

Importer dans le fichier `config/routes/sylius_admin.yaml` de votre Sylius la configuration suivante :

```yaml
akki_decreasing_price_plugin:
  resource: "@AkkiSyliusDecreasingPricePlugin/Resources/config/routing.yaml"
```

Installer la dégressivité sur l'entité `App\Entity\Product\ProductVariant.php` :

```php
<?php

namespace App\Entity\Product;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceTrait;


class ProductVariant extends BaseProductVariant  implements ProductVariantDecreasingPricesAwareInterface
{
    use ProductVariantDecreasingPriceTrait;
}
```

Générer et exécuter les migrations

```bash
$ php bin/console doctrine:migrations:diff
$ php bin/console doctrine:migrations:migrate
```