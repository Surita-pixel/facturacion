<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * PagosTotalesFactura
 * @ORM\Entity()
 */
class PagosTotalesCompra {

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
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="pagostotalescompra")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    
    /**
     * @var string
     *
     * @ORM\Column(name="datosJson", type="string")
     */
    protected $datosjson;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fecha", type="datetime", nullable=true)
     */
    protected $fecha;


    /**
     * @var decimal
     *
     * @ORM\Column(name="saldoTotal", type="decimal", scale=2)
     */
    protected $saldototal;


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
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return PagosTotalesCompra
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
     * Set datosjson
     *
     * @param string $datosjson
     * @return PagosTotalesCompra
     */
    public function setDatosjson($datosjson) {
        $this->datosjson = $datosjson;

        return $this;
    }

    /**
     * Get datosjson
     *
     * @return string 
     */
    public function getDatosjson() {
        return $this->datosjson;
    }

    /**
     * Set fecha
     *
     * @param \dateTime $fecha
     * @return PagosTotalesCompra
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
     * Set saldototal
     *
     * @param float $saldototal
     * @return PagosTotalesCompra
     */
    public function setSaldototal($saldototal) {
        $this->saldototal = $saldototal;

        return $this;
    }

    /**
     * Get saldototal
     *
     * @return float 
     */
    public function getSaldototal() {
        return $this->saldototal;
    }

    

    /**
     * Set abono
     *
     * @param float $abono
     * @return PagosTotalesCompra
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
}
