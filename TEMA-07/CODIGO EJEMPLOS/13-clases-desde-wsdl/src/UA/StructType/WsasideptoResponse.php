<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsasideptoResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsasideptoResponse extends AbstractStructBase
{
    /**
     * The wsasideptoResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseAsiDepto|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseAsiDepto $wsasideptoResult = null;
    /**
     * Constructor method for wsasideptoResponse
     * @uses WsasideptoResponse::setWsasideptoResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseAsiDepto $wsasideptoResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseAsiDepto $wsasideptoResult = null)
    {
        $this
            ->setWsasideptoResult($wsasideptoResult);
    }
    /**
     * Get wsasideptoResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseAsiDepto|null
     */
    public function getWsasideptoResult(): ?\Clases\UA\ArrayType\ArrayOfClaseAsiDepto
    {
        return $this->wsasideptoResult ?? null;
    }
    /**
     * Set wsasideptoResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseAsiDepto $wsasideptoResult
     * @return \Clases\UA\StructType\WsasideptoResponse
     */
    public function setWsasideptoResult(?\Clases\UA\ArrayType\ArrayOfClaseAsiDepto $wsasideptoResult = null): self
    {
        if (is_null($wsasideptoResult) || (is_array($wsasideptoResult) && empty($wsasideptoResult))) {
            unset($this->wsasideptoResult);
        } else {
            $this->wsasideptoResult = $wsasideptoResult;
        }
        
        return $this;
    }
}
