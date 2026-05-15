<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Documento
 * @ORM\Table()
 * @ORM\Entity
 */
class Documento {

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
     * @ORM\ManyToOne(targetEntity="Empleado", inversedBy="documentos")
     * @ORM\JoinColumn(name="empleado_id", referencedColumnName="id", nullable=false)
     */
    protected $empleado;

    /**
     * @ORM\ManyToOne(targetEntity="Documentacion", inversedBy="documentos")
     * @ORM\JoinColumn(name="documentacion_id", referencedColumnName="id", nullable=false)
     */
    protected $documentacion;

    /**
     * @var string
     *
     * @ORM\Column(name="image", type="string")
     */
    protected $image;
    
     /**
     * @var boolean
     *
     * @ORM\Column(name="principal", type="boolean")
     */
    public $principal;

    /**
     * @var boolean
     *
     * @ORM\Column(name="personales", type="boolean")
     */
    public $personales;

    /**
     * @var boolean
     *
     * @ORM\Column(name="contratacion", type="boolean")
     */
    public $contratacion;

    /**
     * @var boolean
     *
     * @ORM\Column(name="laborales", type="boolean")
     */
    public $laborales;

    /**
     * @var boolean
     *
     * @ORM\Column(name="academicos", type="boolean")
     */
    public $academicos;

    /**
     * @var boolean
     *
     * @ORM\Column(name="parientes", type="boolean")
     */
    public $parientes;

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
     * @return Documento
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
     * Set documentacion
     *
     * @param \FactelBundle\Entity\Documentacion $documentacion
     * @return Documento
     */
    public function setDocumentacion(\FactelBundle\Entity\Documentacion $documentacion) {
        $this->documentacion = $documentacion;

        return $this;
    }

    /**
     * Get documentacion
     *
     * @return \FactelBundle\Entity\Documentacion 
     */
    public function getDocumentacion() {
        return $this->documentacion;
    }

     /**
     * Set image
     *
     * @param string $image
     * @return Emisor
     */
    public function setImage($image) {
        $this->image = $image;
        return $this;
    }

    /**
     * Get image
     *
     * @return string 
     */
    public function getImage() {
        return $this->image;
    }

    /**
     * Set principal
     *
     * @param boolean $principal
     * @return Documentacion
     */
    public function setPrincipal($principal) {
        $this->principal = $principal;

        return $this;
    }

    /**
     * Get principal
     *
     * @return boolean 
     */
    public function getPrincipal() {
        return $this->principal;
    }

    /**
     * Set personales
     *
     * @param boolean $personales
     * @return Documentacion
     */
    public function setPersonales($personales) {
        $this->personales = $personales;

        return $this;
    }

    /**
     * Get personales
     *
     * @return boolean 
     */
    public function getPersonales() {
        return $this->personales;
    }

    /**
     * Set contratacion
     *
     * @param boolean $contratacion
     * @return Documentacion
     */
    public function setContratacion($contratacion) {
        $this->contratacion = $contratacion;

        return $this;
    }

    /**
     * Get contratacion
     *
     * @return boolean 
     */
    public function getContratacion() {
        return $this->contratacion;
    }

    /**
     * Set laborales
     *
     * @param boolean $laborales
     * @return Documentacion
     */
    public function setLaborales($laborales) {
        $this->laborales = $laborales;

        return $this;
    }

    /**
     * Get laborales
     *
     * @return boolean 
     */
    public function getLaborales() {
        return $this->laborales;
    }

    /**
     * Set academicos
     *
     * @param boolean $academicos
     * @return Documentacion
     */
    public function setAcademicos($academicos) {
        $this->academicos = $academicos;

        return $this;
    }

    /**
     * Get academicos
     *
     * @return boolean 
     */
    public function getAcademicos() {
        return $this->academicos;
    }
    
    /**
     * Set parientes
     *
     * @param boolean $parientes
     * @return Documentacion
     */
    public function setParientes($parientes) {
        $this->parientes = $parientes;

        return $this;
    }

    /**
     * Get parientes
     *
     * @return boolean 
     */
    public function getParientes() {
        return $this->parientes;
    }
    
}
