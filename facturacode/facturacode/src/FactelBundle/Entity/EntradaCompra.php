<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Compra
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\EntradaCompraRepository")
 */
class EntradaCompra {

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
     * @ORM\Column(name="numeroFactura", type="string", length=40)
     */
    protected $numeroFactura;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechaEmision", type="date")
     */
    protected $fechaEmision;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="entradacompras")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    
       /**
     * @ORM\ManyToOne(targetEntity="Establecimiento", inversedBy="entradacompras")
     * @ORM\JoinColumn(name="establecimiento_id", referencedColumnName="id", nullable=true)
     */
    protected $establecimiento;


    /**
     * @ORM\ManyToOne(targetEntity="User", inversedBy="entradacompras")
     * @ORM\JoinColumn(name="user_id", referencedColumnName="id", nullable=false)
     */
    protected $usuarios;

    /**
     * @ORM\OneToMany(targetEntity="DetalleEntradaCompra", mappedBy="entradacompra", cascade={"persist"})
     */
    protected $detallesEntradaCompra;


    /**
     * @var decimal
     *
     * @ORM\Column(name="totalSinImpuestos", type="decimal", scale=2)
     */
    protected $totalSinImpuestos;

    /**
     * @var float
     *
     * @ORM\Column(name="totalDescuento", type="decimal", scale=2)
     */
    protected $totalDescuento = 0.00;

    /**
     * @var string
     *
     * @ORM\Column(name="secuencial", type="string", length=9)
     */
    protected $secuencial;

    /**
     * @var string
     *
     * @ORM\Column(name="observacion", type="string", length=900)
     */
    protected $observacion;

    

    /**
     * @var float
     *
     * @ORM\Column(name="valorICE", type="decimal", scale=2)
     */
    protected $valorICE = 0.00;

    /**
     * @var float
     *
     * @ORM\Column(name="subTotalIva0", type="decimal", scale=2)
     */
    protected $subTotalIva0 = 0.00;
    
    /**
     * @var float
     *
     * @ORM\Column(name="subTotalIva12", type="decimal", scale=2)
     */
    protected $subTotalIva12 = 0.00;

    /**
     * @var float
     *
     * @ORM\Column(name="iva12", type="decimal", scale=2)
     */
    protected $iva12 = 0.00;

    /**
     * @var float
     *
     * @ORM\Column(name="propina", type="decimal", scale=2)
     */
    protected $propina = 0.00;

    /**
     * @var float
     *
     * @ORM\Column(name="valorTotal", type="decimal", scale=2)
     */
    protected $valorTotal;

     /**
     * @var integer
     *
     * @ORM\Column(name="costoUnitario", type="decimal", scale=2)
     */
    public $costoUnitario;
   
    /**
     * @var float
     *
     * @ORM\Column(name="retencionCreadaId", type="integer", nullable=true)
     */
    protected $retencionCreadaId;
    
     /**
     * @var boolean
     *
     * @ORM\Column(name="facturaFisica", type="boolean", nullable=TRUE)
     */
    protected $facturaFisica = false;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->detallesEntradaCompra = new \Doctrine\Common\Collections\ArrayCollection();
    }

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
     * Set numeroFactura
     *
     * @param string $numeroFactura
     *
     * @return EntradaCompra
     */
    public function setNumeroFactura($numeroFactura)
    {
        $this->numeroFactura = $numeroFactura;

        return $this;
    }

    /**
     * Get numeroFactura
     *
     * @return string
     */
    public function getNumeroFactura()
    {
        return $this->numeroFactura;
    }

    /**
     * Set fechaEmision
     *
     * @param \DateTime $fechaEmision
     *
     * @return EntradaCompra
     */
    public function setFechaEmision($fechaEmision)
    {
        $this->fechaEmision = $fechaEmision;

        return $this;
    }

    /**
     * Get fechaEmision
     *
     * @return \DateTime
     */
    public function getFechaEmision()
    {
        return $this->fechaEmision;
    }

    
    /**
     * Set totalSinImpuestos
     *
     * @param string $totalSinImpuestos
     *
     * @return EntradaCompra
     */
    public function setTotalSinImpuestos($totalSinImpuestos)
    {
        $this->totalSinImpuestos = $totalSinImpuestos;

        return $this;
    }

    /**
     * Get totalSinImpuestos
     *
     * @return string
     */
    public function getTotalSinImpuestos()
    {
        return $this->totalSinImpuestos;
    }

    /**
     * Set totalDescuento
     *
     * @param string $totalDescuento
     *
     * @return EntradaCompra
     */
    public function setTotalDescuento($totalDescuento)
    {
        $this->totalDescuento = $totalDescuento;

        return $this;
    }

    /**
     * Get totalDescuento
     *
     * @return string
     */
    public function getTotalDescuento()
    {
        return $this->totalDescuento;
    }

    /**
     * Set valorICE
     *
     * @param string $valorICE
     *
     * @return EntradaCompra
     */
    public function setValorICE($valorICE)
    {
        $this->valorICE = $valorICE;

        return $this;
    }

    /**
     * Get valorICE
     *
     * @return string
     */
    public function getValorICE()
    {
        return $this->valorICE;
    }

    /**
     * Set subTotalIva0
     *
     * @param string $subTotalIva0
     *
     * @return EntradaCompra
     */
    public function setSubTotalIva0($subTotalIva0)
    {
        $this->subTotalIva0 = $subTotalIva0;

        return $this;
    }

    /**
     * Get subTotalIva0
     *
     * @return string
     */
    public function getSubTotalIva0()
    {
        return $this->subTotalIva0;
	}

     /**
     * Set costoUnitario
     *
     * @param float $costoUnitario
     * @return EntradaCompra
     */
    public function setCostoUnitario($costoUnitario)
    {
        $this->costoUnitario = $costoUnitario;

        return $this;
    }

    /**
     * Get precioUnitario
     *
     * @return float 
     */
    public function getCostoUnitario()
    {
        return $this->costoUnitario;
    }

    /**
     * Set subTotalIva12
     *
     * @param string $subTotalIva12
     *
     * @return EntradaCompra
     */
    public function setSubTotalIva12($subTotalIva12)
    {
        $this->subTotalIva12 = $subTotalIva12;

        return $this;
    }

    /**
     * Get subTotalIva12
     *
     * @return string
     */
    public function getSubTotalIva12()
    {
        return $this->subTotalIva12;
    }

    /**
     * Set iva12
     *
     * @param string $iva12
     *
     * @return EntradaCompra
     */
    public function setIva12($iva12)
    {
        $this->iva12 = $iva12;

        return $this;
    }

    /**
     * Get iva12
     *
     * @return string
     */
    public function getIva12()
    {
        return $this->iva12;
    }

    /**
     * Set propina
     *
     * @param string $propina
     *
     * @return EntradaCompra
     */
    public function setPropina($propina)
    {
        $this->propina = $propina;

        return $this;
    }

    /**
     * Get propina
     *
     * @return string
     */
    public function getPropina()
    {
        return $this->propina;
    }

    /**
     * Set valorTotal
     *
     * @param string $valorTotal
     *
     * @return EntradaCompra
     */
    public function setValorTotal($valorTotal)
    {
        $this->valorTotal = $valorTotal;

        return $this;
    }

    /**
     * Get valorTotal
     *
     * @return string
     */
    public function getValorTotal()
    {
        return $this->valorTotal;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     *
     * @return EntradaCompra
     */
    public function setEmisor(\FactelBundle\Entity\Emisor $emisor)
    {
        $this->emisor = $emisor;

        return $this;
    }

    /**
     * Get emisor
     *
     * @return \FactelBundle\Entity\Emisor
     */
    public function getEmisor()
    {
        return $this->emisor;
    }

    /**
     * Set establecimiento
     *
     * @param \FactelBundle\Entity\Establecimiento $establecimiento
     *
     * @return EntradaCompra
     */
    public function setEstablecimiento(\FactelBundle\Entity\Establecimiento $establecimiento)
    {
        $this->establecimiento = $establecimiento;

        return $this;
    }

    /**
     * Get establecimiento
     *
     * @return \FactelBundle\Entity\Establecimiento
     */
    public function getEstablecimiento()
    {
        return $this->establecimiento;
    }

    /**
     * Set usuarios
     *
     * @param \FactelBundle\Entity\User $usuarios
     *
     * @return EntradaCompra
     */
    public function setUsuarios(\FactelBundle\Entity\User $usuarios)
    {
        $this->usuarios = $usuarios;

        return $this;
    }

    /**
     * Get usuarios
     *
     * @return \FactelBundle\Entity\User
     */
    public function getUsuarios()
    {
        return $this->usuarios;
    }

    /**
     * Add detallesEntradaCompra
     *
     * @param \FactelBundle\Entity\DetalleEntradaCompra $detallesEntradaCompra
     *
     * @return EntradaCompra
     */
    public function addDetallesEntradaCompra(\FactelBundle\Entity\DetalleEntradaCompra $detallesEntradaCompra)
    {
        $this->detallesEntradaCompra[] = $detallesEntradaCompra;

        return $this;
    }

    /**
     * Remove detallesEntradaCompra
     *
     * @param \FactelBundle\Entity\DetalleEntradaCompra $detallesEntradaCompra
     */
    public function removeDetallesEntradaCompra(\FactelBundle\Entity\DetalleEntradaCompra $detallesEntradaCompra)
    {
        $this->detallesEntradaCompra->removeElement($detallesEntradaCompra);
    }

    /**
     * Get detallesEntradaCompra
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getDetallesEntradaCompra()
    {
        return $this->detallesEntradaCompra;
    }

    /**
     * Set retencionCreadaId
     *
     * @param $retencionCreadaId
     *
     * @return EntradaCompra
     */
    public function setRetencionCreadaId($retencionCreadaId = null)
    {
        $this->retencionCreadaId = $retencionCreadaId;

        return $this;
    }

    /**
     * Get retencionCreadaId
     *
     * @return \int
     */
    public function getRetencionCreadaId()
    {
        return $this->retencionCreadaId;
    }



    /**
     * Set facturaFisica
     *
     * @param boolean $facturaFisica
     *
     * @return EntradaCompra
     */
    public function setFacturaFisica($facturaFisica)
    {
        $this->facturaFisica = $facturaFisica;

        return $this;
    }

    /**
     * Get facturaFisica
     *
     * @return boolean
     */
    public function getFacturaFisica()
    {
        return $this->facturaFisica;
    }

    /**
     * Set secuencial
     *
     * @param string $secuencial
     * @return Factura
     */
    public function setSecuencial($secuencial) {
        $this->secuencial = $secuencial;

        return $this;
    }

    /**
     * Get secuencial
     *
     * @return string 
     */
    public function getSecuencial() {
        return $this->secuencial;
    }

    /**
     * Set observacion
     *
     * @param string $observacion
     * @return Factura
     */
    public function setObservacion($observacion) {
        $this->observacion = $observacion;

        return $this;
    }

    /**
     * Get observacion
     *
     * @return string 
     */
    public function getObservacion() {
        return $this->observacion;
    }
}
