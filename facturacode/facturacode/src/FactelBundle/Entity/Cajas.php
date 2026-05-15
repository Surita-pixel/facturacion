<?php

namespace FactelBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Cajas
 *
 * @ORM\Table()
 * @ORM\Entity
 * @ORM\Entity(repositoryClass="FactelBundle\Entity\Repository\CajasRepository")
 */
class Cajas {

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
     * @var string
     *
     * @ORM\Column(name="numero", type="string")
     */
    protected $numero;

    /**
     * @var string
     *
     * @ORM\Column(name="nombre", type="string")
     */
    protected $nombre;

    /**
     * @ORM\OneToOne(targetEntity="User", inversedBy="cajas")
     * @ORM\JoinColumn(name="user_id", referencedColumnName="id" )
     */
    protected $usuario;

    /**
     * @ORM\ManyToOne(targetEntity="Establecimiento", inversedBy="cajas")
     * @ORM\JoinColumn(name="establecimiento_id", referencedColumnName="id")
     */
    protected $establecimiento;

    /**
     * @ORM\ManyToOne(targetEntity="Emisor", inversedBy="cajas")
     * @ORM\JoinColumn(name="emisor_id", referencedColumnName="id", nullable=false)
     */
    protected $emisor;

    /**
     * @ORM\OneToMany(targetEntity="ArqueoCaja", mappedBy="cajas")
     */
    protected $arqueocaja;

    /**
     * @ORM\OneToMany(targetEntity="MovimientoCaja", mappedBy="cajas")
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
     * Set nombre
     *
     * @param string $nombre
     * @return Cajas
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
     * Set numero
     *
     * @param string $numero
     * @return Cajas
     */
    public function setNumero($numero) {
        $this->numero = $numero;

        return $this;
    }

    /**
     * Get numero
     *
     * @return string 
     */
    public function getNumero() {
        return $this->numero;
    }

    /**
     * Set establecimiento
     *
     * @param \FactelBundle\Entity\Establecimiento $establecimiento
     * @return Cajas
     */
    public function setEstablecimiento(\FactelBundle\Entity\Establecimiento $establecimiento) {
        $this->establecimiento = $establecimiento;

        return $this;
    }

    /**
     * Get establecimiento
     *
     * @return \FactelBundle\Entity\Establecimiento 
     */
    public function getEstablecimiento() {
        return $this->establecimiento;
    }

    /**
     * Set emisor
     *
     * @param \FactelBundle\Entity\Emisor $emisor
     * @return Cajas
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
     * Constructor
     */
    public function __construct() {
        $this->arqueocaja = new \Doctrine\Common\Collections\ArrayCollection();
        $this->movimientocaja = new \Doctrine\Common\Collections\ArrayCollection();
        
    }

    public function getNombreCompleto(){
        return $this->nombre ." ".$this->apellidos;
    }

    public function getNombrearqueo(){
        return $this->numero .": ".$this->nombre;
    }

    /**
     * Set usuario
     *
     * @param \FactelBundle\Entity\User $usuario
     * @return Cajas
     */
    public function setUsuario(\FactelBundle\Entity\User $usuario = null) {
        $this->usuario = $usuario;

        return $this;
    }

    /**
     * Get usuario
     *
     * @return \FactelBundle\Entity\User 
     */
    public function getUsuario() {
        return $this->usuario;
    }

    /**
     * Add arqueocaja
     *
     * @param \FactelBundle\Entity\ArqueoCaja $arqueocaja
     * @return Cajas
     */
    public function addArqueoCaja(\FactelBundle\Entity\ArqueoCaja $arqueocaja) {
        $this->arqueocaja[] = $arqueocaja;

        return $this;
    }

    /**
     * Remove arqueocaja
     *
     * @param \FactelBundle\Entity\ArqueoCaja $arqueocaja
     */
    public function removeArqueoCaja(\FactelBundle\Entity\ArqueoCaja $arqueocaja) {
        $this->arqueocaja->removeElement($arqueocaja);
    }

    /**
     * Get arqueocaja
     *
     * @return \Doctrine\Common\Collections\Collection 
     */
    public function getArqueoCaja() {
        return $this->arqueocaja;
    }

    /**
     * Add movimientocaja
     *
     * @param \FactelBundle\Entity\MovimientoCaja $movimientocaja
     * @return Cajas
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
