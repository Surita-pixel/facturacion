<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

class SueldoMSectorialType extends AbstractType {

    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder
                ->add('sector', 'text', array(
                    'label' => 'Sector'
                ))
                ->add('subsector', 'text', array(
                    'label' => 'Subsector'
                ))
                ->add('monto', 'text', array(
                    'label' => 'Monto'
                ))
        ;
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\SueldoMSectorial'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_sueldoMSectorial';
    }

}
