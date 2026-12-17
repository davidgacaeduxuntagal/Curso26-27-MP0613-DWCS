<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsdatosplanResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsdatosplanResponse extends AbstractStructBase
{
    /**
     * The wsdatosplanResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseDatosPlan|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseDatosPlan $wsdatosplanResult = null;
    /**
     * Constructor method for wsdatosplanResponse
     * @uses WsdatosplanResponse::setWsdatosplanResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseDatosPlan $wsdatosplanResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseDatosPlan $wsdatosplanResult = null)
    {
        $this
            ->setWsdatosplanResult($wsdatosplanResult);
    }
    /**
     * Get wsdatosplanResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseDatosPlan|null
     */
    public function getWsdatosplanResult(): ?\Clases\UA\ArrayType\ArrayOfClaseDatosPlan
    {
        return $this->wsdatosplanResult ?? null;
    }
    /**
     * Set wsdatosplanResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseDatosPlan $wsdatosplanResult
     * @return \Clases\UA\StructType\WsdatosplanResponse
     */
    public function setWsdatosplanResult(?\Clases\UA\ArrayType\ArrayOfClaseDatosPlan $wsdatosplanResult = null): self
    {
        if (is_null($wsdatosplanResult) || (is_array($wsdatosplanResult) && empty($wsdatosplanResult))) {
            unset($this->wsdatosplanResult);
        } else {
            $this->wsdatosplanResult = $wsdatosplanResult;
        }
        
        return $this;
    }
}
