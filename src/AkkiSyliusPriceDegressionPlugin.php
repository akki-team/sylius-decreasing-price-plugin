<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusPriceDegressionPlugin;

use Sylius\Bundle\CoreBundle\Application\SyliusPluginTrait;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class AkkiSyliusPriceDegressionPlugin extends Bundle
{
    use SyliusPluginTrait;
}
