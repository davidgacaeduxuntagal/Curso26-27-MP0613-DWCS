<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsasidepto StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsasidepto extends AbstractStructBase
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
     * The pcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcurso = null;
    /**
     * The pcoddep
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcoddep = null;
    /**
     * The pcodest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodest = null;
    /**
     * The pcodarea
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodarea = null;
    /**
     * Constructor method for wsasidepto
     * @uses Wsasidepto::setPlengua()
     * @uses Wsasidepto::setPcurso()
     * @uses Wsasidepto::setPcoddep()
     * @uses Wsasidepto::setPcodest()
     * @uses Wsasidepto::setPcodarea()
     * @param string $plengua
     * @param string $pcurso
     * @param string $pcoddep
     * @param string $pcodest
     * @param string $pcodarea
     */
    public function __construct(?string $plengua = null, ?string $pcurso = null, ?string $pcoddep = null, ?string $pcodest = null, ?string $pcodarea = null)
    {
        $this
            ->setPlengua($plengua)
            ->setPcurso($pcurso)
            ->setPcoddep($pcoddep)
            ->setPcodest($pcodest)
            ->setPcodarea($pcodarea);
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
     * @return \Clases\UA\StructType\Wsasidepto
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
     * @return \Clases\UA\StructType\Wsasidepto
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
     * Get pcoddep value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcoddep(): ?string
    {
        return $this->pcoddep ?? null;
    }
    /**
     * Set pcoddep value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcoddep
     * @return \Clases\UA\StructType\Wsasidepto
     */
    public function setPcoddep(?string $pcoddep = null): self
    {
        // validation for constraint: string
        if (!is_null($pcoddep) && !is_string($pcoddep)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcoddep, true), gettype($pcoddep)), __LINE__);
        }
        if (is_null($pcoddep) || (is_array($pcoddep) && empty($pcoddep))) {
            unset($this->pcoddep);
        } else {
            $this->pcoddep = $pcoddep;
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
     * @return \Clases\UA\StructType\Wsasidepto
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
     * Get pcodarea value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodarea(): ?string
    {
        return $this->pcodarea ?? null;
    }
    /**
     * Set pcodarea value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodarea
     * @return \Clases\UA\StructType\Wsasidepto
     */
    public function setPcodarea(?string $pcodarea = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodarea) && !is_string($pcodarea)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodarea, true), gettype($pcodarea)), __LINE__);
        }
        if (is_null($pcodarea) || (is_array($pcodarea) && empty($pcodarea))) {
            unset($this->pcodarea);
        } else {
            $this->pcodarea = $pcodarea;
        }
        
        return $this;
    }
}
