<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * PagosFactura
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\PagosFacturaRepository")
 */
class PagosFactura {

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
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="pagosfactura")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\ManyToOne(targetEntity="Factura", inversedBy="pagosfactura")
     * @ORM\JoinColumn(name="factura_id", referencedColumnName="id", nullable=false)
     */
    protected $factura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="datetime", nullable=true)
     */
    protected $fecha;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechavence", type="datetime", nullable=true)
     */
    protected $fechavence;

    /**
     * @var decimal
     *
     * @ORM\Column(name="saldo", type="decimal", scale=2)
     */
    protected $saldo;

    /**
     * @var decimal
     *
     * @ORM\Column(name="abono", type="decimal", scale=2)
     */
    protected $abono;

    /**
     * @var decimal
     *
     * @ORM\Column(name="ultimosaldo", type="decimal", scale=2)
     */
    protected $ultimosaldo;

    /**
     * @var string
     *
     * @ORM\Column(name="mediopago", type="string", length=49)
     */
    protected $mediopago;

    /**
     * @var string
     *
     * @ORM\Column(name="referencia", type="string", length=100, nullable=true)
     */
    public $referencia;

    /**
     * @var string
     *
     * @ORM\Column(name="numeroAutorizacion", type="string", length=49, nullable=true)
     */
    protected $numeroAutorizacion;

    /**
     * @var string
     *
     * @ORM\Column(name="numeroRetencion", type="string", length=49, nullable=true)
     */
    protected $numeroRetencion;

    /**
     * @var string
     *
     * @ORM\Column(name="estado", type="string", length=49, nullable=true)
     */
    protected $estado;


    /**
     * Constructor
     */
    public function __construct() {
        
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
     * Set mediopago
     *
     * @param string $mediopago
     * @return PagosFactura
     */
    public function setMediopago($mediopago) {
        $this->mediopago = $mediopago;

        return $this;
    }

    /**
     * Get mediopago
     *
     * @return string 
     */
    public function getMediopago() {
        return $this->mediopago;
    }

    /**
     * Set saldo
     *
     * @param float $saldo
     * @return PagosFactura
     */
    public function setSaldo($saldo) {
        $this->saldo = $saldo;

        return $this;
    }

    /**
     * Get saldo
     *
     * @return float 
     */
    public function getSaldo() {
        return $this->saldo;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Factura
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
     * Set factura
     *
     * @param \FactelBundle\Entity\Factura $factura
     * @return PagosFactura
     */
    public function setFactura(\FactelBundle\Entity\Factura $factura) {
        $this->factura = $factura;

        return $this;
    }

    /**
     * Get factura
     *
     * @return \FactelBundle\Entity\Factura 
     */
    public function getFactura() {
        return $this->factura;
    }

    /**
     * Set abono
     *
     * @param float $abono
     * @return PagosFactura
     */
    public function setAbono($abono) {
        $this->abono = $abono;

        return $this;
    }

    /**
     * Get abono
     *
     * @return float 
     */
    public function getAbono() {
        return $this->abono;
    }

    /**
     * Set ultimosaldo
     *
     * @param float $ultimosaldo
     * @return PagosFactura
     */
    public function setUltimosaldo($ultimosaldo) {
        $this->ultimosaldo = $ultimosaldo;

        return $this;
    }

    /**
     * Get ultimosaldo
     *
     * @return float 
     */
    public function getUltimosaldo() {
        return $this->ultimosaldo;
    }

    /**
     * Set referencia
     *
     * @param string $referencia
     * @return PagosFactura
     */
    public function setReferencia($referencia) {
        $this->referencia = $referencia;

        return $this;
    }

    /**
     * Get referencia
     *
     * @return string 
     */
    public function getReferencia() {
        return $this->referencia;
    }

    /**
     * Set numeroAutorizacion
     *
     * @param string $numeroAutorizacion
     * @return PagosFactura
     */
    public function setNumeroAutorizacion($numeroAutorizacion) {
        $this->numeroAutorizacion = $numeroAutorizacion;

        return $this;
    }

    /**
     * Get numeroAutorizacion
     *
     * @return string 
     */
    public function getNumeroAutorizacion() {
        return $this->numeroAutorizacion;
    }

    /**
     * Set numeroRetencion
     *
     * @param string $numeroRetencion
     * @return PagosFactura
     */
    public function setNumeroRetencion($numeroRetencion) {
        $this->numeroRetencion = $numeroRetencion;

        return $this;
    }

    /**
     * Get numeroRetencion
     *
     * @return string 
     */
    public function getNumeroRetencion() {
        return $this->numeroRetencion;
    }

    /**
     * Set estado
     *
     * @param string $estado
     * @return PagosFactura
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
     * Set fecha
     *
     * @param \dateTime $fecha
     * @return PagosFactura
     */
    public function setFecha(\dateTime $fecha) {
        $this->fecha = $fecha;

        return $this;
    }

    /**
     * Get fecha
     *
     * @return \dateTime 
     */
    public function getFecha() {
        return $this->fecha;
    }

    /**
     * Set fechavence
     *
     * @param \dateTime $fechavence
     * @return PagosFactura
     */
    public function setFechavence(\dateTime $fechavence) {
        $this->fechavence = $fechavence;

        return $this;
    }

    /**
     * Get fechavence
     *
     * @return \dateTime 
     */
    public function getFechavence() {
        return $this->fechavence;
    }

}
