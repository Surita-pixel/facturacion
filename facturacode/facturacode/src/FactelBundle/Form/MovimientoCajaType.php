<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Doctrine\ORM\EntityRepository;

class MovimientoCajaType extends AbstractType {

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
                ->add('tipomovimiento', 'choice', array(
                    'placeholder' => 'Selecciona una opción',
                    'choices' => array(
                        'INGRESO' => 'INGRESO', 
                        'EGRESO' => 'EGRESO',
                    ),
                    'required' => true,
                ))
                ->add('cajas', 'entity', array(
                    'class' => 'FactelBundle:Cajas',
                    'label' => 'Caja:',
                    'required' => true,
                    'property' => 'nombrearqueo',
                    'query_builder' => function (EntityRepository $repo) {
                        return $repo->createQueryBuilder('u')
                        ->select('c')
                        ->from('FactelBundle:Cajas', 'c')
                        ->join('c.emisor', 'emisor')
                        ->where('emisor.id = :emisorId')
                        ->setParameter('emisorId', $this->securityContext->gettoken()->getuser()->getEmisor()->getId());
                }))
                ->add('montomovimiento', 'number', array(
                    'label' => 'Monto Movimiento:',
                    'required' => true,
                ));
                /*$builder->add('formapago', 'entity', array(
                    'class' => 'FactelBundle:FormaPago',
                    'label' => 'Forma de Pago',
                    'required' => true,
                    'property' => 'descripcion',
                    'query_builder' => function (EntityRepository $repo) {
                        return $repo->createQueryBuilder('u')
                        ->select('fp')
                        ->from('FactelBundle:FormaPago', 'fp')
                        ->where('fp.afectacaja = :afectacaja')
                        ->setParameter('afectacaja','SI');
                }))*/
                $builder->add('formapago', 'choice', array(
                    'placeholder' => 'Selecciona una opción',
                    'label' => 'Forma de Pago',
                    'choices' => array(
                        '01' => 'SIN UTILIZACION DEL SISTEMA FINANCIERO', 
                        '15' => 'COMPENSACIÓN DE DEUDAS',
                        '16' => 'TARJETA DE DÉBITO',
                        '17' => 'DINERO ELECTRÓNICO',
                        '18' => 'TARJETA PREPAGO',
                        '19' => 'TARJETA DE CRÉDITO',
                        '20' => 'OTROS CON UTILIZACION DEL SISTEMA FINANCIERO',
                        '21' => 'ENDOSO DE TÍTULOS',
                    ),
                    'required' => true,
                ))
                ->add('descripcion', 'textarea', [
                    'label' => 'Descripcion de Movimiento',
                    'required' => true,
                    'attr' => ['rows' => 5, 'cols' => 50]
                ]);
                $builder->add('horaaperturaa', 'date', array(
                    'label' => 'Fecha Movimiento:',
                    'required' => true,
                    'widget' => 'single_text', // Esto convierte el campo en un solo input
                    'format' => 'yyyy-MM-dd',  // Define el formato de la fecha
                    'attr' => array(
                        // Puedes agregar atributos HTML aquí
                        'class' => 'datepicker', // Clase para tu selector de fecha si usas JavaScript
                    ),
                    'mapped' => false,
                ));
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\MovimientoCaja'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_movimientocaja';
    }

}
