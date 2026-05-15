<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Region
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\RegionRepository")
 */
class Region
{
    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="text")
     */
    private $descripcion;

    /**
     * @var string
     *
     * @ORM\Column(name="codigo", type="text")
     */
    private $codigo;

    /**
     * @var string
     *
     * @ORM\Column(name="mespago_decimocuarto", type="text")
     */
    private $mespagodecimocuarto;

    /**
     * @var string
     *
     * @ORM\Column(name="mespago_decimotercer", type="text")
     */
    private $mespagodecimotercer;
    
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
     * Set descripcion
     *
     * @param string $descripcion
     *
     * @return Region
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
     * Set codigo
     *
     * @param string $codigo
     *
     * @return Region
     */
    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;

        return $this;
    }

    /**
     * Get codigo
     *
     * @return string
     */
    public function getCodigo()
    {
        return $this->codigo;
    }
 
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->emisores = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Add emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     *
     * @return Region
     */
    public function addEmisor(\FactelBundle\Entity\Emisor $emisor)
    {
        $this->emisore[] = $emisor;

        return $this;
    }

    /**
     * Remove emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     */
    public function removeEmisor(\FactelBundle\Entity\Emisor $emisor)
    {
        $this->emisor->removeElement($emisor);
    }

    /**
     * Get emisor
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getEmisor()
    {
        return $this->emisor;
    }

    /**
     * Set mespagodecimocuarto
     *
     * @param string $mespagodecimocuarto
     *
     * @return Region
     */
    public function setMespagodecimocuarto($mespagodecimocuarto)
    {
        $this->mespagodecimocuarto = $mespagodecimocuarto;

        return $this;
    }

    /**
     * Get mespagodecimocuarto
     *
     * @return string
     */
    public function getMespagodecimocuarto()
    {
        return $this->mespagodecimocuarto;
    }

    /**
     * Set mespagodecimotercer
     *
     * @param string $mespagodecimotercer
     *
     * @return Region
     */
    public function setMespagodecimotercer($mespagodecimotercer)
    {
        $this->mespagodecimotercer = $mespagodecimotercer;

        return $this;
    }

    /**
     * Get mespagodecimotercer
     *
     * @return string
     */
    public function getMespagodecimotercer()
    {
        return $this->mespagodecimotercer;
    }

       /**
     * Método __toString para representar la entidad como una cadena
     */
    public function __toString()
    {
        return $this->descripcion; // Retorna el nombre de la región
    }
    
}
