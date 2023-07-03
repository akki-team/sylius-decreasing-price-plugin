<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product;

use Sylius\Component\Core\Model\ProductVariant;
use Sylius\Component\Resource\Model\ResourceInterface;

interface ProductVariantDecreasingPriceInterface extends ResourceInterface
{
    const PERCENTAGE = 'percentage';
    const AMOUNT = 'amount';
    const NEW_PRICE = 'new_price';

    public function getVariant(): ProductVariant;

    public function setVariant(ProductVariant $variant): void;

    public function getMinimumQuantity(): int;

    public function setMinimumQuantity(int $minimumQuantity): void;

    public function getType(): string;

    public function setType(string $type): void;

    public function getReduction(): ?int;

    public function hasReduction(): bool;

    public function setReduction(int $reduction): void;
}