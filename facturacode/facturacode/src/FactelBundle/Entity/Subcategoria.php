<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Subcategoria
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\SubcategoriaRepository")
 */
class Subcategoria {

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
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="subcategorias")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;
    
    /**
     * @ORM\ManyToOne(targetEntity="Categoria", inversedBy="categorias")
     * @ORM\JoinColumn(name="categoria_id", referencedColumnName="id", nullable=false)
     */
    public $categoria;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=30, nullable=TRUE)
     */
    public $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=300)
     */
    public $descripcion;

     /**
     * @ORM\OneToMany(targetEntity="Producto", mappedBy="producto")
     */
    protected $productos;


    /**
     * Constructor
     */
    public function __construct() {
        $this->facturasHasProducto = new \Doctrine\Common\Collections\ArrayCollection();
        $this->notaCreditoHasProducto = new \Doctrine\Common\Collections\ArrayCollection();
        $this->guiasHasProducto = new \Doctrine\Common\Collections\ArrayCollection();
        $this->liquidacionesCompraHasProducto = new \Doctrine\Common\Collections\ArrayCollection();
        $this->proformasHasProducto = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }
    
    
     /**
     * Set categoria
     *
     * @param \FactelBundle\Entity\Categoria $categoria
     * @return Producto
     */
    public function setCategoria(\FactelBundle\Entity\Categoria $categoria) {
        $this->categoria = $categoria;

        return $this;
    }

    /**
     * Get categoria
     *
     * @return \FactelBundle\Entity\Categoria 
     */
    public function getCategoria() {
        return $this->categoria;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     * @return Categoria
     */
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string 
     */
    public function getDescripcion() {
        return $this->descripcion;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     * @return Categoria
     */
    public function setNombre($nombre) {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string 
     */
    public function getNombre() {
        return $this->nombre;
    }
    
      /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Producto
     */
    public function setEmisor(\FactelBundle\Entity\Emisor $emisor)
    {
        $this->emisor = $emisor;

        return $this;
    }

    /**
     * Get emisor
     *
     * @return \FactelBundle\Entity\Emisor 
     */
    public function getEmisor()
    {
        return $this->emisor;
    }

       /**
     * Add productos
     *
     * @param \FactelBundle\Entity\Producto $productos
     * @return Producto
     */
    public function addProducto(\FactelBundle\Entity\Producto $productos) {
        $this->productos[] = $productos;

        return $this;
    }

    /**
     * Remove productos
     *
     * @param \FactelBundle\Entity\Producto $productos
     */
    public function removeProducto(\FactelBundle\Entity\Producto $productos) {
        $this->productos->removeElement($productos);
    }
}
