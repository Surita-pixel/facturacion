<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * NominaVacaciones
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\NominaVacacionesRepository")
 */
class NominaVacaciones {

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
     * @ORM\Column(name="condiciones", type="string", length=255)
     */
    public $condiciones;

     /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string", length=255)
     */
    public $descripcion;

     /**
     * @var string
     *
     * @ORM\Column(name="duracion", type="string", length=255)
     */
    public $duracion;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="documentaciones")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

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
     * @return NominaVacaciones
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
     * Constructor
     */
    public function __construct() {
        
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return NominaVacaciones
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
     * Set condiciones
     *
     * @param string $condiciones
     * @return NominaVacaciones
     */
    public function setCondiciones($condiciones) {
        $this->condiciones = $condiciones;

        return $this;
    }

    /**
     * Get condiciones
     *
     * @return string 
     */
    public function getCondiciones() {
        return $this->condiciones;
    }

     /**
     * Set descripcion
     *
     * @param string $descripcion
     * @return NominaVacaciones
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
     * Set duracion
     *
     * @param string $duracion
     * @return NominaVacaciones
     */
    public function setDuracion($duracion) {
        $this->duracion = $duracion;

        return $this;
    }

    /**
     * Get duracion
     *
     * @return string 
     */
    public function getDuracion() {
        return $this->duracion;
    }
    
}
