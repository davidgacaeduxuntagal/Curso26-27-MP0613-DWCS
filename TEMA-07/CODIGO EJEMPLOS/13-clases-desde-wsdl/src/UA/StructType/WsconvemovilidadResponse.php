<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsconvemovilidadResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsconvemovilidadResponse extends AbstractStructBase
{
    /**
     * The wsconvemovilidadResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseConveMovilidad|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseConveMovilidad $wsconvemovilidadResult = null;
    /**
     * Constructor method for wsconvemovilidadResponse
     * @uses WsconvemovilidadResponse::setWsconvemovilidadResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseConveMovilidad $wsconvemovilidadResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseConveMovilidad $wsconvemovilidadResult = null)
    {
        $this
            ->setWsconvemovilidadResult($wsconvemovilidadResult);
    }
    /**
     * Get wsconvemovilidadResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseConveMovilidad|null
     */
    public function getWsconvemovilidadResult(): ?\Clases\UA\ArrayType\ArrayOfClaseConveMovilidad
    {
        return $this->wsconvemovilidadResult ?? null;
    }
    /**
     * Set wsconvemovilidadResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseConveMovilidad $wsconvemovilidadResult
     * @return \Clases\UA\StructType\WsconvemovilidadResponse
     */
    public function setWsconvemovilidadResult(?\Clases\UA\ArrayType\ArrayOfClaseConveMovilidad $wsconvemovilidadResult = null): self
    {
        if (is_null($wsconvemovilidadResult) || (is_array($wsconvemovilidadResult) && empty($wsconvemovilidadResult))) {
            unset($this->wsconvemovilidadResult);
        } else {
            $this->wsconvemovilidadResult = $wsconvemovilidadResult;
        }
        
        return $this;
    }
}
