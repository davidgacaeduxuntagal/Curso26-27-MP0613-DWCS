<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ISOCodesResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ISOCodesResponse extends AbstractStructBase
{
    /**
     * The ISOCodesResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\Divisas\ArrayType\ArrayOfString|null
     */
    protected ?\Clases\Divisas\ArrayType\ArrayOfString $ISOCodesResult = null;
    /**
     * Constructor method for ISOCodesResponse
     * @uses ISOCodesResponse::setISOCodesResult()
     * @param \Clases\Divisas\ArrayType\ArrayOfString $iSOCodesResult
     */
    public function __construct(?\Clases\Divisas\ArrayType\ArrayOfString $iSOCodesResult = null)
    {
        $this
            ->setISOCodesResult($iSOCodesResult);
    }
    /**
     * Get ISOCodesResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\Divisas\ArrayType\ArrayOfString|null
     */
    public function getISOCodesResult(): ?\Clases\Divisas\ArrayType\ArrayOfString
    {
        return $this->ISOCodesResult ?? null;
    }
    /**
     * Set ISOCodesResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\Divisas\ArrayType\ArrayOfString $iSOCodesResult
     * @return \Clases\Divisas\StructType\ISOCodesResponse
     */
    public function setISOCodesResult(?\Clases\Divisas\ArrayType\ArrayOfString $iSOCodesResult = null): self
    {
        if (is_null($iSOCodesResult) || (is_array($iSOCodesResult) && empty($iSOCodesResult))) {
            unset($this->ISOCodesResult);
        } else {
            $this->ISOCodesResult = $iSOCodesResult;
        }
        
        return $this;
    }
}
