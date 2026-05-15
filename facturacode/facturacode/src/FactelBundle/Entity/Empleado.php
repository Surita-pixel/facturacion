<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Empleado
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\EmpleadoRepository")
 */
class Empleado {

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
     * @ORM\OneToMany(targetEntity="ActivosFijos", mappedBy="empleado")
     */
    private $activosFijos;
 

    /**
     * @var string
     *
     * @ORM\Column(name="codigoEmpleado", type="string", length=255,unique=true)
     */
    public $codigoEmpleado;

    /**
     * @var string
     *
     * @ORM\Column(name="tipoDocumento", type="string", length=255)
     */
    public $tipoDocumento;

    /**
     * @var string
     *
     * @ORM\Column(name="identificacion", type="string", length=255)
     */
    public $identificacion;

    /**
     * @var string
     *
     * @ORM\Column(name="primerNombre", type="string", length=255)
     */
    public $primerNombre;

    /**
     * @var string
     *
     * @ORM\Column(name="segundoNombre", type="string", length=255)
     */
    public $segundoNombre;

    /**
     * @var string
     *
     * @ORM\Column(name="primerApellido", type="string", length=255)
     */
    public $primerApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="segundoApellido", type="string", length=255)
     */
    public $segundoApellido;

    /**
     * @var string
     *
     * @ORM\Column(name="correo", type="string", length=255)
     */
    public $correo;

     /**
     * @var integer
     *
     * @ORM\Column(name="estado", type="integer", length=1)
     */
    public $estado;

    /**
     * @var string
     *
     * @ORM\Column(name="foto", type="string", length=255)
     */
    public $foto;
    
    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="empleados")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="DatosPersonales", mappedBy="empleado")
     */
    protected $datospersonales;

    /**
     * @ORM\OneToMany(targetEntity="DatosContratacion", mappedBy="empleado")
     */
    protected $datoscontratacion;

    /**
     * @ORM\OneToMany(targetEntity="DatosLaborales", mappedBy="empleado")
     */
    protected $datoslaborales;

    /**
     * @ORM\OneToMany(targetEntity="DatosAcademicos", mappedBy="empleado")
     */
    protected $datosacademicos;

    /**
     * @ORM\OneToMany(targetEntity="DatosParientes", mappedBy="empleado")
     */
    protected $datosparientes;

    /**
     * @ORM\OneToMany(targetEntity="Documento", mappedBy="empleado")
     */
    protected $documento;

    /**
     * @ORM\OneToMany(targetEntity="NominaTemporal", mappedBy="emisor")
     */
    protected $nominaTemporal;
    
    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * Set codigoEmpleado
     *
     * @param string $codigoEmpleado
     * @return Empleado
     */
    public function setCodigoEmpleado($codigoEmpleado) {
        $this->codigoEmpleado = $codigoEmpleado;

        return $this;
    }

    /**
     * Get codigoEmpleado
     *
     * @return string 
     */
    public function getCodigoEmpleado() {
        return $this->codigoEmpleado;
    }

    /**
     * Set tipoDocumento
     *
     * @param string $tipoDocumento
     * @return Empleado
     */
    public function setTipoDocumento($tipoDocumento) {
        $this->tipoDocumento = $tipoDocumento;

        return $this;
    }

    /**
     * Get tipoDocumento
     *
     * @return string 
     */
    public function getTipoDocumento() {
        return $this->tipoDocumento;
    }

    /**
     * Set identificacion
     *
     * @param string $identificacion
     * @return Empleado
     */
    public function setIdentificacion($identificacion) {
        $this->identificacion = $identificacion;

        return $this;
    }

    /**
     * Get identificacion
     *
     * @return string 
     */
    public function getIdentificacion() {
        return $this->identificacion;
    }

    /**
     * Set primerNombre
     *
     * @param string $primerNombre
     * @return Empleado
     */
    public function setPrimerNombre($primerNombre) {
        $this->primerNombre = $primerNombre;

        return $this;
    }

    /**
     * Get primerNombre
     *
     * @return string 
     */
    public function getPrimerNombre() {
        return $this->primerNombre;
    }

    /**
     * Set segundoNombre
     *
     * @param string $segundoNombre
     * @return Empleado
     */
    public function setSegundoNombre($segundoNombre) {
        $this->segundoNombre = $segundoNombre;

        return $this;
    }

    /**
     * Get segundoNombre
     *
     * @return string 
     */
    public function getSegundoNombre() {
        return $this->segundoNombre;
    }

    /**
     * Set primerApellido
     *
     * @param string $primerApellido
     * @return Empleado
     */
    public function setPrimerApellido($primerApellido) {
        $this->primerApellido = $primerApellido;

        return $this;
    }

    /**
     * Get primerApellido
     *
     * @return string 
     */
    public function getPrimerApellido() {
        return $this->primerApellido;
    }

    /**
     * Set segundoApellido
     *
     * @param string $segundoApellido
     * @return Empleado
     */
    public function setSegundoApellido($segundoApellido) {
        $this->segundoApellido = $segundoApellido;

        return $this;
    }

    /**
     * Get segundoApellido
     *
     * @return string 
     */
    public function getSegundoApellido() {
        return $this->segundoApellido;
    }

    /**
     * Set correo
     *
     * @param string $correo
     * @return Empleado
     */
    public function setCorreo($correo) {
        $this->correo = $correo;

        return $this;
    }

    /**
     * Get correo
     *
     * @return string 
     */
    public function getCorreo() {
        return $this->correo;
    }

    /**
     * Set estado
     *
     * @param string $estado
     * @return Empleado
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
     * Set foto
     *
     * @param string $foto
     * @return Empleado
     */
    public function setFoto($foto) {
        $this->foto = $foto;

        return $this;
    }

    /**
     * Get foto
     *
     * @return string 
     */
    public function getFoto() {
        return $this->foto;
    }
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->datospersonales = new \Doctrine\Common\Collections\ArrayCollection();
        $this->datoscontratacion = new \Doctrine\Common\Collections\ArrayCollection();
        $this->datoslaborales = new \Doctrine\Common\Collections\ArrayCollection();
        $this->datosacademicos = new \Doctrine\Common\Collections\ArrayCollection();
        $this->datosparientes = new \Doctrine\Common\Collections\ArrayCollection();
        $this->documento = new \Doctrine\Common\Collections\ArrayCollection();
        $this->nominaTemporal = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Empleado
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
     * Add datospersonales
     *
     * @param \FactelBundle\Entity\DatosPersonales $datospersonales
     * @return Empleado
     */
    public function addDatospersonales(\FactelBundle\Entity\DatosPersonales $datospersonales) {
        $this->datospersonales[] = $datospersonales;

        return $this;
    }

    /**
     * Remove datospersonales
     *
     * @param \FactelBundle\Entity\DatosPersonales $datospersonales
     */
    public function removeDatospersonales(\FactelBundle\Entity\DatosPersonales $datospersonales) {
        $this->datospersonales->removeElement($datospersonales);
    }

    /**
     * Get datospersonales
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDatospersonales() {
        return $this->datospersonales;
    }

    /**
     * Add datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     * @return Empleado
     */
    public function addDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion) {
        $this->datoscontratacion[] = $datoscontratacion;

        return $this;
    }

    /**
     * Remove datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     */
    public function removeDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion) {
        $this->datoscontratacion->removeElement($datoscontratacion);
    }

    /**
     * Get datoscontratacion
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDatoscontratacion() {
        return $this->datoscontratacion;
    }

    /**
     * Add datoslaborales
     *
     * @param \FactelBundle\Entity\DatosLaborales $datoslaborales
     * @return Empleado
     */
    public function addDatoslaborales(\FactelBundle\Entity\DatosLaborales $datoslaborales) {
        $this->datoslaborales[] = $datoslaborales;

        return $this;
    }

    /**
     * Remove datoslaborales
     *
     * @param \FactelBundle\Entity\DatosLaborales $DatosLaborales
     */
    public function removeDatoslaborales(\FactelBundle\Entity\DatosLaborales $datoslaborales) {
        $this->datoslaborales->removeElement($datoslaborales);
    }

    /**
     * Get datoslaborales
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDatoslaborales() {
        return $this->datoslaborales;
    }

    /**
     * Add datosacademicos
     *
     * @param \FactelBundle\Entity\DatosAcademicos $datosacademicos
     * @return Empleado
     */
    public function addDatosacademicos(\FactelBundle\Entity\DatosAcademicos $datosacademicos) {
        $this->datosacademicos[] = $datosacademicos;

        return $this;
    }

    /**
     * Remove datosacademicos
     *
     * @param \FactelBundle\Entity\DatosAcademicos $datosacademicos
     */
    public function removeDatosacademicos(\FactelBundle\Entity\DatosAcademicos $datosacademicos) {
        $this->datosacademicos->removeElement($datosacademicos);
    }

    /**
     * Get datosacademicos
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDatosacademicos() {
        return $this->datosacademicos;
    }

    /**
     * Add datosparientes
     *
     * @param \FactelBundle\Entity\DatosParientes $datosparientes
     * @return Empleado
     */
    public function addDatosparientes(\FactelBundle\Entity\DatosParientes $datosparientes) {
        $this->datosparientes[] = $datosparientes;

        return $this;
    }

    /**
     * Remove datosparientes
     *
     * @param \FactelBundle\Entity\DatosParientes $datosparientes
     */
    public function removeDatosparientes(\FactelBundle\Entity\DatosParientes $datosparientes) {
        $this->datosparientes->removeElement($datosparientes);
    }

    /**
     * Get datosparientes
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getDatosparientes() {
        return $this->datosparientes;
    }

    /**
     * Add documento
     *
     * @param \FactelBundle\Entity\Documento $documento
     * @return Empleado
     */
    public function adddocumento(\FactelBundle\Entity\Documento $documento) {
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

     /**
     * Set ActivosFijos
     *
     * @param \FactelBundle\Entity\ActivosFijos 
     * @return Empleado
     */
    public function setActivosFijos(\FactelBundle\Entity\ActivosFijos $activosFijos) {
        $this->activosFijos = $activosFijos;

        return $this;
    }


    /**
     * Get ActivosFijos
     *
     * @return \FactelBundle\Entity\ActivosFijos
     */
    public function getActivosFijos() {
        return $this->activosFijos;
    }

    /**
     * Add nominaTemporal
     *
     * @param \FactelBundle\Entity\NominaTemporal $nominaTemporal
     * @return Emisor
     */
    public function addNominaTemporal(\FactelBundle\Entity\NominaTemporal $nominaTemporal) {
        $this->nominaTemporal[] = $nominaTemporal;

        return $this;
    }

    /**
     * Remove nominaTemporal
     *
     * @param \FactelBundle\Entity\NominaTemporal $nominaTemporal
     */
    public function removeNominaTemporal(\FactelBundle\Entity\NominaTemporal $nominaTemporal) {
        $this->nominaTemporal->removeElement($nominaTemporal);
    }

    /**
     * Get nominaTemporal
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getNominaTemporal() {
        return $this->nominaTemporal;
    }
    
    
}
