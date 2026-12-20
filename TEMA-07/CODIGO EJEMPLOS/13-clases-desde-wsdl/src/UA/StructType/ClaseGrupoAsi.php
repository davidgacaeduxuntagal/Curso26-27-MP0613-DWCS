<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseGrupoAsi StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseGrupoAsi extends AbstractStructBase
{
    /**
     * The ejecodnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ejecodnum = null;
    /**
     * The vaccodnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $vaccodnum = null;
    /**
     * The gaccodnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $gaccodnum = null;
    /**
     * The turno
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $turno = null;
    /**
     * The idioma
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idioma = null;
    /**
     * The duracion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $duracion = null;
    /**
     * The idgrpactiv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idgrpactiv = null;
    /**
     * The descripcion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descripcion = null;
    /**
     * The claseactiv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $claseactiv = null;
    /**
     * The descactiv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descactiv = null;
    /**
     * The capacidadgrupo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $capacidadgrupo = null;
    /**
     * The nodocodnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nodocodnum = null;
    /**
     * The placodalf
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $placodalf = null;
    /**
     * Constructor method for ClaseGrupoAsi
     * @uses ClaseGrupoAsi::setEjecodnum()
     * @uses ClaseGrupoAsi::setVaccodnum()
     * @uses ClaseGrupoAsi::setGaccodnum()
     * @uses ClaseGrupoAsi::setTurno()
     * @uses ClaseGrupoAsi::setIdioma()
     * @uses ClaseGrupoAsi::setDuracion()
     * @uses ClaseGrupoAsi::setIdgrpactiv()
     * @uses ClaseGrupoAsi::setDescripcion()
     * @uses ClaseGrupoAsi::setClaseactiv()
     * @uses ClaseGrupoAsi::setDescactiv()
     * @uses ClaseGrupoAsi::setCapacidadgrupo()
     * @uses ClaseGrupoAsi::setNodocodnum()
     * @uses ClaseGrupoAsi::setPlacodalf()
     * @param string $ejecodnum
     * @param string $vaccodnum
     * @param string $gaccodnum
     * @param string $turno
     * @param string $idioma
     * @param string $duracion
     * @param string $idgrpactiv
     * @param string $descripcion
     * @param string $claseactiv
     * @param string $descactiv
     * @param string $capacidadgrupo
     * @param string $nodocodnum
     * @param string $placodalf
     */
    public function __construct(?string $ejecodnum = null, ?string $vaccodnum = null, ?string $gaccodnum = null, ?string $turno = null, ?string $idioma = null, ?string $duracion = null, ?string $idgrpactiv = null, ?string $descripcion = null, ?string $claseactiv = null, ?string $descactiv = null, ?string $capacidadgrupo = null, ?string $nodocodnum = null, ?string $placodalf = null)
    {
        $this
            ->setEjecodnum($ejecodnum)
            ->setVaccodnum($vaccodnum)
            ->setGaccodnum($gaccodnum)
            ->setTurno($turno)
            ->setIdioma($idioma)
            ->setDuracion($duracion)
            ->setIdgrpactiv($idgrpactiv)
            ->setDescripcion($descripcion)
            ->setClaseactiv($claseactiv)
            ->setDescactiv($descactiv)
            ->setCapacidadgrupo($capacidadgrupo)
            ->setNodocodnum($nodocodnum)
            ->setPlacodalf($placodalf);
    }
    /**
     * Get ejecodnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getEjecodnum(): ?string
    {
        return $this->ejecodnum ?? null;
    }
    /**
     * Set ejecodnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ejecodnum
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setEjecodnum(?string $ejecodnum = null): self
    {
        // validation for constraint: string
        if (!is_null($ejecodnum) && !is_string($ejecodnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ejecodnum, true), gettype($ejecodnum)), __LINE__);
        }
        if (is_null($ejecodnum) || (is_array($ejecodnum) && empty($ejecodnum))) {
            unset($this->ejecodnum);
        } else {
            $this->ejecodnum = $ejecodnum;
        }
        
        return $this;
    }
    /**
     * Get vaccodnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getVaccodnum(): ?string
    {
        return $this->vaccodnum ?? null;
    }
    /**
     * Set vaccodnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $vaccodnum
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setVaccodnum(?string $vaccodnum = null): self
    {
        // validation for constraint: string
        if (!is_null($vaccodnum) && !is_string($vaccodnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($vaccodnum, true), gettype($vaccodnum)), __LINE__);
        }
        if (is_null($vaccodnum) || (is_array($vaccodnum) && empty($vaccodnum))) {
            unset($this->vaccodnum);
        } else {
            $this->vaccodnum = $vaccodnum;
        }
        
        return $this;
    }
    /**
     * Get gaccodnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getGaccodnum(): ?string
    {
        return $this->gaccodnum ?? null;
    }
    /**
     * Set gaccodnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $gaccodnum
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setGaccodnum(?string $gaccodnum = null): self
    {
        // validation for constraint: string
        if (!is_null($gaccodnum) && !is_string($gaccodnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($gaccodnum, true), gettype($gaccodnum)), __LINE__);
        }
        if (is_null($gaccodnum) || (is_array($gaccodnum) && empty($gaccodnum))) {
            unset($this->gaccodnum);
        } else {
            $this->gaccodnum = $gaccodnum;
        }
        
        return $this;
    }
    /**
     * Get turno value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTurno(): ?string
    {
        return $this->turno ?? null;
    }
    /**
     * Set turno value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $turno
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setTurno(?string $turno = null): self
    {
        // validation for constraint: string
        if (!is_null($turno) && !is_string($turno)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($turno, true), gettype($turno)), __LINE__);
        }
        if (is_null($turno) || (is_array($turno) && empty($turno))) {
            unset($this->turno);
        } else {
            $this->turno = $turno;
        }
        
        return $this;
    }
    /**
     * Get idioma value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdioma(): ?string
    {
        return $this->idioma ?? null;
    }
    /**
     * Set idioma value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idioma
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setIdioma(?string $idioma = null): self
    {
        // validation for constraint: string
        if (!is_null($idioma) && !is_string($idioma)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idioma, true), gettype($idioma)), __LINE__);
        }
        if (is_null($idioma) || (is_array($idioma) && empty($idioma))) {
            unset($this->idioma);
        } else {
            $this->idioma = $idioma;
        }
        
        return $this;
    }
    /**
     * Get duracion value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDuracion(): ?string
    {
        return $this->duracion ?? null;
    }
    /**
     * Set duracion value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $duracion
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setDuracion(?string $duracion = null): self
    {
        // validation for constraint: string
        if (!is_null($duracion) && !is_string($duracion)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($duracion, true), gettype($duracion)), __LINE__);
        }
        if (is_null($duracion) || (is_array($duracion) && empty($duracion))) {
            unset($this->duracion);
        } else {
            $this->duracion = $duracion;
        }
        
        return $this;
    }
    /**
     * Get idgrpactiv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdgrpactiv(): ?string
    {
        return $this->idgrpactiv ?? null;
    }
    /**
     * Set idgrpactiv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idgrpactiv
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setIdgrpactiv(?string $idgrpactiv = null): self
    {
        // validation for constraint: string
        if (!is_null($idgrpactiv) && !is_string($idgrpactiv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idgrpactiv, true), gettype($idgrpactiv)), __LINE__);
        }
        if (is_null($idgrpactiv) || (is_array($idgrpactiv) && empty($idgrpactiv))) {
            unset($this->idgrpactiv);
        } else {
            $this->idgrpactiv = $idgrpactiv;
        }
        
        return $this;
    }
    /**
     * Get descripcion value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescripcion(): ?string
    {
        return $this->descripcion ?? null;
    }
    /**
     * Set descripcion value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descripcion
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setDescripcion(?string $descripcion = null): self
    {
        // validation for constraint: string
        if (!is_null($descripcion) && !is_string($descripcion)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descripcion, true), gettype($descripcion)), __LINE__);
        }
        if (is_null($descripcion) || (is_array($descripcion) && empty($descripcion))) {
            unset($this->descripcion);
        } else {
            $this->descripcion = $descripcion;
        }
        
        return $this;
    }
    /**
     * Get claseactiv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getClaseactiv(): ?string
    {
        return $this->claseactiv ?? null;
    }
    /**
     * Set claseactiv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $claseactiv
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setClaseactiv(?string $claseactiv = null): self
    {
        // validation for constraint: string
        if (!is_null($claseactiv) && !is_string($claseactiv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($claseactiv, true), gettype($claseactiv)), __LINE__);
        }
        if (is_null($claseactiv) || (is_array($claseactiv) && empty($claseactiv))) {
            unset($this->claseactiv);
        } else {
            $this->claseactiv = $claseactiv;
        }
        
        return $this;
    }
    /**
     * Get descactiv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescactiv(): ?string
    {
        return $this->descactiv ?? null;
    }
    /**
     * Set descactiv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descactiv
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setDescactiv(?string $descactiv = null): self
    {
        // validation for constraint: string
        if (!is_null($descactiv) && !is_string($descactiv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descactiv, true), gettype($descactiv)), __LINE__);
        }
        if (is_null($descactiv) || (is_array($descactiv) && empty($descactiv))) {
            unset($this->descactiv);
        } else {
            $this->descactiv = $descactiv;
        }
        
        return $this;
    }
    /**
     * Get capacidadgrupo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCapacidadgrupo(): ?string
    {
        return $this->capacidadgrupo ?? null;
    }
    /**
     * Set capacidadgrupo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $capacidadgrupo
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setCapacidadgrupo(?string $capacidadgrupo = null): self
    {
        // validation for constraint: string
        if (!is_null($capacidadgrupo) && !is_string($capacidadgrupo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($capacidadgrupo, true), gettype($capacidadgrupo)), __LINE__);
        }
        if (is_null($capacidadgrupo) || (is_array($capacidadgrupo) && empty($capacidadgrupo))) {
            unset($this->capacidadgrupo);
        } else {
            $this->capacidadgrupo = $capacidadgrupo;
        }
        
        return $this;
    }
    /**
     * Get nodocodnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNodocodnum(): ?string
    {
        return $this->nodocodnum ?? null;
    }
    /**
     * Set nodocodnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nodocodnum
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setNodocodnum(?string $nodocodnum = null): self
    {
        // validation for constraint: string
        if (!is_null($nodocodnum) && !is_string($nodocodnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nodocodnum, true), gettype($nodocodnum)), __LINE__);
        }
        if (is_null($nodocodnum) || (is_array($nodocodnum) && empty($nodocodnum))) {
            unset($this->nodocodnum);
        } else {
            $this->nodocodnum = $nodocodnum;
        }
        
        return $this;
    }
    /**
     * Get placodalf value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPlacodalf(): ?string
    {
        return $this->placodalf ?? null;
    }
    /**
     * Set placodalf value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $placodalf
     * @return \Clases\UA\StructType\ClaseGrupoAsi
     */
    public function setPlacodalf(?string $placodalf = null): self
    {
        // validation for constraint: string
        if (!is_null($placodalf) && !is_string($placodalf)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($placodalf, true), gettype($placodalf)), __LINE__);
        }
        if (is_null($placodalf) || (is_array($placodalf) && empty($placodalf))) {
            unset($this->placodalf);
        } else {
            $this->placodalf = $placodalf;
        }
        
        return $this;
    }
}
