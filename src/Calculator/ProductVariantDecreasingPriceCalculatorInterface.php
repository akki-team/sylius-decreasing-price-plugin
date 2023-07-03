<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Calculator;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;

interface ProductVariantDecreasingPriceCalculatorInterface
{
    public function calculate(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice, int $originalPrice): int;

    public function support(ProductVariantDecreasingPriceInterface $productVariantDecreasingPrice): bool;
}