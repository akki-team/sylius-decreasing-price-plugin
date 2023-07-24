<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Provider;

use Akki\Plugin\SyliusDecreasingPricePlugin\Calculator\ProductVariantDecreasingPriceCalculatorInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\ProductVariantInterface;

final class BestReductionProductVariantDecreasingPriceProvider implements BestReductionProductVariantDecreasingPriceProviderInterface
{
    public function __construct(
        private readonly ProductVariantDecreasingPriceCalculatorInterface $calculator,
    )
    {
    }

    public function getDecreasingPrice(ProductVariantDecreasingPricesAwareInterface&ProductVariantInterface $variant, ChannelInterface $channel): ?ProductVariantDecreasingPriceInterface
    {
        if (false === $variant->hasDecreasingPrices()) {
            return null;
        }

        if (false === $variant->hasChannelPricingForChannel($channel)) {
            return null;
        }

        $defaultPrice = $variant->getChannelPricingForChannel($channel)->getPrice();

        $bestProductVariantDecreasingPrice = null;
        $bestPrice = null;

        foreach ($variant->getDecreasingPrices() as $productVariantDecreasingPrice) {

            if (null === $bestProductVariantDecreasingPrice) {
                $bestProductVariantDecreasingPrice = $productVariantDecreasingPrice;
                $bestPrice = $this->calculator->calculate($productVariantDecreasingPrice, $defaultPrice);
                continue;
            }


            $newPrice = $this->calculator->calculate($productVariantDecreasingPrice, $defaultPrice);

            if ($newPrice < $bestPrice) {
                $bestProductVariantDecreasingPrice = $productVariantDecreasingPrice;
                $bestPrice = $newPrice;
            }

        }

        return $bestProductVariantDecreasingPrice;
    }
}