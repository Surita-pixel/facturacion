<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * DatosAcademicos
 * @ORM\Table()
 * @ORM\Entity
 */
class DatosAcademicos {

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
     * @ORM\ManyToOne(targetEntity="Empleado", inversedBy="datospersonale")
     * @ORM\JoinColumn(name="empleado_id", referencedColumnName="id", nullable=false)
     */
    protected $empleado;

    /**
     * @var string
     *
     * @ORM\Column(name="nombreInstitucion", type="string", length=255)
     */
    public $nombreInstitucion;

    /**
     * @var string
     *
     * @ORM\Column(name="nombreCarrera", type="string", length=255)
     */
    public $nombreCarrera;

    /**
     * @var string
     *
     * @ORM\Column(name="tipoEstudio", type="string", length=255)
     */
    public $tipoEstudio;
    
    /**
     * @var \DateTime
     *
     * @ORM\Column(name="anioinicio", type="date")
     */
    protected $anioinicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="aniofin", type="date")
     */
    protected $aniofin;
    
    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Constructor
     */
    public function __construct() {

    }

    /**
     * Set empleado
     *
     * @param \FactelBundle\Entity\Empleado $empleado
     * @return DatosAcademicos
     */
    public function setEmpleado(\FactelBundle\Entity\Empleado $empleado) {
        $this->empleado = $empleado;

        return $this;
    }

    /**
     * Get empleado
     *
     * @return \FactelBundle\Entity\Empleado 
     */
    public function getEmpleado() {
        return $this->empleado;
    }

    /**
     * Set nombreInstitucion
     *
     * @param string $nombreInstitucion
     * @return DatosAcademicos
     */
    public function setNombreInstitucion($nombreInstitucion) {
        $this->nombreInstitucion = $nombreInstitucion;

        return $this;
    }

    /**
     * Get nombreInstitucion
     *
     * @return string 
     */
    public function getNombreInstitucion() {
        return $this->nombreInstitucion;
    }

    /**
     * Set nombreCarrera
     *
     * @param string $nombreCarrera
     * @return DatosAcademicos
     */
    public function setNombreCarrera($nombreCarrera) {
        $this->nombreCarrera = $nombreCarrera;

        return $this;
    }

    /**
     * Get nombreCarrera
     *
     * @return string 
     */
    public function getNombreCarrera() {
        return $this->nombreCarrera;
    }

    /**
     * Set tipoEstudio
     *
     * @param string $tipoEstudio
     * @return DatosAcademicos
     */
    public function setTipoEstudio($tipoEstudio) {
        $this->tipoEstudio = $tipoEstudio;

        return $this;
    }

    /**
     * Get tipoEstudio
     *
     * @return string 
     */
    public function getTipoEstudio() {
        return $this->tipoEstudio;
    }

    /**
     * Set anioinicio
     *
     * @param \DateTime $anioinicio
     * @return DatosLaborales
     */
    public function setAnioinicio($anioinicio) {
        $this->anioinicio = $anioinicio;

        return $this;
    }

    /**
     * Get anioinicio
     *
     * @return \DateTime 
     */
    public function getAnioinicio() {
        return $this->anioinicio;
    }

    /**
     * Set aniofin
     *
     * @param \DateTime $aniofin
     * @return DatosLaborales
     */
    public function setAniofin($aniofin) {
        $this->aniofin = $aniofin;

        return $this;
    }

    /**
     * Get aniofin
     *
     * @return \DateTime 
     */
    public function getAniofin() {
        return $this->aniofin;
    }

}
