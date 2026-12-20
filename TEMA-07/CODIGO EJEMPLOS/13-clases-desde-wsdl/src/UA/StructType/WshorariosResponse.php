<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wshorariosResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WshorariosResponse extends AbstractStructBase
{
    /**
     * The wshorariosResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseHorarios|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseHorarios $wshorariosResult = null;
    /**
     * Constructor method for wshorariosResponse
     * @uses WshorariosResponse::setWshorariosResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseHorarios $wshorariosResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseHorarios $wshorariosResult = null)
    {
        $this
            ->setWshorariosResult($wshorariosResult);
    }
    /**
     * Get wshorariosResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseHorarios|null
     */
    public function getWshorariosResult(): ?\Clases\UA\ArrayType\ArrayOfClaseHorarios
    {
        return $this->wshorariosResult ?? null;
    }
    /**
     * Set wshorariosResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseHorarios $wshorariosResult
     * @return \Clases\UA\StructType\WshorariosResponse
     */
    public function setWshorariosResult(?\Clases\UA\ArrayType\ArrayOfClaseHorarios $wshorariosResult = null): self
    {
        if (is_null($wshorariosResult) || (is_array($wshorariosResult) && empty($wshorariosResult))) {
            unset($this->wshorariosResult);
        } else {
            $this->wshorariosResult = $wshorariosResult;
        }
        
        return $this;
    }
}
