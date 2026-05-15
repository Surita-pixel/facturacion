<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * SueldoMSectorial
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\SueldoMSectorialRepository")
 */
class SueldoMSectorial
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
     * @ORM\Column(name="sector", type="text")
     */
    private $sector;

    /**
     * @var string
     *
     * @ORM\Column(name="subsector", type="text")
     */
    private $subsector;

    /**
     * @var integer
     *
     * @ORM\Column(name="monto", type="decimal", scale=4)
     */
    public $monto;
    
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
     * Set sector
     *
     * @param string $sector
     *
     * @return SueldoMSectorial
     */
    public function setSector($sector)
    {
        $this->sector = $sector;

        return $this;
    }

    /**
     * Get sector
     *
     * @return string
     */
    public function getSector()
    {
        return $this->sector;
    }

    /**
     * Set subsector
     *
     * @param string $subsector
     *
     * @return SueldoMSectorial
     */
    public function setSubsector($subsector)
    {
        $this->subsector = $subsector;

        return $this;
    }

    /**
     * Get subsector
     *
     * @return string
     */
    public function getSubsector()
    {
        return $this->subsector;
    }

    /**
     * Set Monto
     *
     * @param float $monto
     * @return SueldoMSectorial
     */
    public function setMonto($monto)
    {
        $this->monto = $monto;

        return $this;
    }

    /**
     * Get monto
     *
     * @return float 
     */
    public function getMonto()
    {
        return $this->monto;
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
     * @return SueldoMSectorial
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
