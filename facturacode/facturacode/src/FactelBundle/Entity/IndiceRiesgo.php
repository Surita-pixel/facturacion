<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * IndiceRiesgo
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\IndiceRiesgoRepository")
 */
class IndiceRiesgo {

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
    public $id;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=255)
     */
    public $nombre;
    
    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=255)
     */
    public $descripcion;

    /**
     * @var float
     *
     * @ORM\Column(name="valorminimo", type="decimal", scale=2)
     */
    protected $valorminimo;

    /**
     * @var float
     *
     * @ORM\Column(name="valormaximo", type="decimal", scale=2)
     */
    protected $valormaximo;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="documentaciones")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="DatosContratacion", mappedBy="indiceriesgo")
     */
    protected $datoscontratacion;

    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     * @return IndiceRiesgo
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
     * Set descripcion
     *
     * @param string $descripcion
     * @return IndiceRiesgo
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
     * Constructor
     */
    public function __construct() {
        $this->datoscontratacion = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return IndiceRiesgo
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

    /**
     * Set valorminimo
     *
     * @param float $valorminimo
     * @return IndiceRiesgo
     */
    public function setValorminimo($valorminimo)
    {
        $this->valorminimo = $valorminimo;

        return $this;
    }

    /**
     * Get valorminimo
     *
     * @return float 
     */
    public function getValorminimo()
    {
        return $this->valorminimo;
    }

    /**
     * Set valormaximo
     *
     * @param float $valormaximo
     * @return IndiceRiesgo
     */
    public function setValormaximo($valormaximo)
    {
        $this->valormaximo = $valormaximo;

        return $this;
    }

    /**
     * Get valormaximo
     *
     * @return float 
     */
    public function getValormaximo()
    {
        return $this->valormaximo;
    }
    
    /**
     * Add datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     *
     * @return IndiceRiesgo
     */
    public function addDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion)
    {
        $this->datoscontratacion[] = $datoscontratacion;

        return $this;
    }

    /**
     * Remove datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     */
    public function removeDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion)
    {
        $this->datoscontratacion->removeElement($datoscontratacion);
    }

    /**
     * Get datoscontratacion
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getDatoscontratacion()
    {
        return $this->datoscontratacion;
    }
}
