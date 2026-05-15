<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Vehiculo
 * 
 * @ORM\Table(name="vehiculos")
 * @ORM\Entity
 */
class Vehiculo{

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
 * @ORM\ManyToOne(targetEntity="ActivosFijos", inversedBy="vehiculos")
 * @ORM\JoinColumn(name="activosfijos_id", referencedColumnName="id", nullable=false)
 */
private $activosFijos;

/**
 * @var string
 *
 * @ORM\Column(name="motor", type="string", length=255)
 */
protected $motor;



/**
 * @var string
 *
 * @ORM\Column(name="serie_vehiculo", type="string", length=255)
 */
private $serie_vehiculo;

/**
 * @var string
 *
 * @ORM\Column(name="clase_vehiculo", type="string", length=255)
 */
private $clase_vehiculo;

/**
 * @var string
 *
 * @ORM\Column(name="capacidad", type="string", length=255)
 */
private $capacidad;

/**
 * @var string
 *
 * @ORM\Column(name="matricula", type="string", length=255)
 */
private $matricula;

/**
 * @var string
 *
 * @ORM\Column(name="numero_motor", type="string", length=255)
 */
private $numero_motor;

/**
 * @var string
 *
 * @ORM\Column(name="numero_chasis", type="string", length=255)
 */
private $numero_chasis;

/**
 * @var string
 *
 * @ORM\Column(name="placa", type="string", length=255)
 */
private $placa;

/**
 * @var string
 *
 * @ORM\Column(name="fecha_fabricacion", type="string", length=255)
 */
private $fecha_fabricacion;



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
     * Set motor
     *
     * @param string $motor
     *
     * @return Vehiculo
     */
    public function setMotor($motor)
    {
        $this->motor = $motor;

        return $this;
    }

    /**
     * Get motor
     *
     * @return string
     */
    public function getMotor()
    {
        return $this->motor;
    }

     /**
     * Set ActivosFijos
     *
     * @param \FactelBundle\Entity\ActivosFijos 
     * @return Empleado
     */
    public function setActivosFijos(\FactelBundle\Entity\ActivosFijos $activosFijos) {
        $this->activosFijos = $activosFijos;

        return $this;
    }

    /**
     * Get ActivosFijos
     *
     * @return \FactelBundle\Entity\ActivosFijos
     */
    public function getActivosFijos() {
        return $this->activosFijos;
    }


      /**
     * Set serie_vehiculo
     *
     * @param string $serie_vehiculo
     *
     * @return Vehiculo
     */
    public function setSerie_Vehiculo($serie_vehiculo)
    {
        $this->serie_vehiculo = $serie_vehiculo;

        return $this;
    }

    /**
     * Get serie_vehiculo
     * @return string
     */
    public function getSerie_Vehiculo()
    {
        return $this->serie_vehiculo;
    }

    /**
     * Set clase_vehiculo
     *
     * @param string $clase_vehiculo
     *
     * @return Vehiculo
     */
    public function setClase_Vehiculo($clase_vehiculo)
    {
        $this->clase_vehiculo = $clase_vehiculo;

        return $this;
    }

    /**
     * Get clase_vehiculo
     *
     * @return string
     */
    public function getClase_Vehiculo()
    {
        return $this->clase_vehiculo;
    }

    /**
     * Set capacidad
     *
     * @param string $capacidad
     *
     * @return Vehiculo
     */
    public function setCapacidad($capacidad)
    {
        $this->capacidad = $capacidad;

        return $this;
    }

    /**
     * Get capacidad
     *
     * @return string
     */
    public function getCapacidad()
    {
        return $this->capacidad;
    }


    /**
     * Set matricula
     *
     * @param string $matricula
     *
     * @return Vehiculo
     */
    public function setMatricula($matricula)
    {
        $this->matricula = $matricula;

        return $this;
    }

    /**
     * Get matricula
     *
     * @return string
     */
    public function getMatricula()
    {
        return $this->matricula;
    }


    /**
     * Set numero_motor
     *
     * @param string $numero_motor
     *
     * @return Vehiculo
     */
    public function setNumero_Motor($numero_motor)
    {
        $this->numero_motor = $numero_motor;

        return $this;
    }

    /**
     * Get numero_motor
     *
     * @return string
     */
    public function getNumero_Motor()
    {
        return $this->numero_motor;
    }


    /**
     * Set numero_chasis
     *
     * @param string $numero_chasis
     *
     * @return Vehiculo
     */
    public function setNumero_Chasis($numero_chasis)
    {
        $this->numero_chasis = $numero_chasis;

        return $this;
    }

    /**
     * Get numero_chasis
     *
     * @return string
     */
    public function getNumero_Chasis()
    {
        return $this->numero_chasis;
    }


    /**
     * Set placa	
     *
     * @param string $placa	
     *
     * @return Vehiculo
     */
    public function setPlaca($placa)
    {
        $this->placa = $placa	;

        return $this;
    }

    /**
     * Get placa
     *
     * @return string
     */
    public function getPlaca()
    {
        return $this->placa;
    }

    /**
     * Set fecha_fabricacion
     *
     * @param string $fecha_fabricacion
     *
     * @return Vehiculo
     */
    public function setFecha_Fabricacion($fecha_fabricacion)
    {
        $this->fecha_fabricacion = $fecha_fabricacion;

        return $this;
    }

    /**
     * Get fecha_fabricacion
     *
     * @return string
     */
    public function getFecha_Fabricacion()
    {
        return $this->fecha_fabricacion;
    }


 
}