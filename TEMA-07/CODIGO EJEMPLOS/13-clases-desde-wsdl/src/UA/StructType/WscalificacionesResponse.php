<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wscalificacionesResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WscalificacionesResponse extends AbstractStructBase
{
    /**
     * The wscalificacionesResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseCalificaciones|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseCalificaciones $wscalificacionesResult = null;
    /**
     * Constructor method for wscalificacionesResponse
     * @uses WscalificacionesResponse::setWscalificacionesResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseCalificaciones $wscalificacionesResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseCalificaciones $wscalificacionesResult = null)
    {
        $this
            ->setWscalificacionesResult($wscalificacionesResult);
    }
    /**
     * Get wscalificacionesResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseCalificaciones|null
     */
    public function getWscalificacionesResult(): ?\Clases\UA\ArrayType\ArrayOfClaseCalificaciones
    {
        return $this->wscalificacionesResult ?? null;
    }
    /**
     * Set wscalificacionesResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseCalificaciones $wscalificacionesResult
     * @return \Clases\UA\StructType\WscalificacionesResponse
     */
    public function setWscalificacionesResult(?\Clases\UA\ArrayType\ArrayOfClaseCalificaciones $wscalificacionesResult = null): self
    {
        if (is_null($wscalificacionesResult) || (is_array($wscalificacionesResult) && empty($wscalificacionesResult))) {
            unset($this->wscalificacionesResult);
        } else {
            $this->wscalificacionesResult = $wscalificacionesResult;
        }
        
        return $this;
    }
}
