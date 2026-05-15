<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * DatosParientes
 * @ORM\Table()
 * @ORM\Entity
 */
class DatosParientes {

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
     * @ORM\Column(name="nombres", type="string", length=50)
     */
    public $nombres;
    
    /**
     * @var string
     *
     * @ORM\Column(name="apellidos", type="string", length=50)
     */
    public $apellidos;

    /**
     * @var string
     *
     * @ORM\Column(name="telefono", type="string", length=20)
     */
    public $telefono;

    /**
     * @var string
     *
     * @ORM\Column(name="direccion", type="string", length=255)
     */
    public $direccion;

    /**
     * @var string
     *
     * @ORM\Column(name="tipoparentesco", type="string", length=255)
     */
    public $tipoparentesco;
    
    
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
     * @return DatosParientes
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
     * Set nombres
     *
     * @param string $nombres
     * @return DatosParientes
     */
    public function setNombres($nombres) {
        $this->nombres = $nombres;

        return $this;
    }

    /**
     * Get nombres
     *
     * @return string 
     */
    public function getNombres() {
        return $this->nombres;
    }
    
    /**
     * Set apellidos
     *
     * @param string $apellidos
     * @return DatosParientes
     */
    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;

        return $this;
    }

    /**
     * Get apellidos
     *
     * @return string 
     */
    public function getApellidos() {
        return $this->apellidos;
    }

    /**
     * Set telefono
     *
     * @param string $telefono
     * @return DatosParientes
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
     * Set direccion
     *
     * @param string $direccion
     * @return DatosParientes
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
     * Set tipoparentesco
     *
     * @param string $tipoparentesco
     * @return DatosParientes
     */
    public function setTipoparentesco($tipoparentesco) {
        $this->tipoparentesco = $tipoparentesco;

        return $this;
    }

    /**
     * Get tipoparentesco
     *
     * @return string 
     */
    public function getTipoparentesco() {
        return $this->tipoparentesco;
    }

}
