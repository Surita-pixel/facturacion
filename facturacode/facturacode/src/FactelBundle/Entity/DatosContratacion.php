<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * DatosContratacion
 * @ORM\Table()
 * @ORM\Entity
 */
class DatosContratacion {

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
     * @ORM\ManyToOne(targetEntity="Empleado", inversedBy="datospersonale")
     * @ORM\JoinColumn(name="empleado_id", referencedColumnName="id", nullable=false)
     */
    protected $empleado;

    /**
     * @var string
     *
     * @ORM\Column(name="tipocontrato", type="string", length=50)
     */
    public $tipocontrato;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechainicio", type="date")
     */
    protected $fechainicio;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechafin", type="date")
     */
    protected $fechafin;

    /**
     * @var string
     *
     * @ORM\Column(name="cargo", type="string", length=10)
     */
    public $cargo;

    /**
     * @var string
     *
     * @ORM\Column(name="periodopago", type="string", length=10)
     */
    public $periodopago;

     /**
     * @var float
     *
     * @ORM\Column(name="salario", type="decimal", scale=5)
     */
    protected $salario;

    /**
     * @ORM\ManyToOne(targetEntity="JornadaLaboral", inversedBy="datoscontratacion")
     * @ORM\JoinColumn(name="jornadalaboral_id", referencedColumnName="id")
     */
    protected $jornadalaboral;

     /**
     * @ORM\ManyToOne(targetEntity="IndiceRiesgo", inversedBy="datoscontratacion")
     * @ORM\JoinColumn(name="indiceriesgo_id", referencedColumnName="id")
     */
    protected $indiceriesgo;

     /**
     * @var boolean
     *
     * @ORM\Column(name="funcionesconfianza", type="boolean", nullable=TRUE)
     */
    protected $funcionesconfianza;

    /**
     * @var string
     *
     * @ORM\Column(name="acumuladecimos", type="string", length=2)
     */
    public $acumuladecimos;

    /**
     * @var string
     *
     * @ORM\Column(name="fondoreserva", type="string", length=2)
     */
    public $fondoreserva;
    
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
        $this->funcionesconfianza = true;
    }

    /**
     * Set empleado
     *
     * @param \FactelBundle\Entity\Empleado $empleado
     * @return DatosContratacion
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
     * Set tipocontrato
     *
     * @param string $tipocontrato
     * @return DatosContratacion
     */
    public function setTipocontrato($tipocontrato) {
        $this->tipocontrato = $tipocontrato;

        return $this;
    }

    /**
     * Get tipocontrato
     *
     * @return string 
     */
    public function getTipocontrato() {
        return $this->tipocontrato;
    }
    public function getTipocontratoString() {

        $abrev = "";
        if ($this->getTipocontrato() == "1" || $this->getTipocontrato() == 1) {
            $abrev = "Por obra o labor";
        } else if ($this->getTipocontrato() == "2" || $this->getTipocontrato() == 2) {
            $abrev = "Término Fijo.";
        } else if ($this->getTipocontrato() == "3" || $this->getTipocontrato() == 3) {
            $abrev = "Término Indefinido";
        } else if ($this->getTipocontrato() == "4" || $this->getTipocontrato() == 4) {
            $abrev = "Aprendizaje";
        } else if ($this->getTipocontrato() == "5" || $this->getTipocontrato() == 5) {
            $abrev = "Temporal, ocasional o accidental";
        } else {
            $abrev = $this->getTipocontrato();
        }

        return $abrev;
    }

    /**
     * Set fechainicio
     *
     * @param \DateTime $fechainicio
     * @return DatosContratacion
     */
    public function setFechainicio($fechainicio) {
        $this->fechainicio = $fechainicio;

        return $this;
    }

    /**
     * Get fechainicio
     *
     * @return \DateTime 
     */
    public function getFechainicio() {
        return $this->fechainicio;
    }

    /**
     * Set fechafin
     *
     * @param \DateTime $fechafin
     * @return DatosContratacion
     */
    public function setFechafin($fechafin) {
        $this->fechafin = $fechafin;

        return $this;
    }

    /**
     * Get fechafin
     *
     * @return \DateTime 
     */
    public function getFechafin() {
        return $this->fechafin;
    }

    /**
     * Set cargo
     *
     * @param string $cargo
     * @return DatosContratacion
     */
    public function setCargo($cargo) {
        $this->cargo = $cargo;

        return $this;
    }

    /**
     * Get cargo
     *
     * @return string 
     */
    public function getCargo() {
        return $this->cargo;
    }

    /**
     * Set periodopago
     *
     * @param string $periodopago
     * @return DatosContratacion
     */
    public function setPeriodopago($periodopago) {
        $this->periodopago = $periodopago;

        return $this;
    }

    /**
     * Get periodopago
     *
     * @return string 
     */
    public function getPeriodopago() {
        return $this->periodopago;
    }
    
    /**
     * Set salario
     *
     * @param float $salario
     * @return DatosContratacion
     */
    public function setSalario($salario) {
        $this->salario = $salario;

        return $this;
    }

    /**
     * Get salario
     *
     * @return float 
     */
    public function getSalario() {
        return $this->salario;
    }

    /**
     * Set jornadalaboral
     *
     * @param \FactelBundle\Entity\JornadaLaboral $jornadalaboral
     *
     * @return DatosContratacion
     */
    public function setJornadalaboral(\FactelBundle\Entity\JornadaLaboral $jornadalaboral) {
        $this->jornadalaboral = $jornadalaboral;

        return $this;
    }

    /**
     * Get jornadalaboral
     *
     * @return \FactelBundle\Entity\JornadaLaboral
     */
    public function getJornadalaboral() {
        return $this->jornadalaboral;
    }
    
    /**
     * Set indiceriesgo
     *
     * @param \FactelBundle\Entity\IndiceRiesgo $indiceriesgo
     *
     * @return DatosContratacion
     */
    public function setIndiceriesgo(\FactelBundle\Entity\IndiceRiesgo $indiceriesgo) {
        $this->indiceriesgo = $indiceriesgo;

        return $this;
    }

    /**
     * Get indiceriesgo
     *
     * @return \FactelBundle\Entity\IndiceRiesgo
     */
    public function getIndiceriesgo() {
        return $this->indiceriesgo;
    }

    /**
     * Set funcionesconfianza
     *
     * @param boolean $funcionesconfianza
     * @return DatosContratacion
     */
    public function setFuncionesconfianza($funcionesconfianza) {
        $this->funcionesconfianza = $funcionesconfianza;

        return $this;
    }

    /**
     * Get funcionesconfianza
     *
     * @return boolean 
     */
    public function getFuncionesconfianza() {
        return $this->funcionesconfianza;
    }

    /**
     * Set acumuladecimos
     *
     * @param string $acumuladecimos
     * @return DatosContratacion
     */
    public function setAcumuladecimos($acumuladecimos) {
        $this->acumuladecimos = $acumuladecimos;

        return $this;
    }

    /**
     * Get acumuladecimos
     *
     * @return string 
     */
    public function getAcumuladecimos() {
        return $this->acumuladecimos;
    }

    /**
     * Set fondoreserva
     *
     * @param string $fondoreserva
     * @return DatosContratacion
     */
    public function setFondoreserva($fondoreserva) {
        $this->fondoreserva = $fondoreserva;
        return $this;
    }

    /**
     * Get fondoreserva
     *
     * @return string 
     */
    public function getFondoreserva() {
        return $this->fondoreserva;
    }
}
