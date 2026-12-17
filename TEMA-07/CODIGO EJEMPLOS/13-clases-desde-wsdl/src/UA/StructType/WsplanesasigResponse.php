<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsplanesasigResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsplanesasigResponse extends AbstractStructBase
{
    /**
     * The wsplanesasigResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClasePlanesAsig|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClasePlanesAsig $wsplanesasigResult = null;
    /**
     * Constructor method for wsplanesasigResponse
     * @uses WsplanesasigResponse::setWsplanesasigResult()
     * @param \Clases\UA\ArrayType\ArrayOfClasePlanesAsig $wsplanesasigResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClasePlanesAsig $wsplanesasigResult = null)
    {
        $this
            ->setWsplanesasigResult($wsplanesasigResult);
    }
    /**
     * Get wsplanesasigResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClasePlanesAsig|null
     */
    public function getWsplanesasigResult(): ?\Clases\UA\ArrayType\ArrayOfClasePlanesAsig
    {
        return $this->wsplanesasigResult ?? null;
    }
    /**
     * Set wsplanesasigResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClasePlanesAsig $wsplanesasigResult
     * @return \Clases\UA\StructType\WsplanesasigResponse
     */
    public function setWsplanesasigResult(?\Clases\UA\ArrayType\ArrayOfClasePlanesAsig $wsplanesasigResult = null): self
    {
        if (is_null($wsplanesasigResult) || (is_array($wsplanesasigResult) && empty($wsplanesasigResult))) {
            unset($this->wsplanesasigResult);
        } else {
            $this->wsplanesasigResult = $wsplanesasigResult;
        }
        
        return $this;
    }
}
