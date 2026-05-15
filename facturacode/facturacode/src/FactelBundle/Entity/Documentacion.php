<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Documentacion
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\DocumentacionRepository")
 */
class Documentacion {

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
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=255)
     */
    public $nombre;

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
     * @var boolean
     *
     * @ORM\Column(name="obligatorio", type="boolean")
     */
    public $obligatorio;

    /**
     * @var boolean
     *
     * @ORM\Column(name="estado", type="boolean")
     */
    public $estado;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="documentaciones")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="Documento", mappedBy="documentaciones")
     */
    protected $documento;

    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     * @return Cliente
     */
    public function setNombre($nombre) {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string 
     */
    public function getNombre() {
        return $this->nombre;
    }
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->documento = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Documentacion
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
    
     /**
     * Set obligatorio
     *
     * @param boolean $obligatorio
     * @return Documentacion
     */
    public function setObligatorio($obligatorio) {
        $this->obligatorio = $obligatorio;

        return $this;
    }

    /**
     * Get obligatorio
     *
     * @return boolean 
     */
    public function getObligatorio() {
        return $this->obligatorio;
    }

     /**
     * Set estado
     *
     * @param boolean $estado
     * @return Documentacion
     */
    public function setEstado($estado) {
        $this->estado = $estado;

        return $this;
    }

    /**
     * Get estado
     *
     * @return boolean 
     */
    public function getEstado() {
        return $this->estado;
    }

    /**
     * Add documento
     *
     * @param \FactelBundle\Entity\Documento $documento
     * @return Emisor
     */
    public function addDocumento(\FactelBundle\Entity\Documento $documento) {
        $this->documento[] = $documento;

        return $this;
    }

    /**
     * Remove documento
     *
     * @param \FactelBundle\Entity\Documento $documento
     */
    public function removeDocumento(\FactelBundle\Entity\Documento $documento) {
        $this->documento->removeElement($documento);
    }

    /**
     * Get documento
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDocumento() {
        return $this->documento;
    }
}
