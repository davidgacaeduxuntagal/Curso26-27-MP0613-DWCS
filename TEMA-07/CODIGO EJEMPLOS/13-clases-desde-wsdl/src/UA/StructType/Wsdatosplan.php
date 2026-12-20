<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsdatosplan StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsdatosplan extends AbstractStructBase
{
    /**
     * The plengua
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $plengua = null;
    /**
     * The pcodest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodest = null;
    /**
     * The ptipo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ptipo = null;
    /**
     * The psubtipo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $psubtipo = null;
    /**
     * The pcodcen
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodcen = null;
    /**
     * The pcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcurso = null;
    /**
     * The pflgmovil
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pflgmovil = null;
    /**
     * Constructor method for wsdatosplan
     * @uses Wsdatosplan::setPlengua()
     * @uses Wsdatosplan::setPcodest()
     * @uses Wsdatosplan::setPtipo()
     * @uses Wsdatosplan::setPsubtipo()
     * @uses Wsdatosplan::setPcodcen()
     * @uses Wsdatosplan::setPcurso()
     * @uses Wsdatosplan::setPflgmovil()
     * @param string $plengua
     * @param string $pcodest
     * @param string $ptipo
     * @param string $psubtipo
     * @param string $pcodcen
     * @param string $pcurso
     * @param string $pflgmovil
     */
    public function __construct(?string $plengua = null, ?string $pcodest = null, ?string $ptipo = null, ?string $psubtipo = null, ?string $pcodcen = null, ?string $pcurso = null, ?string $pflgmovil = null)
    {
        $this
            ->setPlengua($plengua)
            ->setPcodest($pcodest)
            ->setPtipo($ptipo)
            ->setPsubtipo($psubtipo)
            ->setPcodcen($pcodcen)
            ->setPcurso($pcurso)
            ->setPflgmovil($pflgmovil);
    }
    /**
     * Get plengua value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPlengua(): ?string
    {
        return $this->plengua ?? null;
    }
    /**
     * Set plengua value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $plengua
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPlengua(?string $plengua = null): self
    {
        // validation for constraint: string
        if (!is_null($plengua) && !is_string($plengua)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($plengua, true), gettype($plengua)), __LINE__);
        }
        if (is_null($plengua) || (is_array($plengua) && empty($plengua))) {
            unset($this->plengua);
        } else {
            $this->plengua = $plengua;
        }
        
        return $this;
    }
    /**
     * Get pcodest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodest(): ?string
    {
        return $this->pcodest ?? null;
    }
    /**
     * Set pcodest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodest
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPcodest(?string $pcodest = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodest) && !is_string($pcodest)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodest, true), gettype($pcodest)), __LINE__);
        }
        if (is_null($pcodest) || (is_array($pcodest) && empty($pcodest))) {
            unset($this->pcodest);
        } else {
            $this->pcodest = $pcodest;
        }
        
        return $this;
    }
    /**
     * Get ptipo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPtipo(): ?string
    {
        return $this->ptipo ?? null;
    }
    /**
     * Set ptipo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ptipo
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPtipo(?string $ptipo = null): self
    {
        // validation for constraint: string
        if (!is_null($ptipo) && !is_string($ptipo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ptipo, true), gettype($ptipo)), __LINE__);
        }
        if (is_null($ptipo) || (is_array($ptipo) && empty($ptipo))) {
            unset($this->ptipo);
        } else {
            $this->ptipo = $ptipo;
        }
        
        return $this;
    }
    /**
     * Get psubtipo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPsubtipo(): ?string
    {
        return $this->psubtipo ?? null;
    }
    /**
     * Set psubtipo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $psubtipo
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPsubtipo(?string $psubtipo = null): self
    {
        // validation for constraint: string
        if (!is_null($psubtipo) && !is_string($psubtipo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($psubtipo, true), gettype($psubtipo)), __LINE__);
        }
        if (is_null($psubtipo) || (is_array($psubtipo) && empty($psubtipo))) {
            unset($this->psubtipo);
        } else {
            $this->psubtipo = $psubtipo;
        }
        
        return $this;
    }
    /**
     * Get pcodcen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodcen(): ?string
    {
        return $this->pcodcen ?? null;
    }
    /**
     * Set pcodcen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodcen
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPcodcen(?string $pcodcen = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodcen) && !is_string($pcodcen)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodcen, true), gettype($pcodcen)), __LINE__);
        }
        if (is_null($pcodcen) || (is_array($pcodcen) && empty($pcodcen))) {
            unset($this->pcodcen);
        } else {
            $this->pcodcen = $pcodcen;
        }
        
        return $this;
    }
    /**
     * Get pcurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcurso(): ?string
    {
        return $this->pcurso ?? null;
    }
    /**
     * Set pcurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcurso
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPcurso(?string $pcurso = null): self
    {
        // validation for constraint: string
        if (!is_null($pcurso) && !is_string($pcurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcurso, true), gettype($pcurso)), __LINE__);
        }
        if (is_null($pcurso) || (is_array($pcurso) && empty($pcurso))) {
            unset($this->pcurso);
        } else {
            $this->pcurso = $pcurso;
        }
        
        return $this;
    }
    /**
     * Get pflgmovil value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPflgmovil(): ?string
    {
        return $this->pflgmovil ?? null;
    }
    /**
     * Set pflgmovil value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pflgmovil
     * @return \Clases\UA\StructType\Wsdatosplan
     */
    public function setPflgmovil(?string $pflgmovil = null): self
    {
        // validation for constraint: string
        if (!is_null($pflgmovil) && !is_string($pflgmovil)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pflgmovil, true), gettype($pflgmovil)), __LINE__);
        }
        if (is_null($pflgmovil) || (is_array($pflgmovil) && empty($pflgmovil))) {
            unset($this->pflgmovil);
        } else {
            $this->pflgmovil = $pflgmovil;
        }
        
        return $this;
    }
}
