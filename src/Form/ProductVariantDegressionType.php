<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusPriceDegressionPlugin\Form;

use Akki\Plugin\SyliusPriceDegressionPlugin\Entity\Product\ProductVariantDegression;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Bundle\ResourceBundle\Form\Type\ResourceAutocompleteChoiceType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

final class ProductVariantDegressionType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('variant', ResourceAutocompleteChoiceType::class,
                [
                    'resource' => 'sylius.product_variant',
                    'multiple' => false,
                    'choice_name' => 'descriptor',
                    'choice_value' => 'code',
                    'constraints' => [
                        new NotBlank(groups: ['sylius']),
                    ],

                ]
            )
            ->add('type', ChoiceType::class, [
                    'choices' => [
                        'Pourcentage #TODO' => 'percentage',
                        'Montant #TODO' => 'amount'
                    ],
                    'constraints' => [
                        new Choice(choices: ['percentage', 'amount'], groups: ['sylius']),
                    ],
                ]
            )
            ->add('minimumQuantity', IntegerType::class, [
                    'constraints' => [
                        new NotBlank(groups: ['sylius']),
                        new PositiveOrZero(groups: ['sylius'])
                    ],
                    'required' => true,
                ]
            )
            ->add('value', IntegerType::class, [
                    'constraints' => [
                        new NotNull(groups: ['sylius']),
                        new PositiveOrZero(groups: ['sylius'])
                    ],
                    'required' => true,
                    'mapped' => false
                ]
            )
            ->add('channels', ChannelChoiceType::class,
                [
                    'multiple' => true,
                    'expanded' => true,
                    'required' => false,
                ]
            );

        $builder->addEventListener(FormEvents::POST_SET_DATA, function (FormEvent $event) {
            $form = $event->getForm();
            /** @var ProductVariantDegression $productVariantDegression */
            $productVariantDegression = $event->getData();

            if (false === $productVariantDegression->hasReduction()) {
                return;
            }

            $reduction = $productVariantDegression->getReduction();

            if ('amount' === $productVariantDegression->getType()) {
                $reduction = $reduction / 100;
            }

            $form->get('value')->setData($reduction);
        });

        $builder->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            /** @var ProductVariantDegression $productVariantDegression */
            $productVariantDegression = $event->getData();
            $reduction = $form->get('value')->getData();

            if ('amount' === $productVariantDegression->getType()) {
                $reduction = $reduction * 100;
            }

            $productVariantDegression->setReduction($reduction);
        });
    }

    public function getBlockPrefix(): string
    {
        return 'akki_product_variant_degression';
    }
}