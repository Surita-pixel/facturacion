<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;


/**
 * Depreciacion
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\DepreciacionRepository")
 * @ORM\Table(name="depreciacion_years")
 */
class DepreciacionAnual
{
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
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="ActivosFijos", inversedBy="activos")
     * @ORM\JoinColumn(name="activos_id", referencedColumnName="id", nullable=false)
     */
    protected $activo;

     /**
     * @var integer
     *
     * @ORM\Column(name="year_resi", type="integer", length=11)
     */
    public $year_resi;

     /**
     * @var integer
     *
     * @ORM\Column(name="year_depre", type="integer", length=11)
     */
    public $year_depre;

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
     * Set activo
     *
     * @param \FactelBundle\Entity\ActivosFijos $activo
     * @return DepreciacionAnual
     */
    public function setActivosFijos(\FactelBundle\Entity\ActivosFijos $activo) {
        $this->activo = $activo;

        return $this;
    }

    /**
     * Get activo
     *
     * @return \FactelBundle\Entity\ActivosFijos 
     */
    public function getActivosFijos() {
        return $this->activo;
    }

      /**
     * Set year_resi
     *
     * @param integer $year_resi
     *
     * @return DepreciacionMeses
     */
    public function setYearResi($year_resi)
    {
        $this->year_resi = $year_resi;

        return $this;
    }

    /**
     * Get year_resi
     *
     * @return integer
     */
    public function getYearResi()
    {
        return $this->year_resi;
    }
    //////

     /**
     * Set year_depre
     *
     * @param integer $year_depre
     *
     * @return DepreciacionMeses
     */
    public function setYearDepre($year_depre)
    {
        $this->year_depre = $year_depre;

        return $this;
    }

    /**
     * Get year_depre
     *
     * @return integer
     */
    public function getsetYearDepre()
    {
        return $this->year_depre;
    }
}

