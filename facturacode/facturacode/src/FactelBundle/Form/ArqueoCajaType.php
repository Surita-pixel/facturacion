<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Doctrine\ORM\EntityRepository;

class ArqueoCajaType extends AbstractType {

    private $securityContext;
    private $idcaja;

    public function __construct($securityContext,$idcaja = null) {
        $this->securityContext = $securityContext;
        $this->idcaja = $idcaja;
    }

    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options) {
        
        $builder
                ->add('cajas', 'entity', array(
                    'class' => 'FactelBundle:Cajas',
                    'label' => 'Caja de venta',
                    'required' => true,
                    'property' => 'nombrearqueo',
                    'query_builder' => function (EntityRepository $repo) {
                        return $repo->createQueryBuilder('u')
                            ->where('u.id = :idventa')
                            ->setParameter('idventa', $this->idcaja);
                }));
                $builder->add('horaaperturaa', 'text', array(
                    'label' => 'Hora de Apertura:',
                    'required' => false,
                    'attr' => array(
                        'readonly' => true,
                    ),
                    'mapped' => false,
                     // Define el formato que quieres mostrar
                ))
                ->add('montoinicial', 'number');
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\ArqueoCaja'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_arqueocaja';
    }

}
