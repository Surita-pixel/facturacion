<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * JornadaLaboral
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\JornadaLaboralRepository")
 */
class JornadaLaboral {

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
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=255)
     */
    public $nombre;

    /**
     * @var \Time
     *
     * @ORM\Column(name="horarioentrada", type="time")
     */
    public $horarioentrada;

    /**
     * @var \Time
     *
     * @ORM\Column(name="horariosalida", type="datetime")
     */
    public $horariosalida;

    /**
     * @var string
     *
     * @ORM\Column(name="horastrabajadas", type="string")
     */
    public $horastrabajadas;

    /**
     * @var string
     *
     * @ORM\Column(name="diastrabajados", type="string")
     */
    public $diastrabajados;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="documentaciones")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="DatosContratacion", mappedBy="jornadalaboral")
     */
    protected $datoscontratacion;

    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set nombre
     *
     * @param string $nombre
     * @return JornadaLaboral
     */
    public function setNombre($nombre) {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get nombre
     *
     * @return string 
     */
    public function getNombre() {
        return $this->nombre;
    }
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->datoscontratacion = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return JornadaLaboral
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
     * Set horarioentrada
     *
     * @param \Time $horarioentrada
     * @return JornadaLaboral
     */
    /*public function setHorarioentrada(\Time $horarioentrada)
    {
        $this->horarioentrada = $horarioentrada;

        return $this;
    }*/
    public function setHorarioentrada(\DateTime $horarioentrada)
    {
        // Convertir el objeto DateTime a Time
        $time = new \DateTime($horarioentrada->format('H:i:s'));

        $this->horarioentrada = $time;
        return $this;
    }

    /**
     * Get horarioentrada
     *
     * @return \Time 
     */
    public function getHorarioentrada()
    {
        return $this->horarioentrada;
    }

    /**
     * Set horariosalida
     *
     * @param \Time $horariosalida
     * @return JornadaLaboral
     */
    /*public function setHorariosalida(\Time $horariosalida)
    {
        $this->horariosalida = $horariosalida;

        return $this;
    }*/
    public function setHorariosalida(\DateTime $horariosalida)
    {
        // Convertir el objeto DateTime a Time
        $time = new \DateTime($horariosalida->format('H:i:s'));

        $this->horariosalida = $time;
        return $this;
    }

    /**
     * Get horariosalida
     *
     * @return \Time 
     */
    public function getHorariosalida()
    {
        return $this->horariosalida;
    }
    
    /**
     * Set horastrabajadas
     *
     * @param string $horastrabajadas
     * @return JornadaLaboral
     */
    public function setHorastrabajadas($horastrabajadas) {
        $this->horastrabajadas = $horastrabajadas;

        return $this;
    }

    /**
     * Get horastrabajadas
     *
     * @return string 
     */
    public function getHorastrabajadas() {
        return $this->horastrabajadas;
    }

    /**
     * Set diastrabajados
     *
     * @param string $diastrabajados
     * @return JornadaLaboral
     */
    public function setDiastrabajados($diastrabajados) {
        $this->diastrabajados = $diastrabajados;

        return $this;
    }

    /**
     * Get diastrabajados
     *
     * @return string 
     */
    public function getDiastrabajados() {
        return $this->diastrabajados;
    }

    /**
     * Add datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     *
     * @return JornadaLaboral
     */
    public function addDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion)
    {
        $this->datoscontratacion[] = $datoscontratacion;

        return $this;
    }

    /**
     * Remove datoscontratacion
     *
     * @param \FactelBundle\Entity\DatosContratacion $datoscontratacion
     */
    public function removeDatoscontratacion(\FactelBundle\Entity\DatosContratacion $datoscontratacion)
    {
        $this->datoscontratacion->removeElement($datoscontratacion);
    }

    /**
     * Get datoscontratacion
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getDatoscontratacion()
    {
        return $this->datoscontratacion;
    }
}
