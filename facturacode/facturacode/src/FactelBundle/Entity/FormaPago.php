<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * FormaPago
 *
 * @ORM\Table()
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\FormaPagoRepository")
 */
class FormaPago {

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
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="descripcion", type="string")
     */
    private $descripcion;

    /**
     * @var string
     *
     * @ORM\Column(name="tipoperiodo", type="string")
     */
    private $tipoperiodo;

    /**
     * @var string
     *
     * @ORM\Column(name="cantidadperiodo", type="string", length=255, nullable=true)
     */
    private $cantidadperiodo;

    /**
     * @var string
     *
     * @ORM\Column(name="tipo", type="string")
     */
    private $tipo;

    /**
     * @var string
     *
     * @ORM\Column(name="afectacaja", type="string", length=2)
     */
    private $afectacaja;

    /**
     * @var string
     *
     * @ORM\Column(name="idformapagosri", type="string")
     */
    private $idformapagosri;

    /**
     * @ORM\OneToMany(targetEntity="MovimientoCaja", mappedBy="formapago")
     */
    protected $movimientocaja;


    /**
     * Get id
     *
     * @return integer 
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Set descripcion
     *
     * @param string $descripcion
     * @return FormaPago
     */
    public function setDescripcion($descripcion) {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get descripcion
     *
     * @return string 
     */
    public function getDescripcion() {
        return $this->descripcion;
    }



    /**
     * Set tipoperiodo
     *
     * @param string $tipoperiodo
     * @return FormaPago
     */
    public function setTipoperiodo($tipoperiodo) {
        $this->tipoperiodo = $tipoperiodo;

        return $this;
    }

    /**
     * Get tipoperiodo
     *
     * @return string 
     */
    public function getTipoperiodo() {
        return $this->tipoperiodo;
    }

    /**
     * Set cantidadperiodo
     *
     * @param string $cantidadperiodo
     * @return FormaPago
     */
    public function setCantidadperiodo($cantidadperiodo) {
        $this->cantidadperiodo = $cantidadperiodo;

        return $this;
    }

    /**
     * Get cantidadperiodo
     *
     * @return string 
     */
    public function getCantidadperiodo() {
        return $this->cantidadperiodo;
    }

    /**
     * Set tipo
     *
     * @param string $tipo
     * @return FormaPago
     */
    public function setTipo($tipo) {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get tipo
     *
     * @return string 
     */
    public function getTipo() {
        return $this->tipo;
    }

    /**
     * Set afectacaja
     *
     * @param string $afectacaja
     * @return FormaPago
     */
    public function setAfectacaja($afectacaja) {
        $this->afectacaja = $afectacaja;

        return $this;
    }

    /**
     * Get afectacaja
     *
     * @return string 
     */
    public function getAfectacaja() {
        return $this->afectacaja;
    }

    /**
     * Set idformapagosri
     *
     * @param string $idformapagosri
     * @return FormaPago
     */
    public function setIdformapagosri($idformapagosri) {
        $this->idformapagosri = $idformapagosri;

        return $this;
    }

    /**
     * Get idformapagosri
     *
     * @return string 
     */
    public function getIdformapagosri() {
        return $this->idformapagosri;
    }

    /**
     * Constructor
     */
    public function __construct() {
        $this->movimientocaja = new \Doctrine\Common\Collections\ArrayCollection();
    }

    
    /**
     * Add movimientocaja
     *
     * @param \FactelBundle\Entity\MovimientoCaja $movimientocaja
     * @return FormaPago
     */
    public function addMovimientocaja(\FactelBundle\Entity\MovimientoCaja $movimientocaja) {
        $this->movimientocaja[] = $movimientocaja;

        return $this;
    }

    /**
     * Remove movimientocaja
     *
     * @param \FactelBundle\Entity\MovimientoCaja $movimientocaja
     */
    public function removeMovimientocaja(\FactelBundle\Entity\MovimientoCaja $movimientocaja) {
        $this->movimientocaja->removeElement($movimientocaja);
    }

    /**
     * Get movimientocaja
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getMovimientocaja() {
        return $this->movimientocaja;
    }
}
