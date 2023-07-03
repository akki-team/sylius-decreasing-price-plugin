<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusDecreasingPricePlugin;

use Sylius\Bundle\CoreBundle\Application\SyliusPluginTrait;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class AkkiSyliusDecreasingPricePlugin extends Bundle
{
    use SyliusPluginTrait;
}
