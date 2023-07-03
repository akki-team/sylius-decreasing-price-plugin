<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Calculator;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

final class PercentageProductVariantDecreasingPriceCalculator implements ProductVariantDecreasingPriceCalculatorInterface
{
    public function calculate(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice, int $originalPrice): int
    {
        return (int)($originalPrice * (1 - $productVariantDecreasingPrice->getReduction() / 100));
    }

    public function support(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice): bool
    {
        return ProductVariantDecreasingPriceInterface::PERCENTAGE === $productVariantDecreasingPrice->getType();
    }

}