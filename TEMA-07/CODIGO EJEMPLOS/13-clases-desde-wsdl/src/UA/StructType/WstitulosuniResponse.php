<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wstitulosuniResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WstitulosuniResponse extends AbstractStructBase
{
    /**
     * The wstitulosuniResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseTitulosUni|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseTitulosUni $wstitulosuniResult = null;
    /**
     * Constructor method for wstitulosuniResponse
     * @uses WstitulosuniResponse::setWstitulosuniResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseTitulosUni $wstitulosuniResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseTitulosUni $wstitulosuniResult = null)
    {
        $this
            ->setWstitulosuniResult($wstitulosuniResult);
    }
    /**
     * Get wstitulosuniResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseTitulosUni|null
     */
    public function getWstitulosuniResult(): ?\Clases\UA\ArrayType\ArrayOfClaseTitulosUni
    {
        return $this->wstitulosuniResult ?? null;
    }
    /**
     * Set wstitulosuniResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseTitulosUni $wstitulosuniResult
     * @return \Clases\UA\StructType\WstitulosuniResponse
     */
    public function setWstitulosuniResult(?\Clases\UA\ArrayType\ArrayOfClaseTitulosUni $wstitulosuniResult = null): self
    {
        if (is_null($wstitulosuniResult) || (is_array($wstitulosuniResult) && empty($wstitulosuniResult))) {
            unset($this->wstitulosuniResult);
        } else {
            $this->wstitulosuniResult = $wstitulosuniResult;
        }
        
        return $this;
    }
}
