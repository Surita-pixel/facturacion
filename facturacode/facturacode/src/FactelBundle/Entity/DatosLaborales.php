<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * DatosLaborales
 * @ORM\Table()
 * @ORM\Entity
 */
class DatosLaborales {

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
     * @ORM\Column(name="nombreempresa", type="string", length=100)
     */
    public $nombreempresa;
    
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
     * @var string
     *
     * @ORM\Column(name="cargo", type="string", length=100)
     */
    public $cargo;
    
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
     * @return DatosLaborales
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
     * Set nombreempresa
     *
     * @param string $nombreempresa
     * @return DatosLaborales
     */
    public function setNombreempresa($nombreempresa) {
        $this->nombreempresa = $nombreempresa;

        return $this;
    }

    /**
     * Get nombreempresa
     *
     * @return string 
     */
    public function getNombreempresa() {
        return $this->nombreempresa;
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

    /**
     * Set cargo
     *
     * @param string $cargo
     * @return DatosContratacion
     */
    public function setCargo($cargo) {
        $this->cargo = $cargo;

        return $this;
    }

    /**
     * Get cargo
     *
     * @return string 
     */
    public function getCargo() {
        return $this->cargo;
    }
    
}
