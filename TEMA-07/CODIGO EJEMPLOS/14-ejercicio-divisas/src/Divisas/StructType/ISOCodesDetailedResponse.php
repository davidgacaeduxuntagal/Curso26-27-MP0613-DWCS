<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ISOCodesDetailedResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ISOCodesDetailedResponse extends AbstractStructBase
{
    /**
     * The ISOCodesDetailedResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\StructType\ISOCodesDetailedResult|null
     */
    protected ?\Clases\Divisas\StructType\ISOCodesDetailedResult $ISOCodesDetailedResult = null;
    /**
     * Constructor method for ISOCodesDetailedResponse
     * @uses ISOCodesDetailedResponse::setISOCodesDetailedResult()
     * @param \Clases\Divisas\StructType\ISOCodesDetailedResult $iSOCodesDetailedResult
     */
    public function __construct(?\Clases\Divisas\StructType\ISOCodesDetailedResult $iSOCodesDetailedResult = null)
    {
        $this
            ->setISOCodesDetailedResult($iSOCodesDetailedResult);
    }
    /**
     * Get ISOCodesDetailedResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\StructType\ISOCodesDetailedResult|null
     */
    public function getISOCodesDetailedResult(): ?\Clases\Divisas\StructType\ISOCodesDetailedResult
    {
        return $this->ISOCodesDetailedResult ?? null;
    }
    /**
     * Set ISOCodesDetailedResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\StructType\ISOCodesDetailedResult $iSOCodesDetailedResult
     * @return \Clases\Divisas\StructType\ISOCodesDetailedResponse
     */
    public function setISOCodesDetailedResult(?\Clases\Divisas\StructType\ISOCodesDetailedResult $iSOCodesDetailedResult = null): self
    {
        if (is_null($iSOCodesDetailedResult) || (is_array($iSOCodesDetailedResult) && empty($iSOCodesDetailedResult))) {
            unset($this->ISOCodesDetailedResult);
        } else {
            $this->ISOCodesDetailedResult = $iSOCodesDetailedResult;
        }
        
        return $this;
    }
}
