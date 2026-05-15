<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;


/**
 * DepreciacionMeses
 * @ORM\Entity
 * @ORM\Table(name="depreciacion_meses")
 */
class DepreciacionMeses
{
    use ORMBehaviors\Timestampable\Timestampable,
        ORMBehaviors\Blameable\Blameable
    ;

    /**
     * @var integer
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @ORM\ManyToOne(targetEntity="ActivosFijos", inversedBy="activos")
     * @ORM\JoinColumn(name="activos_id", referencedColumnName="id", nullable=false)
     */
    protected $activos;

 
     /**
     * @var integer
     *
     * @ORM\Column(name="ene_resi", type="integer")
     */
    public $eneresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="ene_depre", type="integer")
     */
    public $enedepre;

    
     /**
     * @var integer
     *
     * @ORM\Column(name="acum_ene", type="integer")
     */
    public $acumene;
///////////////////////


     /**
     * @var integer
     *
     * @ORM\Column(name="feb_resi", type="integer")
     */
    public $febresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="feb_depre", type="integer")
     */
    public $febdepre;

     
     /**
     * @var integer
     *
     * @ORM\Column(name="acum_feb", type="integer")
     */
    public $acumfeb;

//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="mar_resi", type="integer")
     */
    public $maresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="mar_depre", type="integer")
     */
    public $mardepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_mar", type="integer")
     */
    public $acummar;


//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="abr_resi", type="integer")
     */
    public $abresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="abr_depre", type="integer")
     */
    public $abrdepre;

    /**
     * @var integer
     *
     * @ORM\Column(name="acum_abr", type="integer")
     */
    public $acumabr;

//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="mayo_resi", type="integer")
     */
    public $mayoresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="mayo_depre", type="integer")
     */
    public $mayodepre;

    /**
     * @var integer
     *
     * @ORM\Column(name="acum_may", type="integer")
     */
    public $acummay;


/////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="jun_resi", type="integer")
     */
    public $junresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="jun_depre", type="integer")
     */
    public $jundepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_jun", type="integer")
     */
    public $acumjun;


//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="jul_resi", type="integer")
     */
    public $julresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="jul_depre", type="integer")
     */
    public $juldepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_jul", type="integer")
     */
    public $acumjul;

//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="agos_resi", type="integer")
     */
    public $agosresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="agos_depre", type="integer")
     */
    public $agosdepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_agos", type="integer")
     */
    public $acumagos;


/////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="sep_resi", type="integer")
     */
    public $sepresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="sep_depre", type="integer")
     */
    public $sepdepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_sep", type="integer")
     */
    public $acumsep;

////////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="oct_resi", type="integer")
     */
    public $octresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="oct_depre", type="integer")
     */
    public $octdepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_oct", type="integer")
     */
    public $acumoct;

//////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="nov_resi", type="integer")
     */
    public $novresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="nov_depre", type="integer")
     */
    public $novdepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_nov", type="integer")
     */
    public $acumnov;

////////////////////

     /**
     * @var integer
     *
     * @ORM\Column(name="dic_resi", type="integer")
     */
    public $dicresi;

     /**
     * @var integer
     *
     * @ORM\Column(name="dic_depre", type="integer")
     */
    public $dicdepre;

     /**
     * @var integer
     *
     * @ORM\Column(name="acum_dic", type="integer")
     */
    public $acumdic;

    /**
     * @var integer
     *
     * @ORM\Column(name="periodo", type="integer")
     */
    public $periodo;

    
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
     * Set activos
     *
     * @param \FactelBundle\Entity\ActivosFijos 
     * @return DepreciacionMeses
     */
    public function setActivosFijos(\FactelBundle\Entity\ActivosFijos $activos) {
        $this->activos = $activos;
        return $this;
    }

    /**
     * Get activos
     *
     * @return \FactelBundle\Entity\ActivosFijos 
     */
    public function getActivosFijos() {
        return $this->activos;
    }


     /**
     * Set eneresi
     *
     * @param integer $eneresi
     *
     * @return DepreciacionMeses
     */
    public function setEneresi($eneresi)
    {
        $this->eneresi = $eneresi;

        return $this;
    }

    /**
     * Get eneresi
     *
     * @return integer
     */
    public function getEneresi()
    {
        return $this->eneresi;
    }

     /**
     * Set acumene
     *
     * @param integer $acumene
     *
     * @return DepreciacionMeses
     */
    public function setAcumEne($acumene)
    {
        $this->acumene = $acumene;

        return $this;
    }

    /**
     * Get acumene
     *
     * @return integer
     */
    public function getAcumEne()
    {
        return $this->acumene;
    }
///////////

/**
     * Set enedepre
     *
     * @param integer $enedepre
     *
     * @return DepreciacionMeses
     */
    public function setEnedepre($enedepre)
    {
        $this->enedepre = $enedepre;

        return $this;
    }

    /**
     * Get enedepre
     *
     * @return integer
     */
    public function getEnedepre()
    {
        return $this->enedepre;
    }


///////////////

/**
     * Set febresi
     *
     * @param integer $febresi
     *
     * @return DepreciacionMeses
     */
    public function setFebresi($febresi)
    {
        $this->febresi = $febresi;

        return $this;
    }

    /**
     * Get febresi
     *
     * @return integer
     */
    public function getFebresi()
    {
        return $this->febresi;
    }

/////////////


/**
     * Set febdepre
     *
     * @param integer $febdepre
     *
     * @return DepreciacionMeses
     */
    public function setFebdepre($febdepre)
    {
        $this->febdepre = $febdepre;

        return $this;
    }

    /**
     * Get febdepre
     *
     * @return integer
     */
    public function getFebdepre()
    {
        return $this->febdepre;
    }

     /**
     * Set acumfeb
     *
     * @param integer $acumfeb
     *
     * @return DepreciacionMeses
     */
    public function setAcumFeb($acumfeb)
    {
        $this->acumfeb = $acumfeb;

        return $this;
    }

    /**
     * Get acumfeb
     *
     * @return integer
     */
    public function getAcumFeb()
    {
        return $this->acumfeb;
    }
/////////////////

/**
     * Set maresi
     *
     * @param integer $maresi
     *
     * @return DepreciacionMeses
     */
    public function setMaresi($maresi)
    {
        $this->maresi = $maresi;

        return $this;
    }

    /**
     * Get maresi
     *
     * @return integer
     */
    public function getMaresi()
    {
        return $this->maresi;
    }

///////////

/**
     * Set mardepre
     *
     * @param integer $mardepre
     *
     * @return DepreciacionMeses
     */
    public function setMardepre($mardepre)
    {
        $this->mardepre = $mardepre;

        return $this;
    }

    /**
     * Get mardepre
     *
     * @return integer
     */
    public function getMardepre()
    {
        return $this->mardepre;
    }


     /**
     * Set acummar
     *
     * @param integer $acummar
     *
     * @return DepreciacionMeses
     */
    public function setAcumMar($acummar)
    {
        $this->acummar = $acummar;

        return $this;
    }

    /**
     * Get acummar
     *
     * @return integer
     */
    public function getAcumMar()
    {
        return $this->acummar;
    }
///////////

/**
     * Set abresi
     *
     * @param integer $abresi
     *
     * @return DepreciacionMeses
     */
    public function setAbresi($abresi)
    {
        $this->abresi = $abresi;

        return $this;
    }

    /**
     * Get abresi
     *
     * @return integer
     */
    public function getAbresi()
    {
        return $this->abresi;
    }

///////////////
    /**
     * Set abrdepre
     *
     * @param integer $abrdepre
     *
     * @return DepreciacionMeses
     */
    public function setAbrdepre($abrdepre)
    {
        $this->abrdepre= $abrdepre;

        return $this;
    }

    /**
     * Get abrdepre
     *
     * @return integer
     */
    public function getAbrdepre()
    {
        return $this->abrdepre;
    }

     /**
     * Set acumabr
     *
     * @param integer $acumabr
     *
     * @return DepreciacionMeses
     */
    public function setAcumAbr($acumabr)
    {
        $this->acumabr = $acumabr;

        return $this;
    }

    /**
     * Get acumabr
     *
     * @return integer
     */
    public function getAcumAbr()
    {
        return $this->acumabr;
    }
/////////////////

/**
     * Set mayoresi
     *
     * @param integer $mayoresi
     *
     * @return DepreciacionMeses
     */
    public function setMayoresi($mayoresi)
    {
        $this->mayoresi = $mayoresi;

        return $this;
    }

    /**
     * Get mayoresi
     *
     * @return integer
     */
    public function getMayoresi()
    {
        return $this->mayoresi;
    }

///////////////
/**
     * Set mayodepre
     *
     * @param integer $mayodepre
     *
     * @return DepreciacionMeses
     */
    public function setMayodepre($mayodepre)
    {
        $this->mayodepre = $mayodepre;

        return $this;
    }

    /**
     * Get mayodepre
     *
     * @return integer
     */
    public function getMayodepre()
    {
        return $this->mayodepre;
    }

     /**
     * Set acummay
     *
     * @param integer $acummay
     *
     * @return DepreciacionMeses
     */
    public function setAcumMay($acummay)
    {
        $this->acummay = $acummay;

        return $this;
    }

    /**
     * Get acummay
     *
     * @return integer
     */
    public function getAcumMay()
    {
        return $this->acummay;
    }

//////////////

/**
     * Set junresi
     *
     * @param integer $junresi
     *
     * @return DepreciacionMeses
     */
    public function setJunresi($junresi)
    {
        $this->junresi = $junresi;

        return $this;
    }

    /**
     * Get junresi
     *
     * @return integer
     */
    public function getJunresi()
    {
        return $this->junresi;
    }

//////////////////

/**
     * Set jundepre
     *
     * @param integer $jundepre
     *
     * @return DepreciacionMeses
     */
    public function setJundepre($jundepre)
    {
        $this->jundepre = $jundepre;

        return $this;
    }

    /**
     * Get jundepre
     *
     * @return integer
     */
    public function getJundepre()
    {
        return $this->jundepre;
    }

     /**
     * Set acumjun
     *
     * @param integer $acumjun
     *
     * @return DepreciacionMeses
     */
    public function setAcumJun($acumjun)
    {
        $this->acumjun = $acumjun;

        return $this;
    }

    /**
     * Get acumjun
     *
     * @return integer
     */
    public function getAcumJun()
    {
        return $this->acumjun;
    }

///////////////////

/**
     * Set julresi
     *
     * @param integer $julresi
     *
     * @return DepreciacionMeses
     */
    public function setJulresi($julresi)
    {
        $this->julresi = $julresi;

        return $this;
    }

    /**
     * Get julresi
     *
     * @return integer
     */
    public function getJulresi()
    {
        return $this->julresi;
    }

////////////////////
/**
     * Set juldepre
     *
     * @param integer $juldepre
     *
     * @return DepreciacionMeses
     */
    public function setJuldepre($juldepre)
    {
        $this->juldepre = $juldepre;

        return $this;
    }

    /**
     * Get juldepre
     *
     * @return integer
     */
    public function getJuldepre()
    {
        return $this->juldepre;
    }

     /**
     * Set acumjul
     *
     * @param integer $acumjul
     *
     * @return DepreciacionMeses
     */
    public function setAcumJul($acumjul)
    {
        $this->acumjul = $acumjul;

        return $this;
    }

    /**
     * Get acumjul
     *
     * @return integer
     */
    public function getAcumJul()
    {
        return $this->acumjul;
    }

///////////////////////
/**
     * Set agosresi
     *
     * @param integer $agosresi
     *
     * @return DepreciacionMeses
     */
    public function setAgosresi($agosresi)
    {
        $this->agosresi = $agosresi;

        return $this;
    }

    /**
     * Get agosresi
     *
     * @return integer
     */
    public function getAgosresi()
    {
        return $this->agosresi;
    }

    

    ///////////////////////
/**
     * Set agosdepre
     *
     * @param integer $agosdepre
     *
     * @return DepreciacionMeses
     */
    public function setAgosdepre($agosdepre)
    {
        $this->agosdepre = $agosdepre;

        return $this;
    }

    /**
     * Get agosdepre
     *
     * @return integer
     */
    public function getAgosdepre()
    {
        return $this->agosdepre;
    }

     /**
     * Set acumagos
     *
     * @param integer $acumagos
     *
     * @return DepreciacionMeses
     */
    public function setAcumAgos($acumagos)
    {
        $this->acumagos = $acumagos;

        return $this;
    }

    /**
     * Get acumagos
     *
     * @return integer
     */
    public function getAcumAgos()
    {
        return $this->acumagos;
    }

    ///////////////////////
/**
     * Set sepresi
     *
     * @param integer $sepresi
     *
     * @return DepreciacionMeses
     */
    public function setSepresi($sepresi)
    {
        $this->sepresi= $sepresi;

        return $this;
    }

    /**
     * Get sepresi
     *
     * @return integer
     */
    public function getSepresi()
    {
        return $this->sepresi;
    }


    ///////////////////////
/**
     * Set sepdepre
     *
     * @param integer $sepdepre
     *
     * @return DepreciacionMeses
     */
    public function setSepdepre($sepdepre)
    {
        $this->sepdepre= $sepdepre;

        return $this;
    }

    /**
     * Get sepdepre
     *
     * @return integer
     */
    public function getSepdepre()
    {
        return $this->sepdepre;
    }

     /**
     * Set acumsep
     *
     * @param integer $acumsep
     *
     * @return DepreciacionMeses
     */
    public function setAcumSep($acumsep)
    {
        $this->acumsep = $acumsep;

        return $this;
    }

    /**
     * Get acumsep
     *
     * @return integer
     */
    public function getAcumSep()
    {
        return $this->acumsep;
    }

    
    ///////////////////////
/**
     * Set octresi
     *
     * @param integer $octresi
     *
     * @return DepreciacionMeses
     */
    public function setOctresi($octresi)
    {
        $this->octresi= $octresi;

        return $this;
    }

    /**
     * Get octresi
     *
     * @return integer
     */
    public function getOctresi()
    {
        return $this->octresi;
    }


      ///////////////////////
/**
     * Set octdepre
     *
     * @param integer $octdepre
     *
     * @return DepreciacionMeses
     */
    public function setOctdepre($octdepre)
    {
        $this->octdepre= $octdepre;

        return $this;
    }

    /**
     * Get octdepre
     *
     * @return integer
     */
    public function getOctdepre()
    {
        return $this->octresi;
    }

     /**
     * Set acumoct
     *
     * @param integer $acumoct
     *
     * @return DepreciacionMeses
     */
    public function setAcumOct($acumoct)
    {
        $this->acumoct = $acumoct;

        return $this;
    }

    /**
     * Get acumoct
     *
     * @return integer
     */
    public function getAcumOct()
    {
        return $this->acumoct;
    }

      ///////////////////////
/**
     * Set novresi
     *
     * @param integer $novresi
     *
     * @return DepreciacionMeses
     */
    public function setNovresi($novresi)
    {
        $this->novresi= $novresi;

        return $this;
    }

    /**
     * Get novresi
     *
     * @return integer
     */
    public function getNovresi()
    {
        return $this->novresi;
    }


    ///////////////////////
/**
     * Set novdepre
     *
     * @param integer $novdepre
     *
     * @return DepreciacionMeses
     */
    public function setNovdepre($novdepre)
    {
        $this->novdepre= $novdepre;

        return $this;
    }

    /**
     * Get novdepre
     *
     * @return integer
     */
    public function getNovdepre()
    {
        return $this->novdepre;
    }

     /**
     * Set acumnov
     *
     * @param integer $acumnov
     *
     * @return DepreciacionMeses
     */
    public function setAcumNov($acumnov)
    {
        $this->acumnov = $acumnov;

        return $this;
    }

    /**
     * Get acumnov
     *
     * @return integer
     */
    public function getAcumNov()
    {
        return $this->acumnov;
    }

    ///////////////////////
/**
     * Set dicresi
     *
     * @param integer $dicresi
     *
     * @return DepreciacionMeses
     */
    public function setDicresi($dicresi)
    {
        $this->dicresi= $dicresi;

        return $this;
    }

    /**
     * Get dicresi
     *
     * @return integer
     */
    public function getDicresi()
    {
        return $this->dicresi;
    }

     ///////////////////////
/**
     * Set dicdepre
     *
     * @param integer $dicdepre
     *
     * @return DepreciacionMeses
     */
    public function setDicdepre($dicdepre)
    {
        $this->dicdepre= $dicdepre;

        return $this;
    }

    /**
     * Get dicdepre
     *
     * @return integer
     */
    public function getDicdepre()
    {
        return $this->dicdepre;
    }

     /**
     * Set acumdic
     *
     * @param integer $acumdic
     *
     * @return DepreciacionMeses
     */
    public function setAcumDic($acumdic)
    {
        $this->acumdic = $acumdic;

        return $this;
    }

    /**
     * Get acumdic
     *
     * @return integer
     */
    public function getAcumDic()
    {
        return $this->acumdic;
    }

        ///////////////////////
/**
     * Set periodo
     *
     * @param integer $periodo
     *
     * @return DepreciacionMeses
     */
    public function setPeriodo($periodo)
    {
        $this->periodo= $periodo;

        return $this;
    }

    /**
     * Get periodo
     *
     * @return integer
     */
    public function getPeriodo()
    {
        return $this->periodo;
    }
}

