<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Validator\Constraints\Length;
class JornadaLaboralType extends AbstractType {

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
                ->add('horarioentrada', 'time', [
                    'label' => 'Horario de entrada',
                    'required' => true,
                    // Puedes agregar más opciones aquí según sea necesario
                ])
                ->add('horariosalida', 'time', [
                    'label' => 'Horario de Salida',
                    'required' => true,
                ])
                ->add('horastrabajadas',null,[
                    'label' => 'Horas Trabajadas',
                    'required' => true
                ])
                /*->add('codigogrupo',null,[
                    'label' => 'Codigo de grupo',
                    'required' => true
                ])*/
                ->add('diastrabajados',null,[
                    'label' => 'Dias Trabajados',
                    'required' => true
                ])
                /*->add('estado',null,[
                    'label' => 'estado',
                    'required' => true,
                    'constraints' => [
                        new Length(['max' => 1, 'maxMessage' => 'El estado debe tener exactamente un carácter.'])
                    ],
                ])*/
                ;

    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\JornadaLaboral'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_jornadalaboral';
    }

}
