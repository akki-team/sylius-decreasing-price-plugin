<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\OrderProcessor;

use Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPricesAwareInterface;
use Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Component\Core\Model\OrderItemInterface;
use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;

final class ProductDecreasingPriceOrderProcessor implements OrderProcessorInterface
{
    public function __construct(
        private readonly ProductVariantPricesCalculatorInterface $productVariantPricesCalculator,
        private readonly RepositoryInterface                     $productVariantDecreasingPriceRepository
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

            /*$decreasingPrice = $variant->getDecreasingPrices($item->getQuantity());

            if (null === $decreasingPrice) {
                continue;
            }

            $context = ['channel' => $order->getChannel()];

            $price = $this->productVariantPricesCalculator->calculate($variant, $context);

            if ($decreasingPrice->getType() === 'percentage') {
                $price = $price * (1 - $decreasingPrice->getReduction() / 100);
            } else {
                $price = $price - $decreasingPrice->getReduction();
            }

            $item->setUnitPrice((int)$price);*/
        }
    }

}