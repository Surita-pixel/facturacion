<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;


/**
 * SubcategoriaAF
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\SubcategoriaAFRepository")
 * @ORM\Table(name="subcategoria_act")
 */
class SubcategoriaAF
{
    use ORMBehaviors\Timestampable\Timestampable,
        ORMBehaviors\Blameable\Blameable
    ;

    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="subcatalogos")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\ManyToOne(targetEntity="CategoriaAF", inversedBy="subcategoria_act")
     * @ORM\JoinColumn(name="categoriaId", referencedColumnName="id", nullable=false)
     */
    protected $categoria_act;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=255)
     */
    private $nombre;


    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set categoriaId
     *
     * @param \FactelBundle\Entity\CategoriaAF $categoria_act
     * @return SubcategoriaAF
     */
    public function setCategoriaId(\FactelBundle\Entity\CategoriaAF $categoria_act)
    {
        $this->categoria_act = $categoria_act;

        return $this;
    }

    /**
     * Get categoria_act
     *
     * @return \FactelBundle\Entity\CategoriaAF
     */
    public function getCategoriaId()
    {
        return $this->categoria_act;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     *
     * @return SubcategoriaAF
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Producto
     */
    public function setEmisor(\FactelBundle\Entity\Emisor $emisor) {
        $this->emisor = $emisor;

        return $this;
    }

    /**
     * Get emisor
     *
     * @return \FactelBundle\Entity\Emisor 
     */
    public function getEmisor() {
        return $this->emisor;
    }
}

