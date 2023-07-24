<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Entity\Product;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

interface ProductVariantDecreasingPricesAwareInterface
{
    public function getDecreasingPrices(): Collection|ArrayCollection|array;

    public function hasDecreasingPrices(): bool;

    public function getDecreasingPriceByQuantity(int $quantity): ?ProductVariantDecreasingPriceInterface;

    public function getDecreasingPricesByQuantity(int $quantity): Collection|ArrayCollection|array;

    public function getNextDecreasingPrice(int $quantity): ?ProductVariantDecreasingPriceInterface;

    public function getNextDecreasingPrices(int $quantity): Collection|ArrayCollection|array;
}