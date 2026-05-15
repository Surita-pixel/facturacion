<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * DatosPersonales
 * @ORM\Table()
 * @ORM\Entity
 */
class DatosPersonales {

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
     * @ORM\Column(name="genero", type="string", length=1)
     */
    public $genero;

    /**
     * @var string
     *
     * @ORM\Column(name="direccion", type="string", length=255)
     */
    public $direccion;

    /**
     * @var string
     *
     * @ORM\Column(name="lugarnacimiento", type="string", length=255)
     */
    public $lugarnacimiento;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="fechanacimiento", type="date")
     */
    protected $fechanacimiento;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", type="string", length=12)
     */
    public $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="estadocivil", type="string", length=255)
     */
    public $estadocivil;

    /**
     * @var string
     *
     * @ORM\Column(name="tiposangre", type="string", length=10)
     */
    public $tiposangre;

    /**
     * @var string
     *
     * @ORM\Column(name="etnia", type="string", length=30)
     */
    public $etnia;

    /**
     * @var string
     *
     * @ORM\Column(name="personasacargo", type="string", length=10)
     */
    public $personasacargo;
    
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
     * Set empleado
     *
     * @param \FactelBundle\Entity\Empleado $empleado
     * @return DatosPersonales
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
     * Set genero
     *
     * @param string $genero
     * @return Empleado
     */
    public function setGenero($genero) {
        $this->genero = $genero;

        return $this;
    }

    /**
     * Get genero
     *
     * @return string 
     */
    public function getGenero() {
        return $this->genero;
    }

    /**
     * Set direccion
     *
     * @param string $direccion
     * @return DatosPersonales
     */
    public function setDireccion($direccion) {
        $this->direccion = $direccion;

        return $this;
    }

    /**
     * Get direccion
     *
     * @return string 
     */
    public function getDireccion() {
        return $this->direccion;
    }

    /**
     * Set lugarnacimiento
     *
     * @param string $lugarnacimiento
     * @return DatosPersonales
     */
    public function setLugarnacimiento($lugarnacimiento) {
        $this->lugarnacimiento = $lugarnacimiento;

        return $this;
    }

    /**
     * Get lugarnacimiento
     *
     * @return string 
     */
    public function getLugarnacimiento() {
        return $this->lugarnacimiento;
    }

    /**
     * Set fechanacimiento
     *
     * @param \DateTime $fechanacimiento
     * @return DatosPersonales
     */
    public function setFechanacimiento($fechanacimiento) {
        $this->fechanacimiento = $fechanacimiento;

        return $this;
    }

    /**
     * Get fechanacimiento
     *
     * @return \DateTime 
     */
    public function getFechanacimiento() {
        return $this->fechanacimiento;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     * @return DatosPersonales
     */
    public function setTelefono($telefono) {
        $this->telefono = $telefono;

        return $this;
    }

    /**
     * Get telefono
     *
     * @return string 
     */
    public function getTelefono() {
        return $this->telefono;
    }

    /**
     * Set estadocivil
     *
     * @param string $estadocivil
     * @return DatosPersonales
     */
    public function setEstadocivil($estadocivil) {
        $this->estadocivil = $estadocivil;

        return $this;
    }

    /**
     * Get estadocivil
     *
     * @return string 
     */
    public function getEstadocivil() {
        return $this->estadocivil;
    }

    public function getEstadocivilString() {

        $abrev = "";
        if ($this->getEstadocivil() == "1" || $this->getEstadocivil() == 1) {
            $abrev = "Soltero/a";
        } else if ($this->getEstadocivil() == "2" || $this->getEstadocivil() == 2) {
            $abrev = "Casado/a";
        } else if ($this->getEstadocivil() == "3" || $this->getEstadocivil() == 3) {
            $abrev = "Unión libre o unión de hecho/a";
        } else if ($this->getEstadocivil() == "4" || $this->getEstadocivil() == 4) {
            $abrev = "Separado/a";
        } else if ($this->getEstadocivil() == "5" || $this->getEstadocivil() == 5) {
            $abrev = "Divorciado/a";
        } else {
            $abrev = "Viudo/a";
        }

        return $abrev;
    }

    /**
     * Set tiposangre
     *
     * @param string $tiposangre
     * @return DatosPersonales
     */
    public function setTiposangre($tiposangre) {
        $this->tiposangre = $tiposangre;

        return $this;
    }

    /**
     * Get tiposangre
     *
     * @return string 
     */
    public function getTiposangre() {
        return $this->tiposangre;
    }

    /**
     * Set etnia
     *
     * @param string $etnia
     * @return DatosPersonales
     */
    public function setEtnia($etnia) {
        $this->etnia = $etnia;

        return $this;
    }

    /**
     * Get etnia
     *
     * @return string 
     */
    public function getEtnia() {
        return $this->etnia;
    }

    /**
     * Set personasacargo
     *
     * @param string $personasacargo
     * @return DatosPersonales
     */
    public function setPersonasacargo($personasacargo) {
        $this->personasacargo = $personasacargo;

        return $this;
    }

    /**
     * Get personasacargo
     *
     * @return string 
     */
    public function getPersonasacargo() {
        return $this->personasacargo;
    }
    
}
