<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * PagosCompra
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\PagosCompraRepository")
 */
class PagosCompra {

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
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="pagoscompra")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\ManyToOne(targetEntity="Compra", inversedBy="pagoscompra")
     * @ORM\JoinColumn(name="compra_id", referencedColumnName="id", nullable=false)
     */
    protected $compra;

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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return Compra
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
     * Set compra
     *
     * @param \FactelBundle\Entity\Compra $compra
     * @return PagosCompra
     */
    public function setCompra(\FactelBundle\Entity\Compra $compra) {
        $this->compra = $compra;

        return $this;
    }

    /**
     * Get compra
     *
     * @return \FactelBundle\Entity\Compra 
     */
    public function getCompra() {
        return $this->compra;
    }

    /**
     * Set abono
     *
     * @param float $abono
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
     * @return PagosCompra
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
