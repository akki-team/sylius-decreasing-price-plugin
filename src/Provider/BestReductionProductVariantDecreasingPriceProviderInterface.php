<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Provider;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\ProductVariantInterface;

interface BestReductionProductVariantDecreasingPriceProviderInterface
{
    public function getDecreasingPrice(ProductVariantDecreasingPricesAwareInterface&ProductVariantInterface $variant, ChannelInterface $channel): ?ProductVariantDecreasingPriceInterface;
}