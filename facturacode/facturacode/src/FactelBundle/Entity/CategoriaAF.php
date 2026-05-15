<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CategoriaAF
 * 
 * @ORM\Table(name="categoria_act")
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\CategoriaAFRepository")
 */
class CategoriaAF{

    /**
     * @var integer
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="catalogos")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @var string
     * 
     *  @ORM\Column(name="nombre", type="string", length=250, nullable=TRUE)
     */
    public $nombre;

    /**
     * @var string
     * 
     *  @ORM\Column(name="meses", type="string", length=10, nullable=TRUE)
     */
    public $meses;

    /**
     * @var string
     * 
     *  @ORM\Column(name="year", type="string", length=10, nullable=TRUE)
     */
    public $year;

    /**
     * @var string
     * 
     * @ORM\Column(name="detalles", type="text")
     */
    protected $detalles;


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
     * @return CategoriaAF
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
     * Set year
     *
     * @param string $year
     *
     * @return CategoriaAF
     */
    public function setYear($year)
    {
        $this->year = $year;

        return $this;
    }

    /**
     * Get year
     *
     * @return string
     */
    public function getYear()
    {
        return $this->year;
    }
    /**
     * Set meses
     *
     * @param string $meses
     *
     * @return CategoriaAF
     */
    public function setMeses($meses)
    {
        $this->meses = $meses;

        return $this;
    }

    /**
     * Get meses
     *
     * @return string
     */
    public function getMeses()
    {
        return $this->meses;
    }

    /**
     * Set detalles
     *
     * @param string $detalles
     *
     * @return CategoriaAF
     */
    public function setDetalles($detalles)
    {
        $this->detalles = $detalles;

        return $this;
    }

    /**
     * Get detalles
     *
     * @return string
     */
    public function getDetalles()
    {
        return $this->detalles;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Producto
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
}

