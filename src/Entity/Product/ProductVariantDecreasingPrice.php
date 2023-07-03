<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Core\Model\ProductVariant;

class ProductVariantDecreasingPrice implements ProductVariantDecreasingPriceInterface
{
    protected ?int $id;

    protected ProductVariant $variant;

    protected int $minimumQuantity;

    protected string $type = 'percentage';

    protected ?int $percentageReduction = null;

    protected ?int $amountReduction = null;

    public function getId(): int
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

    public function getReduction(): ?int
    {
        return $this->type === 'percentage' ? $this->percentageReduction : $this->amountReduction;
    }

    public function hasReduction(): bool
    {
        return null !== $this->getReduction();
    }

    public function setReduction(int $reduction): void
    {
        if ($this->type === 'percentage') {
            $this->percentageReduction = $reduction;
            $this->amountReduction = null;
        } else {
            $this->amountReduction = $reduction;
            $this->percentageReduction = null;
        }
    }
}