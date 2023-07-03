<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\Menu\Admin;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class DecreasingPriceMenuListener
{
    public function addDecreasingPrice(MenuBuilderEvent $event): void
    {
        $menu = $event->getMenu();

        $configurationMenu = $menu->getChild('marketing');
        $configurationMenu
            ->addChild('decreasing_price', ['route' => 'akki_admin_product_variant_decreasing_price_index'])
            ->setLabel('akki.ui.product_variant_decreasing_price.label')
            ->setLabelAttribute('icon', 'sort amount down');
    }
}