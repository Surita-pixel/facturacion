<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="kardex")
 * @ORM\HasLifecycleCallbacks
 */
class Kardex
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     * @ORM\Column(type="integer")
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="TipoMovimiento")
     * @ORM\JoinColumn(name="tipo_id", referencedColumnName="id", nullable=true)
     */
    protected $tipo;

    /**
     * @ORM\ManyToOne(targetEntity="Producto")
     * @ORM\JoinColumn(name="producto_id", referencedColumnName="id", nullable=true)
     */
    protected $codigoproducto;

    /**
     * @ORM\ManyToOne(targetEntity="Establecimiento")
     * @ORM\JoinColumn(name="establecimiento_id", referencedColumnName="id", nullable=true)
     */
    protected $establecimiento;

    /**
     * @ORM\ManyToOne(targetEntity="Cliente")
     * @ORM\JoinColumn(name="cliente_id", referencedColumnName="id", nullable=true)
     */
    protected $cliente;

    /**
     * @ORM\ManyToOne(targetEntity="Proveedores")
     * @ORM\JoinColumn(name="proveedores_id", referencedColumnName="id", nullable=true)
     */
    protected $proveedores;

    /**
     * @ORM\Column(name="num", type="string", length=60, nullable=true)
     */
    protected $num;

    /**
     * @ORM\Column(name="observacion", type="string", length=500, nullable=true)
     */
    protected $observacion;

    /**
     * @ORM\Column(name="cantidad", type="decimal", precision=12, scale=2, nullable=true)
     */
    protected $cantidad = 0;

    /**
     * @ORM\Column(name="costo", type="decimal", precision=12, scale=4, nullable=true)
     */
    protected $costo = 0;

    /**
     * @ORM\Column(name="costop", type="decimal", precision=12, scale=4, nullable=true)
     */
    protected $costop = 0;

    /**
     * @ORM\Column(name="precioventa", type="decimal", precision=12, scale=4, nullable=true)
     */
    protected $precioventa = 0;

    /**
     * @ORM\Column(name="valortotal", type="decimal", precision=12, scale=2, nullable=true)
     */
    protected $valortotal = 0;

    /**
     * @ORM\Column(name="stockActual", type="integer", nullable=true)
     */
    protected $stockActual = 0;

    /**
     * @ORM\Column(name="fechaEmision", type="date", nullable=true)
     */
    protected $fechaEmision;

    /**
     * Coincide con columna física `created_at` (tabla creada manualmente en MySQL).
     *
     * @ORM\Column(name="created_at", type="datetime", nullable=true)
     */
    protected $createdAt;

    /**
     * @ORM\Column(name="updated_at", type="datetime", nullable=true)
     */
    protected $updatedAt;

    /**
     * @ORM\PrePersist
     */
    public function timestampOnCreate()
    {
        $now = new \DateTime();
        if ($this->createdAt === null) {
            $this->createdAt = $now;
        }
        $this->updatedAt = $now;
    }

    /**
     * @ORM\PreUpdate
     */
    public function timestampOnUpdate()
    {
        $this->updatedAt = new \DateTime();
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    public function setTipo($tipo) { $this->tipo = $tipo; return $this; }
    public function setCodigoproducto($codigoproducto) { $this->codigoproducto = $codigoproducto; return $this; }
    public function setEstablecimiento($establecimiento) { $this->establecimiento = $establecimiento; return $this; }
    public function setCliente($cliente) { $this->cliente = $cliente; return $this; }
    public function setProveedores($proveedores) { $this->proveedores = $proveedores; return $this; }
    public function setNum($num) { $this->num = $num; return $this; }
    public function setObservacion($observacion) { $this->observacion = $observacion; return $this; }
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; return $this; }
    public function setCosto($costo) { $this->costo = $costo; return $this; }
    public function setCostop($costop) { $this->costop = $costop; return $this; }
    public function setPrecioventa($precioventa) { $this->precioventa = $precioventa; return $this; }
    public function setValortotal($valortotal) { $this->valortotal = $valortotal; return $this; }
    public function setStockActual($stockActual) { $this->stockActual = $stockActual; return $this; }
    public function setFechaEmision($fechaEmision) { $this->fechaEmision = $fechaEmision; return $this; }
}
