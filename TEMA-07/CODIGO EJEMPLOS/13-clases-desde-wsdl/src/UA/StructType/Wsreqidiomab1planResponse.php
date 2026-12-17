<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsreqidiomab1planResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsreqidiomab1planResponse extends AbstractStructBase
{
    /**
     * The wsreqidiomab1planResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\StructType\ClaseReqidiomab1plan|null
     */
    protected ?\Clases\UA\StructType\ClaseReqidiomab1plan $wsreqidiomab1planResult = null;
    /**
     * Constructor method for wsreqidiomab1planResponse
     * @uses Wsreqidiomab1planResponse::setWsreqidiomab1planResult()
     * @param \Clases\UA\StructType\ClaseReqidiomab1plan $wsreqidiomab1planResult
     */
    public function __construct(?\Clases\UA\StructType\ClaseReqidiomab1plan $wsreqidiomab1planResult = null)
    {
        $this
            ->setWsreqidiomab1planResult($wsreqidiomab1planResult);
    }
    /**
     * Get wsreqidiomab1planResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\StructType\ClaseReqidiomab1plan|null
     */
    public function getWsreqidiomab1planResult(): ?\Clases\UA\StructType\ClaseReqidiomab1plan
    {
        return $this->wsreqidiomab1planResult ?? null;
    }
    /**
     * Set wsreqidiomab1planResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\StructType\ClaseReqidiomab1plan $wsreqidiomab1planResult
     * @return \Clases\UA\StructType\Wsreqidiomab1planResponse
     */
    public function setWsreqidiomab1planResult(?\Clases\UA\StructType\ClaseReqidiomab1plan $wsreqidiomab1planResult = null): self
    {
        if (is_null($wsreqidiomab1planResult) || (is_array($wsreqidiomab1planResult) && empty($wsreqidiomab1planResult))) {
            unset($this->wsreqidiomab1planResult);
        } else {
            $this->wsreqidiomab1planResult = $wsreqidiomab1planResult;
        }
        
        return $this;
    }
}
