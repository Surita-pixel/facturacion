<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * ArqueoCaja
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\ArqueoCajaRepository")
 */
class ArqueoCaja {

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
     * @var \DateTime
     *
     * @ORM\Column(name="horaapertura", type="datetime")
     */
    protected $horaapertura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="horacierre", type="datetime")
     */
    protected $horacierre;

    /**
     * @var decimal
     *
     * @ORM\Column(name="montoinicial", type="decimal", scale=2)
     */
    protected $montoinicial;

    /**
     * @var decimal
     *
     * @ORM\Column(name="ingresos", type="decimal", scale=2)
     */
    protected $ingresos;

    /**
     * @var decimal
     *
     * @ORM\Column(name="egresos", type="decimal", scale=2)
     */
    protected $egresos;

    /**
     * @var decimal
     *
     * @ORM\Column(name="estimadocaja", type="decimal", scale=2)
     */
    protected $estimadocaja;

    /**
     * @var decimal
     *
     * @ORM\Column(name="efectivodisponible", type="decimal", scale=2)
     */
    protected $efectivodisponible;

    /**
     * @var decimal
     *
     * @ORM\Column(name="diferencia", type="decimal", scale=2)
     */
    protected $diferencia;

    /**
     * @var string
     *
     * @ORM\Column(name="comentario", type="string")
     */
    protected $comentario;

    /**
     * @ORM\ManyToOne(targetEntity="Cajas", inversedBy="arqueocaja")
     * @ORM\JoinColumn(name="caja_id", referencedColumnName="id" )
     */
    protected $cajas;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="arqueocaja")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="Factura", mappedBy="arqueocaja")
     */
    protected $facturas;

    /**
     * @var string
     *
     * @ORM\Column(name="estado", type="string", nullable=TRUE)
     */
    protected $estado;

    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set horaapertura
     *
     * @param \DateTime $horaapertura
     * @return ArqueoCaja
     */
    public function setHoraapertura($horaapertura) {
        $this->horaapertura = $horaapertura;

        return $this;
    }

    /**
     * Get horaapertura
     *
     * @return \DateTime 
     */
    public function getHoraapertura() {
        return $this->horaapertura;
    }

    /**
     * Set montoinicial
     *
     * @param float $montoinicial
     * @return Factura
     */
    public function setMontoinicial($montoinicial) {
        $this->montoinicial = $montoinicial;

        return $this;
    }

    /**
     * Get montoinicial
     *
     * @return float 
     */
    public function getMontoinicial() {
        return $this->montoinicial;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return ArqueoCaja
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
        $this->facturas = new \Doctrine\Common\Collections\ArrayCollection();
        
    }

    /**
     * Set cajas
     *
     * @param \FactelBundle\Entity\Cajas $cajas
     * @return ArqueoCaja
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
     * Add facturas
     *
     * @param \FactelBundle\Entity\Factura $facturas
     * @return ArqueoCaja
     */
    public function addFacturas(\FactelBundle\Entity\Factura $facturas) {
        $this->facturas[] = $facturas;

        return $this;
    }

    /**
     * Remove facturas
     *
     * @param \FactelBundle\Entity\Factura $facturas
     */
    public function removeFacturas(\FactelBundle\Entity\Factura $facturas) {
        $this->arqueocaja->removeElement($facturas);
    }

    /**
     * Get facturas
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getFacturas() {
        return $this->facturas;
    }

    
    /**
     * Set estado
     *
     * @param string $estado
     * @return ArqueoCaja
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
     * Set ingresos
     *
     * @param float $ingresos
     * @return ArqueoCaja
     */
    public function setIngresos($ingresos) {
        $this->ingresos = $ingresos;

        return $this;
    }

    /**
     * Get ingresos
     *
     * @return float 
     */
    public function getIngresos() {
        return $this->ingresos;
    }

    /**
     * Set egresos
     *
     * @param float $egresos
     * @return ArqueoCaja
     */
    public function setEgresos($egresos) {
        $this->egresos = $egresos;

        return $this;
    }

    /**
     * Get egresos
     *
     * @return float 
     */
    public function getEgresos() {
        return $this->egresos;
    }

    /**
     * Set estimadocaja
     *
     * @param float $estimadocaja
     * @return ArqueoCaja
     */
    public function setEstimadocaja($estimadocaja) {
        $this->estimadocaja = $estimadocaja;

        return $this;
    }

    /**
     * Get estimadocaja
     *
     * @return float 
     */
    public function getEstimadocaja() {
        return $this->estimadocaja;
    }

    /**
     * Set efectivodisponible
     *
     * @param float $efectivodisponible
     * @return ArqueoCaja
     */
    public function setEfectivodisponible($efectivodisponible) {
        $this->efectivodisponible = $efectivodisponible;

        return $this;
    }

    /**
     * Get efectivodisponible
     *
     * @return float 
     */
    public function getEfectivodisponible() {
        return $this->efectivodisponible;
    }

    /**
     * Set diferencia
     *
     * @param float $diferencia
     * @return ArqueoCaja
     */
    public function setDiferencia($diferencia) {
        $this->diferencia = $diferencia;

        return $this;
    }

    /**
     * Get diferencia
     *
     * @return float 
     */
    public function getDiferencia() {
        return $this->diferencia;
    }

    /**
     * Set comentario
     *
     * @param string $comentario
     * @return ArqueoCaja
     */
    public function setComentario($comentario) {
        $this->comentario = $comentario;

        return $this;
    }

    /**
     * Get comentario
     *
     * @return string 
     */
    public function getComentario() {
        return $this->comentario;
    }

     /**
     * Set horacierre
     *
     * @param \DateTime $horacierre
     * @return ArqueoCaja
     */
    public function setHoracierre($horacierre) {
        $this->horacierre = $horacierre;

        return $this;
    }

    /**
     * Get horacierre
     *
     * @return \DateTime 
     */
    public function getHoracierre() {
        return $this->horacierre;
    }
}
