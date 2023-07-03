<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Calculator;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

final class NewPriceProductVariantDecreasingPriceCalculator implements ProductVariantDecreasingPriceCalculatorInterface
{
    public function calculate(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice, int $originalPrice): int
    {
        return $productVariantDecreasingPrice->getReduction();
    }

    public function support(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice): bool
    {
        return ProductVariantDecreasingPriceInterface::NEW_PRICE === $productVariantDecreasingPrice->getType();
    }

}