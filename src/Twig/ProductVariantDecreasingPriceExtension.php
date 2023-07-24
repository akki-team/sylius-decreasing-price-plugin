<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Twig;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPriceInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Provider\BestReductionProductVariantDecreasingPriceProviderInterface;
use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ProductVariantInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ProductVariantDecreasingPriceExtension extends AbstractExtension
{
    public function __construct(
        private readonly BestReductionProductVariantDecreasingPriceProviderInterface $bestReductionProductVariantDecreasingPriceProvider,
        private readonly ChannelContextInterface                                     $channelContext
    )
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('akki_product_variant_decreasing_price_get_best', [$this, 'getBestDecreasingPrice'])
        ];
    }

    public function getBestDecreasingPrice(ProductVariantInterface&ProductVariantDecreasingPricesAwareInterface $variant): ?ProductVariantDecreasingPriceInterface
    {
        return $this->bestReductionProductVariantDecreasingPriceProvider->getDecreasingPrice($variant, $this->channelContext->getChannel());
    }

}