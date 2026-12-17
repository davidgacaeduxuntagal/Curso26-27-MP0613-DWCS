<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsreqidiomab1plan StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsreqidiomab1plan extends AbstractStructBase
{
    /**
     * The pcodest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodest = null;
    /**
     * The pcodasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodasi = null;
    /**
     * The pcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcurso = null;
    /**
     * Constructor method for wsreqidiomab1plan
     * @uses Wsreqidiomab1plan::setPcodest()
     * @uses Wsreqidiomab1plan::setPcodasi()
     * @uses Wsreqidiomab1plan::setPcurso()
     * @param string $pcodest
     * @param string $pcodasi
     * @param string $pcurso
     */
    public function __construct(?string $pcodest = null, ?string $pcodasi = null, ?string $pcurso = null)
    {
        $this
            ->setPcodest($pcodest)
            ->setPcodasi($pcodasi)
            ->setPcurso($pcurso);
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
     * @return \Clases\UA\StructType\Wsreqidiomab1plan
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
     * Get pcodasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodasi(): ?string
    {
        return $this->pcodasi ?? null;
    }
    /**
     * Set pcodasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodasi
     * @return \Clases\UA\StructType\Wsreqidiomab1plan
     */
    public function setPcodasi(?string $pcodasi = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodasi) && !is_string($pcodasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodasi, true), gettype($pcodasi)), __LINE__);
        }
        if (is_null($pcodasi) || (is_array($pcodasi) && empty($pcodasi))) {
            unset($this->pcodasi);
        } else {
            $this->pcodasi = $pcodasi;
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
     * @return \Clases\UA\StructType\Wsreqidiomab1plan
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
}
