<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsagrupacionesResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsagrupacionesResponse extends AbstractStructBase
{
    /**
     * The wsagrupacionesResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseAgrupaciones|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseAgrupaciones $wsagrupacionesResult = null;
    /**
     * Constructor method for wsagrupacionesResponse
     * @uses WsagrupacionesResponse::setWsagrupacionesResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseAgrupaciones $wsagrupacionesResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseAgrupaciones $wsagrupacionesResult = null)
    {
        $this
            ->setWsagrupacionesResult($wsagrupacionesResult);
    }
    /**
     * Get wsagrupacionesResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseAgrupaciones|null
     */
    public function getWsagrupacionesResult(): ?\Clases\UA\ArrayType\ArrayOfClaseAgrupaciones
    {
        return $this->wsagrupacionesResult ?? null;
    }
    /**
     * Set wsagrupacionesResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseAgrupaciones $wsagrupacionesResult
     * @return \Clases\UA\StructType\WsagrupacionesResponse
     */
    public function setWsagrupacionesResult(?\Clases\UA\ArrayType\ArrayOfClaseAgrupaciones $wsagrupacionesResult = null): self
    {
        if (is_null($wsagrupacionesResult) || (is_array($wsagrupacionesResult) && empty($wsagrupacionesResult))) {
            unset($this->wsagrupacionesResult);
        } else {
            $this->wsagrupacionesResult = $wsagrupacionesResult;
        }
        
        return $this;
    }
}
