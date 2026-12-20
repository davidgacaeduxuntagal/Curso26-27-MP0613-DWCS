<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseAreasDpto StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseAreasDpto extends AbstractStructBase
{
    /**
     * The codarea
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codarea = null;
    /**
     * The nomarea
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomarea = null;
    /**
     * Constructor method for ClaseAreasDpto
     * @uses ClaseAreasDpto::setCodarea()
     * @uses ClaseAreasDpto::setNomarea()
     * @param string $codarea
     * @param string $nomarea
     */
    public function __construct(?string $codarea = null, ?string $nomarea = null)
    {
        $this
            ->setCodarea($codarea)
            ->setNomarea($nomarea);
    }
    /**
     * Get codarea value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodarea(): ?string
    {
        return $this->codarea ?? null;
    }
    /**
     * Set codarea value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codarea
     * @return \Clases\UA\StructType\ClaseAreasDpto
     */
    public function setCodarea(?string $codarea = null): self
    {
        // validation for constraint: string
        if (!is_null($codarea) && !is_string($codarea)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codarea, true), gettype($codarea)), __LINE__);
        }
        if (is_null($codarea) || (is_array($codarea) && empty($codarea))) {
            unset($this->codarea);
        } else {
            $this->codarea = $codarea;
        }
        
        return $this;
    }
    /**
     * Get nomarea value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomarea(): ?string
    {
        return $this->nomarea ?? null;
    }
    /**
     * Set nomarea value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomarea
     * @return \Clases\UA\StructType\ClaseAreasDpto
     */
    public function setNomarea(?string $nomarea = null): self
    {
        // validation for constraint: string
        if (!is_null($nomarea) && !is_string($nomarea)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomarea, true), gettype($nomarea)), __LINE__);
        }
        if (is_null($nomarea) || (is_array($nomarea) && empty($nomarea))) {
            unset($this->nomarea);
        } else {
            $this->nomarea = $nomarea;
        }
        
        return $this;
    }
}
