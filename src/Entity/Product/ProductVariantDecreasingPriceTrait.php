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

    public function getDecreasingPriceByQuantity(int $quantity): ?ProductVariantDecreasingPriceInterface
    {
        if (false === $this->hasDecreasingPrices()) {
            return null;
        }

        $decreasingPrice = $this
            ->getDecreasingPricesByQuantity($quantity)
            ->matching(Criteria::create()->orderBy(['minimumQuantity' => Criteria::DESC]))
            ->first();

        return false !== $decreasingPrice ? $decreasingPrice : null;
    }

    public function getDecreasingPricesByQuantity(int $quantity): Collection|ArrayCollection|array
    {
        $criteria = new Criteria();

        $criteria
            ->andWhere(Criteria::expr()->lte('minimumQuantity', $quantity))
            ->orderBy(['minimumQuantity' => Criteria::ASC]);

        return $this->getDecreasingPrices()->matching($criteria);
    }

    public function getNextDecreasingPrice(int $quantity): ?ProductVariantDecreasingPriceInterface
    {
        $decreasingPrice = $this
            ->getNextDecreasingPrices($quantity)
            ->first();

        return false !== $decreasingPrice ? $decreasingPrice : null;
    }

    public function getNextDecreasingPrices(int $quantity): Collection|ArrayCollection|array
    {
        $criteria = new Criteria();

        $criteria
            ->andWhere(Criteria::expr()->gt('minimumQuantity', $quantity))
            ->orderBy(['minimumQuantity' => Criteria::ASC]);

        return $this->getDecreasingPrices()->matching($criteria);
    }
}