<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

class RegionType extends AbstractType {

    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder
                ->add('codigo', 'text', array(
                    'label' => 'Codigo'
                ))
                ->add('descripcion')
                ->add('mespagodecimotercer', 'text', array(
                    'label' => 'Mes de Pago Decimo Tercer Sueldo'
                ))
                ->add('mespagodecimocuarto', 'text', array(
                    'label' => 'Mes de Pago Decimo Cuarto Sueldo'
                ))
        ;
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\Region'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_region';
    }

}
