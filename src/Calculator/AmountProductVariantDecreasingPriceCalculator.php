<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Calculator;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

final class AmountProductVariantDecreasingPriceCalculator implements ProductVariantDecreasingPriceCalculatorInterface
{
    public function calculate(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice, int $originalPrice): int
    {
        return $originalPrice - $productVariantDecreasingPrice->getReduction();
    }

    public function support(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice): bool
    {
        return ProductVariantDecreasingPriceInterface::AMOUNT === $productVariantDecreasingPrice->getType();
    }

}