<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;

trait ProductVariantDecreasingPriceTrait
{
    /**
     * @ORM\OneToMany(targetEntity="Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product\ProductVariantDecreasingPrice", mappedBy="variant")
     */
    protected Collection $decreasingPrices;

    public function __construct()
    {
        $this->decreasingPrices = new ArrayCollection();
    }

    public function getDecreasingPrices(): Collection|ArrayCollection|array
    {
        return $this->decreasingPrices;
    }

    public function hasDecreasingPrices(): bool
    {
        return false === $this->decreasingPrices->isEmpty();
    }

   /* public function getPriceDegression(int $quantity): ?ProductVariantDecreasingPriceInterface
    {
        $criteria = new Criteria();

        $criteria
            ->andWhere(Criteria::expr()->lte('minimumQuantity', $quantity))
            ->orderBy(['minimumQuantity' => Criteria::DESC]);

        $decreasingPrice = $this
            ->decreasingPrices
            ->matching($criteria)
            ->first();

        return false !== $decreasingPrice ? $decreasingPrice : null;
    }*/
}