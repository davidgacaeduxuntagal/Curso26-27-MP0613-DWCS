<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsasiplanResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsasiplanResponse extends AbstractStructBase
{
    /**
     * The wsasiplanResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseAsiPlan|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseAsiPlan $wsasiplanResult = null;
    /**
     * Constructor method for wsasiplanResponse
     * @uses WsasiplanResponse::setWsasiplanResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseAsiPlan $wsasiplanResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseAsiPlan $wsasiplanResult = null)
    {
        $this
            ->setWsasiplanResult($wsasiplanResult);
    }
    /**
     * Get wsasiplanResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseAsiPlan|null
     */
    public function getWsasiplanResult(): ?\Clases\UA\ArrayType\ArrayOfClaseAsiPlan
    {
        return $this->wsasiplanResult ?? null;
    }
    /**
     * Set wsasiplanResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseAsiPlan $wsasiplanResult
     * @return \Clases\UA\StructType\WsasiplanResponse
     */
    public function setWsasiplanResult(?\Clases\UA\ArrayType\ArrayOfClaseAsiPlan $wsasiplanResult = null): self
    {
        if (is_null($wsasiplanResult) || (is_array($wsasiplanResult) && empty($wsasiplanResult))) {
            unset($this->wsasiplanResult);
        } else {
            $this->wsasiplanResult = $wsasiplanResult;
        }
        
        return $this;
    }
}
