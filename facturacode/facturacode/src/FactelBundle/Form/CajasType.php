<?php

namespace FactelBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Doctrine\ORM\EntityRepository;

class CajasType extends AbstractType {

    private $securityContext;
    private $Id;

    public function __construct($securityContext,$Id = null) {
        $this->securityContext = $securityContext;
        $this->Id = $Id;
    }

    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options) {
        
        $builder
                ->add('numero', 'text', array(
                    'attr' => array(
                        'readonly' => false, // Usa readonly en lugar de disabled
                    ),
                ))
                ->add('nombre','text', array(
                    'label' => 'Nombre de Caja:',
                    'required' => true,
                ));
        if ($this->securityContext->isGranted("ROLE_ADMIN")) {
            $builder->add('usuario', 'entity', array(
                    'class' => 'FactelBundle:User',
                    'label' => 'Nombre del Responsable',
                    'required' => true,
                    'query_builder' => function (EntityRepository $repo) {
                return $repo->createQueryBuilder('e')
                                ->select('user')
                                ->from('FactelBundle:User', 'user');
            }));
        } else {

            $builder->add('usuario', 'entity', array(
                'class' => 'FactelBundle:User',
                'label' => 'Nombre del Responsable',
                'required' => true,
                'property' => 'nombreCompleto',
                'query_builder' => function (EntityRepository $repo) {
                    $emisorId = $this->securityContext->getToken()->getUser()->getEmisor()->getId();

                    $qb = $repo->createQueryBuilder('u')
                        ->join('u.emisor', 'e')
                        ->join('u.rol', 'r')
                        ->where('e.id = :emisorId')
                        ->andWhere('r.name != :roleAdmin')
                        ->setParameter('emisorId', $emisorId)
                        ->setParameter('roleAdmin', 'ROLE_ADMIN');

                    // Obtener los IDs de usuarios ya asociados con Cajas
                    $subQuery = $repo->createQueryBuilder('c')
                        ->select('IDENTITY(cajas.usuario)')
                        ->from('FactelBundle:Cajas', 'cajas')
                        ->getDQL();

                    // Excluir usuarios que ya están en la tabla Cajas
                    $qb->andWhere($qb->expr()->notIn('u.id', $subQuery));

                    return $qb;
                }
            ));
        }

        /*if ($this->securityContext->isGranted("ROLE_EMISOR_ADMIN")) {
            $builder->add('usuario', 'entity', array(
                'class' => 'FactelBundle:User',
                'label' => 'Asignar a:',
                'required' => false,
                'property' => 'nombreCompleto',
                'placeholder' => 'Seleccione un Usuario',
                'query_builder' => function (EntityRepository $repo) {
            $qb = $repo->createQueryBuilder('up')
                    ->select('userPtoEmison')
                    ->from('FactelBundle:User', 'userPtoEmison')
                    ->join('userPtoEmison.ptoEmision', "ptoEmision")
            ;
            if ($this->ptoEditadoId) {
                $qb->andWhere('ptoEmision.id != :ptoEditadoId');
            }
            $query = $repo->createQueryBuilder('u')
                    ->select('user')
                    ->from('FactelBundle:User', 'user')
                    ->join('user.rol', 'rol')
                    ->join('user.emisor', 'emisor')
                    ->where('emisor.id = :emisorId')
                    ->andwhere('rol.name != :nombre')
                    ->andWhere($qb->expr()->notIn('user', $qb->getDql()))
                    ->setParameter('emisorId', $this->securityContext->gettoken()->getuser()->getEmisor()->getId())
                    ->setParameter('nombre', 'ROLE_ADMIN');
                if ($this->ptoEditadoId) {
                    $query->setParameter('ptoEditadoId', $this->ptoEditadoId);
                }
                return $query;
            }));
        }*/
    }

    /**
     * @param OptionsResolverInterface $resolver
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver) {
        $resolver->setDefaults(array(
            'data_class' => 'FactelBundle\Entity\Cajas'
        ));
    }

    /**
     * @return string
     */
    public function getName() {
        return 'factelbundle_caja';
    }

}
