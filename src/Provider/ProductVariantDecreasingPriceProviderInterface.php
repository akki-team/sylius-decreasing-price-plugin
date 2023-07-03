<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Provider;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;

interface ProductVariantDecreasingPriceProviderInterface
{
    public function getDecreasingPrice(ProductVariantDecreasingPricesAwareInterface $variant, int $quantity): ?ProductVariantDecreasingPriceInterface;
}