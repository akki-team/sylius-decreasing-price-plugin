<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Provider;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

interface DecreasingPriceProviderInterface
{
    public function getDecreasingPrice(): ProductVariantDecreasingPriceInterface;
}