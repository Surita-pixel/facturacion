<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * MaquinariaInstalacion
 * 
 * @ORM\Table(name="maquinaria_instalacion")
 * @ORM\Entity
 */
class MaquinariaInstalacion{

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
 * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="maquinaria_instalacion")
 * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
 */
protected $emisor;


/**
 * @ORM\ManyToOne(targetEntity="ActivosFijos", inversedBy="maquinaria_instalacion")
 * @ORM\JoinColumn(name="activosfijos_id", referencedColumnName="id", nullable=false)
 */
private $activosFijos;



/**
 * @var string
 *
 * @ORM\Column(name="tipo", type="string", length=255)
 */
private $tipo;

/**
 * @var string
 *
 * @ORM\Column(name="serie_motor", type="string", length=255)
 */
private $serie_motor;

/**
 * @var string
 *
 * @ORM\Column(name="clase_maquinaria", type="string", length=255)
 */
private $clase_maquinaria;

/**
 * @var string
 *
 * @ORM\Column(name="pin", type="string", length=255)
 */
private $pin;

/**
 * @var string
 *
 * @ORM\Column(name="serie_maquinaria", type="string", length=255)
 */
private $serie_maquinaria;

/**
 * @var string
 *
 * @ORM\Column(name="opcion6", type="string", length=255)
 */
private $opcion6;

/**
 * @var string
 *
 * @ORM\Column(name="opcion7", type="string", length=255)
 */
private $opcion7;

/**
 * @var string
 *
 * @ORM\Column(name="opcion8", type="string", length=255)
 */
private $opcion8;

/**
 * @var string
 *
 * @ORM\Column(name="fecha_fabricacion_maquinaria", type="string", length=255)
 */
private $fecha_fabricacion_maquinaria;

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
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return MaquinariaInstalacion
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
     * Set tipo
     *
     * @param string $tipo
     *
     * @return MaquinariaInstalacion
     */
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get tipo
     *
     * @return string
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * Set serie_motor
     *
     * @param string $serie_motor
     *
     * @return MaquinariaInstalacion
     */
    public function setSerie_Motor($serie_motor)
    {
        $this->serie_motor = $serie_motor;

        return $this;
    }

    /**
     * Get serie_motor
     *
     * @return string
     */
    public function getSerie_Motor()
    {
        return $this->serie_motor;
    }

    /**
     * Set clase_maquinaria
     *
     * @param string $clase_maquinaria
     *
     * @return MaquinariaInstalacion
     */
    public function setClase_Maquinaria($clase_maquinaria)
    {
        $this->clase_maquinaria = $clase_maquinaria;

        return $this;
    }

    /**
     * Get clase_maquinaria
     *
     * @return string
     */
    public function getClase_Maquinaria()
    {
        return $this->clase_maquinaria;
    }

    /**
     * Set pin
     *
     * @param string $pin
     *
     * @return MaquinariaInstalacion
     */
    public function setPin($pin)
    {
        $this->pin = $pin;

        return $this;
    }

    /**
     * Get pin
     *
     * @return string
     */
    public function getPin()
    {
        return $this->pin;
    }


    /**
     * Set serie_maquinaria
     *
     * @param string $serie_maquinaria
     *
     * @return MaquinariaInstalacion
     */
    public function setSerie_Maquinaria($serie_maquinaria)
    {
        $this->serie_maquinaria = $serie_maquinaria;

        return $this;
    }

    /**
     * Get serie_maquinaria
     *
     * @return string
     */
    public function getSerie_Maquinaria()
    {
        return $this->serie_maquinaria;
    }

    /**
     * Set opcion1
     *
     * @param string $opcion6
     *
     * @return MaquinariaInstalacion
     */
    public function setOpcion6($opcion6)
    {
        $this->opcion6 = $opcion6;

        return $this;
    }

    /**
     * Get opcion6
     *
     * @return string
     */
    public function getOpcion6()
    {
        return $this->opcion6;
    }

    /**
     * Set opcion7
     *
     * @param string $opcion7
     *
     * @return MaquinariaInstalacion
     */
    public function setOpcion7($opcion7)
    {
        $this->opcion7 = $opcion7;

        return $this;
    }

    /**
     * Get opcion7
     *
     * @return string
     */
    public function getOpcion7()
    {
        return $this->opcion7;
    }

    /**
     * Set opcion8
     *
     * @param string $opcion8
     *
     * @return MaquinariaInstalacion
     */
    public function setOpcion8($opcion8)
    {
        $this->opcion8 = $opcion8;

        return $this;
    }

    /**
     * Get opcion8
     *
     * @return string
     */
    public function getOpcion8()
    {
        return $this->opcion8;
    }


     /**
     * Set fecha_fabricacion_maquinaria
     *
     * @param string $fecha_fabricacion_maquinaria
     *
     * @return MaquinariaInstalacion
     */
    public function setFecha_Fabricacion_Maquinaria($fecha_fabricacion_maquinaria)
    {
        $this->fecha_fabricacion_maquinaria = $fecha_fabricacion_maquinaria;

        return $this;
    }

    /**
     * Get fecha_fabricacion_maquinaria
     *
     * @return string
     */
    public function getFecha_Fabricacion_Maquinaria()
    {
        return $this->fecha_fabricacion_maquinaria;
    }


    
    /**
     * Set ActivosFijos
     *
     * @param \FactelBundle\Entity\ActivosFijos 
     * @return MaquinariaInstalacion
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




}