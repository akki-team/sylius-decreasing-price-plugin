<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusPriceDegressionPlugin\OrderProcessor;

use Akki\Plugin\SyliusPriceDegressionPlugin\Entity\Product\DegressionsAwareInterface;
use Sylius\Component\Core\Calculator\ProductVariantPricesCalculatorInterface;
use Sylius\Component\Core\Model\OrderItemInterface;
use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Component\Order\Processor\OrderProcessorInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;

final class ProductDegressionOrderProcessor implements OrderProcessorInterface
{
    public function __construct(
        private readonly ProductVariantPricesCalculatorInterface $productVariantPricesCalculator,
        private readonly RepositoryInterface                     $productVariantDegressionRepository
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

            if (false === $variant instanceof DegressionsAwareInterface) {
                continue;
            }

            $priceDegression = $variant->getPriceDegression($item->getQuantity());

            if (null === $priceDegression) {
                continue;
            }

            $context = ['channel' => $order->getChannel()];

            $price = $this->productVariantPricesCalculator->calculate($variant, $context);

            if ($priceDegression->getType() === 'percentage') {
                $price = $price * (1 - $priceDegression->getReduction() / 100);
            } else {
                $price = $price - $priceDegression->getReduction();
            }

            $item->setUnitPrice((int)$price);
        }
    }

}