<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\OrderProcessor;

use Akki\Plugin\SyliusDecreasingPricePlugin\Calculator\ProductVariantDecreasingPriceCalculatorInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Akki\Plugin\SyliusDecreasingPricePlugin\Provider\ProductVariantDecreasingPriceProviderInterface;
use Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Component\Core\Model\OrderItemInterface;
use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;

final class ProductDecreasingPriceOrderProcessor implements OrderProcessorInterface
{
    public function __construct(
        private readonly ProductVariantPricesCalculatorInterface          $productVariantPricesCalculator,
        private readonly ProductVariantDecreasingPriceProviderInterface   $productVariantDecreasingPriceProvider,
        private readonly ProductVariantDecreasingPriceCalculatorInterface $productVariantDecreasingPriceCalculator,
    )
    {
    }

    public function process(OrderInterface $order): void
    {
        /** @var OrderItemInterface[] $items */
        $items = $order->getItems();

        foreach ($items as $item) {
            $variant = $item->getVariant();

            if (true === $item->isImmutable()) {
                continue;
            }

            if (false === $variant instanceof ProductVariantDecreasingPricesAwareInterface) {
                continue;
            }

            $productVariantDecreasingPrice = $this->productVariantDecreasingPriceProvider->getDecreasingPrice($variant, $item->getQuantity());

            if (null === $productVariantDecreasingPrice) {
                continue;
            }

            if (false === $this->productVariantDecreasingPriceCalculator->support($productVariantDecreasingPrice)) {
                continue;
            }

            $context = ['channel' => $order->getChannel()];

            $productVariantPrice = $this->productVariantPricesCalculator->calculate($variant, $context);
            $productVariantPrice = $this->productVariantDecreasingPriceCalculator->calculate($productVariantDecreasingPrice, $productVariantPrice);

            $item->setUnitPrice($productVariantPrice);
        }
    }

}