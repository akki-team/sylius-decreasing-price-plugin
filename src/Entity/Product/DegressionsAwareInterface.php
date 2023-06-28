<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusPriceDegressionPlugin\Entity\Product;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

interface DegressionsAwareInterface
{
    public function getPriceDegressions(): Collection|ArrayCollection|array;

    public function hasPriceDegression(): bool;

    public function getPriceDegression(int $quantity): ?ProductVariantDegressionInterface;
}