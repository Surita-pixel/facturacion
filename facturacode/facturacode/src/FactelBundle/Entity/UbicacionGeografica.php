<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;
 /**
 * UbicacionGeografica
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\UbicacionGeograficaRepository")
 */
class UbicacionGeografica {

    use ORMBehaviors\Timestampable\Timestampable,
        ORMBehaviors\Blameable\Blameable;


    /**
     * @var integer
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(name="codigo", type="string", length=200, nullable=true)
     */
    protected $codigo;


    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string", length=200, nullable=true)
     */
    protected $nombre;


    /**
     * @var string
     *
     * @ORM\Column(name="nivel", type="integer",nullable=true)
     */
    protected $nivel;

    /**
     * @var integer
     *
     * @ORM\Column(name="codigo_reporte", type="integer")
     */
    protected $codigo_reporte;



    /**
     * Set codigo
     *
     * @param string $codigo
     *
     * @return Proforma
     */
    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;

        return $this;
    }

    /**
     * Set codigo
     *
     * @param string $nombre
     *
     * @return Proforma
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }


    /**
     * Set codigo
     *
     * @param int $nivel
     *
     * @return Proforma
     */
    public function setNivel($nivel)
    {
        $this->nivel = $nivel;

        return $this;
    }

    /**
     * Set codigo_reporte
     *
     * @param string $codigo_reporte
     *
     * @return Proforma
     */
    public function setCodigoReporte($codigo_reporte)
    {
        $this->codigo_reporte = $codigo_reporte;

        return $this;
    }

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
     * Get descripcion
     *
     * @return string 
     */
    public function getCodigo() {
        return $this->codigo;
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
     * Get nivel
     *
     * @return int 
     */
    public function getNivel() {
        return $this->nivel;
    }

    /**
     * Get codigo_reporte
     *
     * @return string 
     */
    public function getCodigoReporte() {
        return $this->codigo_reporte;
    }


}
