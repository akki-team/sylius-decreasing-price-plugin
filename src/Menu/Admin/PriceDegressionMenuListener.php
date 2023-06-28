<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusPriceDegressionPlugin\Menu\Admin;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class PriceDegressionMenuListener
{
    public function addPriceDegression(MenuBuilderEvent $event): void
    {
        $menu = $event->getMenu();
        $configurationMenu = $menu->getChild('marketing');
        $configurationMenu
            ->addChild('channel_pools', ['route' => 'akki_admin_product_variant_degression_index'])
            ->setLabel('akki.ui.product_variant_degression.label')
            ->setLabelAttribute('icon', 'sort amount down');
    }
}