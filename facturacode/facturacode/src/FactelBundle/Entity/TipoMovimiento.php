<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="tipo_movimiento")
 */
class TipoMovimiento
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     * @ORM\Column(type="integer")
     */
    protected $id;

    /**
     * @ORM\Column(name="tipo", type="string", length=80, unique=true)
     */
    protected $tipo;

    public function getId()
    {
        return $this->id;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function __toString()
    {
        return (string) $this->tipo;
    }
}
