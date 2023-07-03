<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Provider;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Doctrine\Common\Collections\Criteria;

final class DefaultProductVariantDecreasingPriceProvider implements ProductVariantDecreasingPriceProviderInterface
{
    public function getDecreasingPrice(ProductVariantDecreasingPricesAwareInterface $variant, int $quantity): ?ProductVariantDecreasingPriceInterface
    {
        if (false === $variant->hasDecreasingPrices()) {
            return null;
        }

        $criteria = new Criteria();

        $criteria
            ->andWhere(Criteria::expr()->lte('minimumQuantity', $quantity))
            ->orderBy(['minimumQuantity' => Criteria::DESC]);

        $decreasingPrice = $variant
            ->getDecreasingPrices()
            ->matching($criteria)
            ->first();

        return false !== $decreasingPrice ? $decreasingPrice : null;
    }

}