<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsareasdptoResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsareasdptoResponse extends AbstractStructBase
{
    /**
     * The wsareasdptoResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseAreasDpto|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseAreasDpto $wsareasdptoResult = null;
    /**
     * Constructor method for wsareasdptoResponse
     * @uses WsareasdptoResponse::setWsareasdptoResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseAreasDpto $wsareasdptoResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseAreasDpto $wsareasdptoResult = null)
    {
        $this
            ->setWsareasdptoResult($wsareasdptoResult);
    }
    /**
     * Get wsareasdptoResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseAreasDpto|null
     */
    public function getWsareasdptoResult(): ?\Clases\UA\ArrayType\ArrayOfClaseAreasDpto
    {
        return $this->wsareasdptoResult ?? null;
    }
    /**
     * Set wsareasdptoResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseAreasDpto $wsareasdptoResult
     * @return \Clases\UA\StructType\WsareasdptoResponse
     */
    public function setWsareasdptoResult(?\Clases\UA\ArrayType\ArrayOfClaseAreasDpto $wsareasdptoResult = null): self
    {
        if (is_null($wsareasdptoResult) || (is_array($wsareasdptoResult) && empty($wsareasdptoResult))) {
            unset($this->wsareasdptoResult);
        } else {
            $this->wsareasdptoResult = $wsareasdptoResult;
        }
        
        return $this;
    }
}
