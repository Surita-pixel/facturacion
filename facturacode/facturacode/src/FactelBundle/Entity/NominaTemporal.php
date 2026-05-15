<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * NominaTemporal
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\NominaTemporalRepository")
 */
class NominaTemporal {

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
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="nominaTemporal")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\ManyToOne(targetEntity="Empleado", inversedBy="nominaTemporal")
     * @ORM\JoinColumn(name="empleado_id", referencedColumnName="id", nullable=false)
     */
    protected $empleado;

    /**
     * @var string
     * @ORM\Column(name="suplementaria", type="string", length=255, nullable=true)
     */
    protected $suplementaria;

    /**
     * @var string
     * @ORM\Column(name="extraordinaria", type="string", length=255, nullable=true)
     */
    protected $extraordinaria;

    /**
     * @var decimal
     * @ORM\Column(name="totalextras", type="decimal", scale=2)
     */
    protected $totalextras;

    /**
     * @var string
     * @ORM\Column(name="otros", type="text", length=65535, nullable=true)
     */
    protected $otros;

    /**
     * @var decimal
     * @ORM\Column(name="totalotros", type="decimal", scale=2)
     */
    protected $totalotros;

    /**
     * @var string
     * @ORM\Column(name="otrosingresos", type="text", length=65535, nullable=true)
     */
    protected $otrosingresos;

    /**
     * @var decimal
     * @ORM\Column(name="totalotrosingresos", type="decimal", scale=2)
     */
    protected $totalotrosingresos;

    /**
     * @var decimal
     * @ORM\Column(name="remuneracionpreliminar", type="decimal", scale=2)
     */
    protected $remuneracionpreliminar;

    /**
     * @var decimal
     * @ORM\Column(name="rmu", type="decimal", scale=2)
     */
    protected $rmu;

    /**
     * @var string
     * @ORM\Column(name="tercersueldo", type="string", length=255, nullable=true)
     */
    protected $tercersueldo;
    
    /**
     * @var bool
     *
     * @ORM\Column(name="diastercersueldo", type="boolean", nullable=true)
     */
    protected $diastercersueldo;

    /**
     * @var decimal
     * @ORM\Column(name="totaltercersueldo", type="decimal", scale=2)
     */
    protected $totaltercersueldo;
    
    /**
     * @var string
     * @ORM\Column(name="cuartosueldo", type="string", length=255, nullable=true)
     */
    protected $cuartosueldo;

    /**
     * @var bool
     *
     * @ORM\Column(name="diascuartosueldo", type="boolean", nullable=true)
     */
    protected $diascuartosueldo;

     /**
     * @var decimal
     * @ORM\Column(name="totalcuartosueldo", type="decimal", scale=2)
     */
    protected $totalcuartosueldo;

    /**
     * @var string
     * @ORM\Column(name="fondoreserva", type="string", length=255, nullable=true)
     */
    protected $fondoreserva;

     /**
     * @var decimal
     * @ORM\Column(name="totalfondoreserva", type="decimal", scale=2)
     */
    protected $totalfondoreserva;

     /**
     * @var decimal
     * @ORM\Column(name="totalbeneficios", type="decimal", scale=2)
     */
    protected $totalbeneficios;

     /**
     * @var decimal
     * @ORM\Column(name="ingresoscalculados", type="decimal", scale=2)
     */
    protected $ingresoscalculados;

    /**
     * @var string
     * @ORM\Column(name="deducciones", type="text", length=65535, nullable=true)
     */
    protected $deducciones;

    /**
     * @var bool
     *
     * @ORM\Column(name="iesspersonal", type="boolean", nullable=true)
     */
    protected $iesspersonal;

     /**
     * @var decimal
     * @ORM\Column(name="totaldeducciones", type="decimal", scale=2)
     */
    protected $totaldeducciones;

     /**
     * @var decimal
     * @ORM\Column(name="liquidopagar", type="decimal", scale=2)
     */
    protected $liquidopagar;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechapago", type="datetime", nullable=true)
     */
    protected $fechapago;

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
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return NominaTemporal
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
     * Set empleado
     *
     * @param \FactelBundle\Entity\Empleado $empleado
     * @return NominaTemporal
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
     * @param string $suplementaria
     * @return NominaTemporal
     */
    public function setSuplementaria($suplementaria)
    {
        $this->suplementaria = $suplementaria;
        return $this;
    }
    /**
     * @return string
     */
    public function getSuplementaria()
    {
        return $this->suplementaria;
    }

    /**
     * @param string $extraordinaria
     * @return NominaTemporal
     */
    public function setExtraordinaria($extraordinaria)
    {
        $this->extraordinaria = $extraordinaria;
        return $this;
    }
    /**
     * @return string
     */
    public function getExtraordinaria()
    {
        return $this->extraordinaria;
    }

    /**
     * @param float $totalextras
     * @return NominaTemporal
     */
    public function setTotalextras($totalextras)
    {
        $this->totalextras = $totalextras;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotalextras()
    {
        return $this->totalextras;
    }

    /**
     * @param string $otros
     * @return NominaTemporal
     */
    public function setOtros($otros)
    {
        $this->otros = $otros;
        return $this;
    }
    /**
     * @return string 
     */
    public function getOtros()
    {
        return $this->otros;
    }

    /**
     * @param string $totalotros
     * @return NominaTemporal
     */
    public function setTotalotros($totalotros)
    {
        $this->totalotros = $totalotros;
        return $this;
    }
    /**
     * @return string 
     */
    public function getTotalotros()
    {
        return $this->totalotros;
    }

    /**
     * @param string $otrosingresos
     * @return NominaTemporal
     */
    public function setOtrosingresos($otrosingresos)
    {
        $this->otrosingresos = $otrosingresos;
        return $this;
    }
    /**
     * @return string 
     */
    public function getOtrosingresos()
    {
        return $this->otrosingresos;
    }

    /**
     * @param string $totalotrosingresos
     * @return NominaTemporal
     */
    public function setTotalotrosingresos($totalotrosingresos)
    {
        $this->totalotrosingresos = $totalotrosingresos;
        return $this;
    }
    /**
     * @return string 
     */
    public function getTotalotrosingresos()
    {
        return $this->totalotrosingresos;
    }
    
    /**
     * @param float $remuneracionpreliminar
     * @return NominaTemporal
     */
    public function setRemuneracionpreliminar($remuneracionpreliminar)
    {
        $this->remuneracionpreliminar = $remuneracionpreliminar;
        return $this;
    }
    /**
     * @return float 
     */
    public function getRemuneracionpreliminar()
    {
        return $this->remuneracionpreliminar;
    }

    /**
     * @param float $rmu
     * @return NominaTemporal
     */
    public function setRmu($rmu)
    {
        $this->rmu = $rmu;
        return $this;
    }
    /**
     * @return float 
     */
    public function getRmu()
    {
        return $this->rmu;
    }
    
    /**
     * @param string $tercersueldo
     * @return NominaTemporal
     */
    public function setTercersueldo($tercersueldo)
    {
        $this->tercersueldo = $tercersueldo;
        return $this;
    }
    /**
     * @return string
     */
    public function getTercersueldo()
    {
        return $this->tercersueldo;
    }

    /**
     * @param boolean $diastercersueldo
     * @return NominaTemporal
     */
    public function setDiastercersueldo($diastercersueldo)
    {
        $this->diastercersueldo = $diastercersueldo;
        return $this;
    }
    /**
     * @return boolean 
     */
    public function getDiastercersueldo()
    {
        return $this->diastercersueldo;
    }

    /**
     * @param float $totaltercersueldo
     * @return NominaTemporal
     */
    public function setTotaltercersueldo($totaltercersueldo)
    {
        $this->totaltercersueldo = $totaltercersueldo;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotaltercersueldo()
    {
        return $this->totaltercersueldo;
    }

    /**
     * @param string $cuartosueldo
     * @return NominaTemporal
     */
    public function setCuartosueldo($cuartosueldo)
    {
        $this->cuartosueldo = $cuartosueldo;
        return $this;
    }
    /**
     * @return string
     */
    public function getCuartosueldo()
    {
        return $this->cuartosueldo;
    }

    /**
     * @param boolean $diascuartosueldo
     * @return NominaTemporal
     */
    public function setDiascuartosueldo($diascuartosueldo)
    {
        $this->diascuartosueldo = $diascuartosueldo;
        return $this;
    }
    /**
     * @return boolean 
     */
    public function getDiascuartosueldo()
    {
        return $this->diascuartosueldo;
    }

    /**
     * @param float $totalcuartosueldo
     * @return NominaTemporal
     */
    public function setTotalcuartosueldo($totalcuartosueldo)
    {
        $this->totalcuartosueldo = $totalcuartosueldo;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotalcuartosueldo()
    {
        return $this->totalcuartosueldo;
    }

    /**
     * @param string $fondoreserva
     * @return NominaTemporal
     */
    public function setFondoreserva($fondoreserva)
    {
        $this->fondoreserva = $fondoreserva;
        return $this;
    }
    /**
     * @return string
     */
    public function getFondoreserva()
    {
        return $this->fondoreserva;
    }

    /**
     * @param float $totalfondoreserva
     * @return NominaTemporal
     */
    public function setTotalfondoreserva($totalfondoreserva)
    {
        $this->totalfondoreserva = $totalfondoreserva;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotalfondoreserva()
    {
        return $this->totalfondoreserva;
    }

    /**
     * @param float $totalbeneficios
     * @return NominaTemporal
     */
    public function setTotalbeneficios($totalbeneficios)
    {
        $this->totalbeneficios = $totalbeneficios;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotalbeneficios()
    {
        return $this->totalbeneficios;
    }

    /**
     * @param float $ingresoscalculados
     * @return NominaTemporal
     */
    public function setIngresoscalculados($ingresoscalculados)
    {
        $this->ingresoscalculados = $ingresoscalculados;
        return $this;
    }
    /**
     * @return float 
     */
    public function getIngresoscalculados()
    {
        return $this->ingresoscalculados;
    }

    /**
     * @param string $deducciones
     * @return NominaTemporal
     */
    public function setDeducciones($deducciones)
    {
        $this->deducciones = $deducciones;
        return $this;
    }
    /**
     * @return string 
     */
    public function getDeducciones()
    {
        return $this->deducciones;
    }

    /**
     * @param boolean $iesspersonal
     * @return NominaTemporal
     */
    public function setIesspersonal($iesspersonal)
    {
        $this->iesspersonal = $iesspersonal;
        return $this;
    }
    /**
     * @return boolean 
     */
    public function getIesspersonal()
    {
        return $this->iesspersonal;
    }

    /**
     * @param float $totaldeducciones
     * @return NominaTemporal
     */
    public function setTotaldeducciones($totaldeducciones)
    {
        $this->totaldeducciones = $totaldeducciones;
        return $this;
    }
    /**
     * @return float 
     */
    public function getTotaldeducciones()
    {
        return $this->totaldeducciones;
    }

    /**
     * @param float $liquidopagar
     * @return NominaTemporal
     */
    public function setLiquidopagar($liquidopagar)
    {
        $this->liquidopagar = $liquidopagar;
        return $this;
    }
    /**
     * @return float 
     */
    public function getLiquidopagar()
    {
        return $this->liquidopagar;
    }

    /**
     * Set fechapago
     *
     * @param \dateTime $fechapago
     * @return Factura
     */
    public function setFechapago(\dateTime $fechapago)
    {
        $this->fechapago = $fechapago;

        return $this;
    }

    /**
     * Get fechapago
     *
     * @return \dateTime 
     */
    public function getFechapago()
    {
        return $this->fechapago;
    }
}
