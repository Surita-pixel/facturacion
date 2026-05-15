<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Validator\Constraints\Length;
class NominaTipoCasosType extends AbstractType {

    private $securityContext;

    public function __construct($securityContext) {
        $this->securityContext = $securityContext;
    }
    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder
                ->add('nombre',null,[
                    'label' => 'Nombre',
                    'required' => true
                ])
                ->add('descripcion',null,[
                    'label' => 'Descripcion',
                    'required' => true
                ])
                ->add('monto',null,[
                    'label' => 'Monto',
                    'required' => true
                ])
                ->add('condiciones',null,[
                    'label' => 'Condiciones',
                    'required' => true
                ])
                ;

    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\NominaTipoCasos'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_nominaTipoCasos';
    }

}
