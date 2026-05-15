<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * MovimientoCaja
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\MovimientoCajaRepository")
 */
class MovimientoCaja {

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
     * @var string
     *
     * @ORM\Column(name="tipomovimiento", type="string")
     */
    protected $tipomovimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="estado", type="string")
     */
    protected $estado;

    /**
     * @ORM\ManyToOne(targetEntity="Cajas", inversedBy="movimientocaja")
     * @ORM\JoinColumn(name="caja_id", referencedColumnName="id" )
     */
    protected $cajas;

    /**
     * @ORM\ManyToOne(targetEntity="ArqueoCaja", inversedBy="movimientocaja")
     * @ORM\JoinColumn(name="arqueo_id", referencedColumnName="id" )
     */
    protected $arqueo;


    /**
     * @var decimal
     *
     * @ORM\Column(name="montomovimiento", type="decimal", scale=2)
     */
    protected $montomovimiento;

    /**
     * @ORM\ManyToOne(targetEntity="FormaPago", inversedBy="movimientocaja")
     * @ORM\JoinColumn(name="formapago_id", referencedColumnName="id" )
     */
    protected $formapago;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string")
     */
    protected $descripcion;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechamovimiento", type="datetime")
     */
    protected $fechamovimiento;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="movimientocaja")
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
     * Set tipomovimiento
     *
     * @param string $tipomovimiento
     * @return MovimientoCaja
     */
    public function setTipomovimiento($tipomovimiento) {
        $this->tipomovimiento = $tipomovimiento;

        return $this;
    }

    /**
     * Get tipomovimiento
     *
     * @return string 
     */
    public function getTipomovimiento() {
        return $this->tipomovimiento;
    }

    /**
     * Set estado
     *
     * @param string $estado
     * @return MovimientoCaja
     */
    public function setEstado($estado) {
        $this->estado = $estado;

        return $this;
    }

    /**
     * Get estado
     *
     * @return string 
     */
    public function getEstado() {
        return $this->estado;
    }
    
    /**
     * Set cajas
     *
     * @param \FactelBundle\Entity\Cajas $cajas
     * @return MovimientoCaja
     */
    public function setCajas(\FactelBundle\Entity\Cajas $cajas = null) {
        $this->cajas = $cajas;

        return $this;
    }

    /**
     * Get cajas
     *
     * @return \FactelBundle\Entity\Cajas 
     */
    public function getCajas() {
        return $this->cajas;
    }

    /**
     * Set arqueo
     *
     * @param \FactelBundle\Entity\ArqueoCaja $arqueo
     * @return MovimientoCaja
     */
    public function setArqueo(\FactelBundle\Entity\ArqueoCaja $arqueo = null) {
        $this->arqueo = $arqueo;

        return $this;
    }

    /**
     * Get arqueo
     *
     * @return \FactelBundle\Entity\ArqueoCaja 
     */
    public function getArqueo() {
        return $this->arqueo;
    }

    /**
     * Set montomovimiento
     *
     * @param float $montomovimiento
     * @return MovimientoCaja
     */
    public function setMontomovimiento($montomovimiento) {
        $this->montomovimiento = $montomovimiento;

        return $this;
    }

    /**
     * Get montomovimiento
     *
     * @return float 
     */
    public function getMontomovimiento() {
        return $this->montomovimiento;
    }

    /**
     * Set formapago
     *
     * @param \FactelBundle\Entity\FormaPago $formapago
     * @return MovimientoCaja
     */
    public function setFormapago(\FactelBundle\Entity\FormaPago $formapago = null) {
        $this->formapago = $formapago;

        return $this;
    }

    /**
     * Get formapago
     *
     * @return \FactelBundle\Entity\FormaPago 
     */
    public function getFormapago() {
        return $this->formapago;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     * @return MovimientoCaja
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
     * Set fechamovimiento
     *
     * @param \DateTime $fechamovimiento
     * @return MovimientoCaja
     */
    public function setFechamovimiento($fechamovimiento) {
        $this->fechamovimiento = $fechamovimiento;

        return $this;
    }

    /**
     * Get fechamovimiento
     *
     * @return \DateTime 
     */
    public function getFechamovimiento() {
        return $this->fechamovimiento;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return MovimientoCaja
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
     * Constructor
     */
    public function __construct() {
        
    }

}
