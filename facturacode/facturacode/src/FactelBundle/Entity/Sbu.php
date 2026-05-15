<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Sbu
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\SbuRepository")
 */
class Sbu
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
     * @var integer
     *
     * @ORM\Column(name="valor", type="decimal", scale=4)
     */
    public $valor;
    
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
     * Set valor
     *
     * @param float $valor
     * @return Sbu
     */
    public function setValor($valor)
    {
        $this->valor = $valor;

        return $this;
    }

    /**
     * Get valor
     *
     * @return float 
     */
    public function getValor()
    {
        return $this->valor;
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
     * @return Sbu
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
}
