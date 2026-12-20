<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsdptoasigResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsdptoasigResponse extends AbstractStructBase
{
    /**
     * The wsdptoasigResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseDptoAsig|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseDptoAsig $wsdptoasigResult = null;
    /**
     * Constructor method for wsdptoasigResponse
     * @uses WsdptoasigResponse::setWsdptoasigResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseDptoAsig $wsdptoasigResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseDptoAsig $wsdptoasigResult = null)
    {
        $this
            ->setWsdptoasigResult($wsdptoasigResult);
    }
    /**
     * Get wsdptoasigResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseDptoAsig|null
     */
    public function getWsdptoasigResult(): ?\Clases\UA\ArrayType\ArrayOfClaseDptoAsig
    {
        return $this->wsdptoasigResult ?? null;
    }
    /**
     * Set wsdptoasigResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseDptoAsig $wsdptoasigResult
     * @return \Clases\UA\StructType\WsdptoasigResponse
     */
    public function setWsdptoasigResult(?\Clases\UA\ArrayType\ArrayOfClaseDptoAsig $wsdptoasigResult = null): self
    {
        if (is_null($wsdptoasigResult) || (is_array($wsdptoasigResult) && empty($wsdptoasigResult))) {
            unset($this->wsdptoasigResult);
        } else {
            $this->wsdptoasigResult = $wsdptoasigResult;
        }
        
        return $this;
    }
}
