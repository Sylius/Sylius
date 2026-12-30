<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Promotion\Symfony\Form\Type;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Promotion\Model\CatalogPromotionScopeInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

final class CatalogPromotionScopeType extends AbstractResourceType
{
    /** @var array<string, string> */
    private array $scopeTypes = [];

    /** @var array<string, class-string> */
    private array $scopeConfigurationTypes;

    /** @param array<string, AbstractType> $scopeConfigurationTypes */
    public function __construct(
        string $dataClass,
        array $validationGroups,
        iterable $scopeConfigurationTypes,
    ) {
        parent::__construct($dataClass, $validationGroups);

        foreach ($scopeConfigurationTypes as $type => $formType) {
            $this->scopeConfigurationTypes[$type] = $formType::class;
            $this->scopeTypes['sylius.form.catalog_promotion.scope.' . $type] = $type;
        }
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $defaultScopeType = current($this->scopeTypes);
        $defaultScopeConfigurationType = $this->scopeConfigurationTypes[$defaultScopeType];

        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'sylius.ui.type',
                'choices' => $this->scopeTypes,
            ])
            ->add('configuration', $defaultScopeConfigurationType)
        ;

        $builder
            ->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
                $this->addScopeToForm($event);
            })
            ->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
                $this->addScopeToForm($event);
            })
        ;
    }

    public function getBlockPrefix(): string
    {
        return 'sylius_catalog_promotion_scope';
    }

    private function addScopeToForm(FormEvent $event): void
    {
        /** @var CatalogPromotionScopeInterface|array<string, mixed>|null $data */
        $data = $event->getData();
        $form = $event->getForm();

        if ($data === null) {
            return;
        }

        $dataType = $data instanceof CatalogPromotionScopeInterface ? $data->getType() : $data['type'];

        $scopeConfigurationType = $this->scopeConfigurationTypes[$dataType];
        $form->add('configuration', $scopeConfigurationType);
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Form\Type\CatalogPromotionScopeType::class, false)) {
    class_alias(CatalogPromotionScopeType::class, \Sylius\Bundle\PromotionBundle\Form\Type\CatalogPromotionScopeType::class);
}
