<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product;

use Sylius\Component\Core\Model\ProductVariant;

class ProductVariantDecreasingPrice implements ProductVariantDecreasingPriceInterface
{
    protected ?int $id = null;

    protected ProductVariant $variant;

    protected int $minimumQuantity;

    protected string $type = 'percentage';

    protected int $reduction;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVariant(): ProductVariant
    {
        return $this->variant;
    }

    public function setVariant(ProductVariant $variant): void
    {
        $this->variant = $variant;
    }

    public function getMinimumQuantity(): int
    {
        return $this->minimumQuantity;
    }

    public function setMinimumQuantity(int $minimumQuantity): void
    {
        $this->minimumQuantity = $minimumQuantity;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getReduction(): int
    {
        return $this->reduction;
    }

    public function setReduction(int $reduction): void
    {
        $this->reduction = $reduction;
    }
}