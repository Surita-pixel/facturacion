<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Doctrine\ORM\EntityRepository;

class ProductoType extends AbstractType {

    private $securityContext;

    public function __construct($securityContext) {
        $this->securityContext = $securityContext;
    }

    public function buildForm(FormBuilderInterface $builder, array $options) { 
        //var_dump($this->a);die;
        $builder
                ->add('nombre', null, ['attr' => ['placeholder' => 'Evite las comillas'],'required' => true])
                ->add('codigoPrincipal')
                ->add('codigoAuxiliar',null, array(
                    'required' => true
                ))
                ->add('precioUnitario',null, array(
                    'required' => true
                ))
                ->add('stock',null, array(
                    'required' => true
                ));
        if ($this->securityContext->isGranted("ROLE_ADMIN")) {
            $builder->add('emisor');
            $builder->add('establecimiento');
        } else {
            $builder->add('bien', 'choice', array(
                'label' => 'Bien ó Servicio',
                'placeholder' => 'Selecciona una opción',
                'choices' => array(
                    '1' => 'BIEN',
                    '0' => 'SERVICIO'
                ),
                'required' => true,
            ));
            $builder->add('categoria', 'entity', array(
                'class' => 'FactelBundle:Categoria',
                'label' => 'Categoria',
                'placeholder' => 'Selecciona una opción',
                'required' => true,
                'property' => 'nombre',
                'query_builder' => function (EntityRepository $repo) {
                    return $repo->createQueryBuilder('e')
                                    ->select('cate')
                                    ->from('FactelBundle:Categoria', 'cate')
                                    ->Where('cate.emisor = :emisorId')
                                    ->setParameter("emisorId", $this->securityContext->gettoken()->getuser()->getEmisor())
                                    ->andWhere('cate.createdBy = :creado')
                                    ->setParameter("creado", $this->securityContext->gettoken()->getuser()->getId());
                }));

            $builder->add('SubCategoria', 'entity', array(
                'class' => 'FactelBundle:SubCategoria',
                'label' => 'SubCategoria',
                'placeholder' => 'Selecciona una opción',
                'required' => true,
               'property' => 'nombre',
               'query_builder' => function (EntityRepository $repo) {
                return $repo->createQueryBuilder('e')
                                ->select('cate')
                                ->from('FactelBundle:SubCategoria', 'cate')
                                ->Where('cate.emisor = :emisorId')
                                ->setParameter("emisorId", $this->securityContext->gettoken()->getuser()->getEmisor())
                                ->andWhere('cate.createdBy = :creado')
                                ->setParameter("creado", $this->securityContext->gettoken()->getuser()->getId());
            }));

                
            $builder->add('emisor', 'entity', array(
                'class' => 'FactelBundle:Emisor',
                'label' => 'Emisor',
                'required' => true,
                'property' => 'razonSocial',
                'query_builder' => function (EntityRepository $repo) {
                    return $repo->createQueryBuilder('e')
                                    ->select('emisor')
                                    ->from('FactelBundle:Emisor', 'emisor')
                                    ->join('emisor.usuarios', 'users')
                                    ->andWhere('users.id = :userId')
                                    ->setParameter("userId", $this->securityContext->gettoken()->getuser()->getId());
                }));

            $builder->add('establecimiento', 'entity', array(
                'class' => 'FactelBundle:Establecimiento',
                'label' => 'Establecimiento',
                'required' => true,
                'property' => 'nombre',
                'query_builder' => function (EntityRepository $repo) {
                    return $repo->createQueryBuilder('e')
                                    ->select('esta')
                                    ->from('FactelBundle:Establecimiento', 'esta')
                                    ->where('esta.emisor = :emisorId')
                                    ->setParameter("emisorId", $this->securityContext->gettoken()->getuser()->getEmisor())
                                    ->andwhere('esta.id = :estabId')
                                    ->setParameter("estabId", $this->securityContext->gettoken()->getuser()->getPtoEmision()->getEstablecimiento()->getId());
            }));
        }
        $builder->add('impuestoIVA', 'entity', array(
                    'class' => 'FactelBundle:ImpuestoIVA',
                    'label' => 'Impuesto IVA',
                ))
                ->add('impuestoICE', 'entity', array(
                    'class' => 'FactelBundle:ImpuestoICE',
                    'label' => 'Impuesto ICE',
                    'required' => false,
                ))
                ->add('impuestoIRBPNR', 'entity', array(
                    'class' => 'FactelBundle:ImpuestoIRBPNR',
                    'label' => 'Impuesto IRBPNR',
                    'required' => false,
                ))
        ;
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\Producto'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_producto';
    }

    

}
