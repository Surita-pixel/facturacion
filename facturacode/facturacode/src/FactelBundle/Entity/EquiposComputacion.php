<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * EquiposComputacion
 * 
 * @ORM\Table(name="equipos_computacion")
* @ORM\Entity
 */
class EquiposComputacion{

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
 * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="equiposComputacion")
 * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
 */
protected $emisor;


/**
 * @ORM\ManyToOne(targetEntity="ActivosFijos", inversedBy="vehiculos")
 * @ORM\JoinColumn(name="activosfijos_id", referencedColumnName="id", nullable=false)
 */
private $activosFijos;

/**
 * @var string
 *
 * @ORM\Column(name="accesorios", type="string", length=255)
 */
private $accesorios;


/**
 * @var string
 *
 * @ORM\Column(name="opcion1", type="string", length=255)
 */
private $opcion1;

/**
 * @var string
 *
 * @ORM\Column(name="opcion2", type="string", length=255)
 */
private $opcion2;

/**
 * @var string
 *
 * @ORM\Column(name="opcion3", type="string", length=255)
 */
private $opcion3;

/**
 * @var string
 *
 * @ORM\Column(name="opcion4", type="string", length=255)
 */
private $opcion4;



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
     * @return EquiposComputacion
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
     * Set accesorios
     *
     * @param string $accesorios
     *
     * @return EquiposComputacion
     */
    public function setAccesorios($accesorios)
    {
        $this->accesorios = $accesorios;

        return $this;
    }

    /**
     * Get accesorios
     *
     * @return string
     */
    public function getAccesorios()
    {
        return $this->accesorios;
    }

    /**
     * Set opcion1
     *
     * @param string $opcion1
     *
     * @return EquiposComputacion
     */
    public function setOpcion1($opcion1)
    {
        $this->opcion1 = $opcion1;

        return $this;
    }

    /**
     * Get opcion1
     *
     * @return string
     */
    public function getOpcion1()
    {
        return $this->opcion1;
    }

    /**
     * Set opcion2
     *
     * @param string $opcion2
     *
     * @return EquiposComputacion
     */
    public function setOpcion2($opcion2)
    {
        $this->opcion2 = $opcion2;

        return $this;
    }

    /**
     * Get opcion2
     *
     * @return string
     */
    public function getOpcion2()
    {
        return $this->opcion2;
    }

    /**
     * Set opcion3
     *
     * @param string $opcion3
     *
     * @return EquiposComputacion
     */
    public function setOpcion3($opcion3)
    {
        $this->opcion3 = $opcion3;

        return $this;
    }

    /**
     * Get opcion3
     *
     * @return string
     */
    public function getOpcion3()
    {
        return $this->opcion3;
    }

    /**
     * Set opcion4
     *
     * @param string $opcion4
     *
     * @return EquiposComputacion
     */
    public function setOpcion4($opcion4)
    {
        $this->opcion4 = $opcion4;

        return $this;
    }

    /**
     * Get opcion4
     *
     * @return string
     */
    public function getOpcion4()
    {
        return $this->opcion4;
    }


    
     /**
     * Set ActivosFijos
     *
     * @param \FactelBundle\Entity\ActivosFijos 
     * @return EquiposComputacion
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