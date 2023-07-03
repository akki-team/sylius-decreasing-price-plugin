<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusDecreasingPricePlugin\DependencyInjection;

use Akki\Plugin\SyliusDecreasingPricePlugin\Calculator\ProductVariantDecreasingPriceCalculatorInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;

final class AkkiSyliusDecreasingPriceExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $loader = new XmlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.xml');

        $container
            ->registerForAutoconfiguration(ProductVariantDecreasingPriceCalculatorInterface::class)
            ->addTag('akki.sylius_decreasing_price_plugin.calculator.product_variant_decreasing_price_calculator');
    }

}