<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsdatosasigResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsdatosasigResponse extends AbstractStructBase
{
    /**
     * The wsdatosasigResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseDatosAsig|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseDatosAsig $wsdatosasigResult = null;
    /**
     * Constructor method for wsdatosasigResponse
     * @uses WsdatosasigResponse::setWsdatosasigResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseDatosAsig $wsdatosasigResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseDatosAsig $wsdatosasigResult = null)
    {
        $this
            ->setWsdatosasigResult($wsdatosasigResult);
    }
    /**
     * Get wsdatosasigResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseDatosAsig|null
     */
    public function getWsdatosasigResult(): ?\Clases\UA\ArrayType\ArrayOfClaseDatosAsig
    {
        return $this->wsdatosasigResult ?? null;
    }
    /**
     * Set wsdatosasigResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseDatosAsig $wsdatosasigResult
     * @return \Clases\UA\StructType\WsdatosasigResponse
     */
    public function setWsdatosasigResult(?\Clases\UA\ArrayType\ArrayOfClaseDatosAsig $wsdatosasigResult = null): self
    {
        if (is_null($wsdatosasigResult) || (is_array($wsdatosasigResult) && empty($wsdatosasigResult))) {
            unset($this->wsdatosasigResult);
        } else {
            $this->wsdatosasigResult = $wsdatosasigResult;
        }
        
        return $this;
    }
}
