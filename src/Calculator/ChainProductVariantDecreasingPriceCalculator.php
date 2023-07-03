<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Calculator;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

final class ChainProductVariantDecreasingPriceCalculator implements ProductVariantDecreasingPriceCalculatorInterface
{
    public function __construct(
        /** @var ProductVariantDecreasingPriceCalculatorInterface[] $calculators */
        private readonly iterable $calculators
    )
    {
    }

    public function calculate(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice, int $originalPrice): int
    {
        foreach ($this->calculators as $calculator) {
            if (true === $calculator->support($productVariantDecreasingPrice)) {
                return $calculator->calculate($productVariantDecreasingPrice, $originalPrice);
            }
        }

        throw new \Exception(sprintf("No calculator found for %s type.", $productVariantDecreasingPrice->getType()));
    }

    public function support(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice): bool
    {
        foreach ($this->calculators as $calculator) {
            if (true === $calculator->support($productVariantDecreasingPrice)) {
                return true;
            }
        }

        return false;
    }

}