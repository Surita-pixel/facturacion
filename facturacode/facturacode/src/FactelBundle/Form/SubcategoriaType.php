<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Doctrine\ORM\EntityRepository;

class SubcategoriaType extends AbstractType {

    private $securityContext;

    public function __construct($securityContext) {
        $this->securityContext = $securityContext;
    }

    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder->add('categoria', 'entity', array(
            'class' => 'FactelBundle:Categoria',
            'label' => 'Categoria',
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
        $builder
                ->add('nombre',null,[
                    'required' => true
                ])
                ->add('Descripcion',null,[
                    'required' => true
                ]);
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\Subcategoria'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_producto';
    }

}
