<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * ActivosFijos
 *
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\ActivosFijosRepository")
 * @ORM\Table(name="activos_fijos")
 */
class ActivosFijos
{
    /**
     * @var integer
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="SubcategoriaAF", inversedBy="subcategoria_act")
     * @ORM\JoinColumn(name="subcategoria_id", referencedColumnName="id", nullable=false)
     */
    protected $subcategoria_act;

     /**
     * @ORM\ManyToOne(targetEntity="UbicacionOrganica", inversedBy="ubicacion")
     * @ORM\JoinColumn(name="ubicacion_organica_id", referencedColumnName="id", nullable=true)
     */
    protected $ubicacion;

    /**
     * @ORM\ManyToOne(targetEntity="Proveedores", inversedBy="proveedores")
     * @ORM\JoinColumn(name="proveedores_id", referencedColumnName="id", nullable=false)
     */
    protected $proveedores;

     /**
     * @ORM\ManyToOne(targetEntity="Empleado", inversedBy="empleado")
     * @ORM\JoinColumn(name="empleado_id", referencedColumnName="id", nullable=false)
     */
    protected $empleado;


    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\Vehiculo", mappedBy="activosFijos", cascade={"persist"})
     */
    private $vehiculo;

    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\MaquinariaInstalacion", mappedBy="activosFijos", cascade={"persist"})
     */
    private $maquinariaInstalacion;

    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\MueblesEnseres", mappedBy="activosFijos", cascade={"persist"})
     */
    private $mueblesEnsere;

    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\EquiposComputacion", mappedBy="activosFijos", cascade={"persist"})
     */
    private $equiposComputacion;

    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\Edificio", mappedBy="activosFijos", cascade={"persist"})
     */
    private $edificio;

    /**
     * @ORM\OneToOne(targetEntity="FactelBundle\Entity\DepreciacionMeses", mappedBy="activos", cascade={"persist"})
     */
    private $depreciacionmeses;


    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=250, nullable=TRUE)
     */
    protected $nombre;

    /**
     * @var string
     *
     * @ORM\Column(name="codigo_activo", type="string", length=250, nullable=TRUE)
     */
    public $codigo_activo;

    /**
     * @var string
     *
     * @ORM\Column(name="costo_activo", type="string")
     */
    public $costo_activo;

    /**
     * @var string
     *
     * @ORM\Column(name="vida_util", type="string")
     */
    public $vida_util;

    /**
     * @var string
     *
     * @ORM\Column(name="valor_residual    ", type="string")
     */
    public $valor_residual;

    /**
     * @var string
     *
     * @ORM\Column(name="estado", type="string")
     */
    public $estado;

    /**
     * @var string
     *
     * @ORM\Column(name="motivo_baja", type="string")
     */
    public $motivo_baja;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string")
     */
    protected $descripcion;

    /**
     * @var string
     *
     * @ORM\Column(name="color", type="string")
     */
    public $color;

    /**
     * @var string
     *
     * @ORM\Column(name="tipo_documento", type="string")
     */
    public $tipo_documento;
    /**
     * @var \DateTime
     *  @ORM\Column(name="fecha_baja", type="string", length=250, nullable=TRUE)
     */
    public $fecha_baja;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="emisores")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisores;

    /**
     * @var \DateTime
     *  @ORM\Column(name="fecha_adquisicion", type="string", length=250, nullable=TRUE)
     */
    public $fecha_adquisicion;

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
     * Set nombre
     *
     * @param string $nombre
     *
     * @return ActivosFijos
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string
     */
    public function getNombre()
    {
        return $this->nombre;
    }

     /**
     * Set codigo_activo
     *
     * @param string $codigo_activo
     *
     * @return ActivosFijos
     */
    public function setCodigoActivo($codigo_activo)
    {
        $this->codigo_activo = $codigo_activo;

        return $this;
    }

    /**
     * Get codigo_activo
     *
     * @return string
     */
    public function getCodigoActivo()
    {
        return $this->codigo_activo;
    }

    /**
     * Set fecha_baja
     *
     * @param \DateTime $fecha_baja
     *
     * @return ActivosFijos
     */
    public function setFechaBaja($fecha_baja)
    {
        $this->fecha_baja = $fecha_baja;

        return $this;
    }

    /**
     * Get fecha_baja
     *
     * @return \DateTime
     */
    public function getFechaBaja()
    {
        return $this->fecha_baja;
    }

    /**
     * Set fecha_adquisicion
     *
     * @param \DateTime $fecha_adquisicion
     *
     * @return ActivosFijos
     */
    public function setFecha_Adquisicion($fecha_adquisicion)
    {
        $this->fecha_adquisicion = $fecha_adquisicion;

        return $this;
    }

    /**
     * Get fecha_adquisicion
     *
     * @return \DateTime
     */
    public function getFecha_Adquisicion()
    {
        return $this->fecha_adquisicion;
    }

    /**
     * Set valor
     *
     * @param string $valor
     *
     * @return ActivosFijos
     */
    public function setValor($valor)
    {
        $this->valor = $valor;

        return $this;
    }

    /**
     * Set emisores
     *
     * @param \FactelBundle\Entity\Emisor $emisores
     * @return Producto
     */
    public function setEmisor(\FactelBundle\Entity\Emisor $emisores)
    {
        $this->emisores = $emisores;

        return $this;
    }

    /**
     * Get emisores
     *
     * @return \FactelBundle\Entity\Emisor
     */
    public function getEmisor()
    {
        return $this->emisores;
    }

    /**
     * Set costo_activo
     *
     * @param string $costo_activo
     *
     * @return ActivosFijos
     */
    public function setCostoActivo($costo_activo)
    {
        $this->costo_activo = $costo_activo;

        return $this;
    }

    /**
     * Get costo_activo
     *
     * @return string
     */
    public function getCostoActivo()
    {
        return $this->costo_activo;
    }

    /**
     * Set vida_util
     *
     * @param string $vida_util
     *
     * @return ActivosFijos
     */
    public function setVidaUtil($vida_util)
    {
        $this->vida_util = $vida_util;

        return $this;
    }

    /**
     * Get vida_util
     *
     * @return string
     */
    public function getVidaUtil()
    {
        return $this->vida_util;
    }

    /**
     * Set depreciacion
     *
     * @param string $depreciacion
     *
     * @return ActivosFijos
     */
    public function setDepreacion($depreciacion)
    {
        $this->depreciacion = $depreciacion;

        return $this;
    }

    /**
     * Get depreciacion
     *
     * @return string
     */
    public function getDepreacion()
    {
        return $this->depreciacion;
    }

    /**
     * Set valor_residual
     *
     * @param string $valor_residual
     *
     * @return ActivosFijos
     */
    public function setValorResidual($valor_residual)
    {
        $this->valor_residual = $valor_residual;

        return $this;
    }

    /**
     * Get valor_residual
     *
     * @return string
     */
    public function getValorResidual()
    {
        return $this->valor_residual;
    }

    /**
     * Set estado
     *
     * @param string $estado
     *
     * @return ActivosFijos
     */
    public function setEstado($estado)
    {
        $this->estado = $estado;

        return $this;
    }

    /**
     * Get estado
     *
     * @return string
     */
    public function getEstado()
    {
        return $this->estado;
    }

    /**
     * Set motivo_baja
     *
     * @param string $motivo_baja
     *
     * @return ActivosFijos
     */
    public function setMotivoBaja($motivo_baja)
    {
        $this->motivo_baja = $motivo_baja;

        return $this;
    }

    /**
     * Get motivo_baja
     *
     * @return string
     */
    public function getMotivoBaja()
    {
        return $this->motivo_baja;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return ActivosFijos
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set color
     *
     * @param string $color
     *
     * @return ActivosFijos
     */
    public function setColor($color)
    {
        $this->color = $color;

        return $this;
    }

    /**
     * Get color
     *
     * @return string
     */
    public function getColor()
    {
        return $this->color;
    }

    /**
     * Set tipo_documento
     *
     * @param string $tipo_documento
     *
     * @return ActivosFijos
     */
    public function setTipoDocumento($tipo_documento)
    {
        $this->tipo_documento = $tipo_documento;

        return $this;
    }

    /**
     * Get tipo_documento
     *
     * @return string
     */
    public function getTipoDocumento()
    {
        return $this->tipo_documento;
    }

    /**
     * Set vehiculo
     *
     * @param \FactelBundle\Entity\Vehiculo $vehiculo
     * @return ActivosFijos
     */
    public function setVehiculo(\FactelBundle\Entity\Vehiculo $vehiculo)
    {
        $this->vehiculo = $vehiculo;

        return $this;
    }

    /**
     * Get vehiculo
     *
     * @return \FactelBundle\Entity\Vehiculo
     */
    public function getVehiculo()
    {
        return $this->vehiculo;
    }

    /**
     * Set maquinariaInstalacion
     *
     * @param \FactelBundle\Entity\MaquinariaInstalacion $maquinariaInstalacion
     * @return ActivosFijos
     */
    public function setMaquinariaInstalacion(\FactelBundle\Entity\MaquinariaInstalacion $maquinariaInstalacion)
    {
        $this->maquinariaInstalacion = $maquinariaInstalacion;

        return $this;
    }

    /**
     * Get maquinariaInstalacion
     *
     * @return \FactelBundle\Entity\MaquinariaInstalacion
     */
    public function getMaquinariaInstalacion()
    {
        return $this->maquinariaInstalacion;
    }

    /**
     * Set mueblesEnsere
     *
     * @param \FactelBundle\Entity\MueblesEnseres $mueblesEnsere
     * @return ActivosFijos
     */
    public function setMueblesEnseres(\FactelBundle\Entity\MueblesEnseres $mueblesEnsere)
    {
        $this->mueblesEnsere = $mueblesEnsere;

        return $this;
    }

    /**
     * Get mueblesEnsere
     *
     * @return \FactelBundle\Entity\MueblesEnseres
     */
    public function getMueblesEnseres()
    {
        return $this->mueblesEnsere;
    }

    /**
     * Set equiposComputacion
     *
     * @param \FactelBundle\Entity\EquiposComputacion $equiposComputacion
     * @return ActivosFijos
     */
    public function setEquiposComputacion(\FactelBundle\Entity\EquiposComputacion $equiposComputacion)
    {
        $this->equiposComputacion = $equiposComputacion;

        return $this;
    }

    /**
     * Get equiposComputacion
     *
     * @return \FactelBundle\Entity\EquiposComputacion
     */
    public function getEquiposComputacion()
    {
        return $this->equiposComputacion;
    }

    /**
     * Set edificio
     *
     * @param \FactelBundle\Entity\Edificio $edificio
     * @return ActivosFijos
     */
    public function setEdificio(\FactelBundle\Entity\Edificio $edificio)
    {
        $this->edificio = $edificio;

        return $this;
    }

    /**
     * Get edificio
     *
     * @return \FactelBundle\Entity\Edificio
     */
    public function getEdificio()
    {
        return $this->edificio;
    }

    /**
     * Set depreciacionmeses
     *
     * @param \FactelBundle\Entity\DepreciacionMeses $depreciacionmeses
     * @return ActivosFijos
     */
    public function setDepreciacionMeses(\FactelBundle\Entity\DepreciacionMeses $depreciacionmeses)
    {
        $this->depreciacionmeses = $depreciacionmeses;

        return $this;
    }

    /**
     * Get depreciacionmeses
     *
     * @return \FactelBundle\Entity\DepreciacionMeses
     */
    public function getDepreciacionMeses()
    {
        return $this->depreciacionmeses;
    }

    /**
     * Get subcategoria_act
     *
     * @return \FactelBundle\Entity\SubcategoriaA
     */
    public function getSubcategoriaAct()
    {
        return $this->subcategoria_act;
    }

    /**
     * Set subcategoria_act
     *
     * @param \FactelBundle\Entity\SubcategoriaAF $subcategoria_act
     * @return ActivosFijos
     */
    public function setSubcategoriaAct(\FactelBundle\Entity\SubcategoriaAF $subcategoria_act)
    {
        $this->subcategoria_act = $subcategoria_act;
        return $this;
    }

    /**
     * Set proveedoresId
     *
     * @param \FactelBundle\Entity\Proveedores $proveedores
     * @return ActivosFijos
     */
    public function setProveedoresId(\FactelBundle\Entity\Proveedores $proveedores)
    {
        $this->proveedores = $proveedores;
        return $this;
    }

    /**
     * Get proveedores
     *
     * @return \FactelBundle\Entity\Proveedores
     */
    public function getProveedoresId()
    {
        return $this->proveedores;
    }

    /**
     * Set empleado
     *
     * @param \FactelBundle\Entity\Empleado $empleado
     * @return ActivosFijos
     */
    public function setEmpleado(\FactelBundle\Entity\Empleado $empleado)
    {
        $this->empleado = $empleado;
        return $this;
    }

    /**
     * Get Empleado
     *
     * @return \FactelBundle\Entity\Empleado
     */
    public function getEmpleado()
    {
        return $this->empleado;
    }

     /**
     * Set ubicacionId
     *
     * @param \FactelBundle\Entity\UbicacionOrganica $ubicacion
     * @return ActivosFijos
     */
    public function setUbicacionId(\FactelBundle\Entity\UbicacionOrganica $ubicacion)
    {
        $this->ubicacion = $ubicacion;
        return $this;
    }

    /**
     * Get ubicacionId
     *
     * @return \FactelBundle\Entity\UbicacionOrganica
     */
    public function getUbicacionId()
    {
        return $this->ubicacion;
    }
}
