<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusPriceDegressionPlugin\Entity\Product;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\Mapping as ORM;

trait ProductVariantDegreasableTrait
{
    /**
     * @ORM\OneToMany(targetEntity="Akki\Plugin\SyliusPriceDegressionPlugin\Entity\Product\ProductVariantDegression", mappedBy="variant")
     */
    protected Collection $priceDegressions;

    public function __construct()
    {
        $this->priceDegressions = new ArrayCollection();
    }

    public function getPriceDegressions(): Collection|ArrayCollection|array
    {
        return $this->priceDegressions;
    }

    public function hasPriceDegression(): bool
    {
        return false === $this->priceDegressions->isEmpty();
    }

    public function getPriceDegression(int $quantity): ?ProductVariantDegressionInterface
    {
        $criteria = new Criteria();

        $criteria
            ->andWhere(Criteria::expr()->lte('minimumQuantity', $quantity))
            ->orderBy(['minimumQuantity' => Criteria::DESC]);

        $degression = $this
            ->priceDegressions
            ->matching($criteria)
            ->first();

        return false !== $degression ? $degression : null;
    }
}