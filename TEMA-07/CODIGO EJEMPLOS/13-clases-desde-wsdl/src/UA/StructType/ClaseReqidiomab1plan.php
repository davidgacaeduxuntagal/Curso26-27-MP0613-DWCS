<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseReqidiomab1plan StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseReqidiomab1plan extends AbstractStructBase
{
    /**
     * The tienerequisitob1
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tienerequisitob1 = null;
    /**
     * Constructor method for ClaseReqidiomab1plan
     * @uses ClaseReqidiomab1plan::setTienerequisitob1()
     * @param string $tienerequisitob1
     */
    public function __construct(?string $tienerequisitob1 = null)
    {
        $this
            ->setTienerequisitob1($tienerequisitob1);
    }
    /**
     * Get tienerequisitob1 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTienerequisitob1(): ?string
    {
        return $this->tienerequisitob1 ?? null;
    }
    /**
     * Set tienerequisitob1 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $tienerequisitob1
     * @return \Clases\UA\StructType\ClaseReqidiomab1plan
     */
    public function setTienerequisitob1(?string $tienerequisitob1 = null): self
    {
        // validation for constraint: string
        if (!is_null($tienerequisitob1) && !is_string($tienerequisitob1)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tienerequisitob1, true), gettype($tienerequisitob1)), __LINE__);
        }
        if (is_null($tienerequisitob1) || (is_array($tienerequisitob1) && empty($tienerequisitob1))) {
            unset($this->tienerequisitob1);
        } else {
            $this->tienerequisitob1 = $tienerequisitob1;
        }
        
        return $this;
    }
}
