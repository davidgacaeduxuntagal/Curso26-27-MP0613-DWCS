<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsplanesdepResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsplanesdepResponse extends AbstractStructBase
{
    /**
     * The wsplanesdepResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClasePlanesDep|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClasePlanesDep $wsplanesdepResult = null;
    /**
     * Constructor method for wsplanesdepResponse
     * @uses WsplanesdepResponse::setWsplanesdepResult()
     * @param \Clases\UA\ArrayType\ArrayOfClasePlanesDep $wsplanesdepResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClasePlanesDep $wsplanesdepResult = null)
    {
        $this
            ->setWsplanesdepResult($wsplanesdepResult);
    }
    /**
     * Get wsplanesdepResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClasePlanesDep|null
     */
    public function getWsplanesdepResult(): ?\Clases\UA\ArrayType\ArrayOfClasePlanesDep
    {
        return $this->wsplanesdepResult ?? null;
    }
    /**
     * Set wsplanesdepResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClasePlanesDep $wsplanesdepResult
     * @return \Clases\UA\StructType\WsplanesdepResponse
     */
    public function setWsplanesdepResult(?\Clases\UA\ArrayType\ArrayOfClasePlanesDep $wsplanesdepResult = null): self
    {
        if (is_null($wsplanesdepResult) || (is_array($wsplanesdepResult) && empty($wsplanesdepResult))) {
            unset($this->wsplanesdepResult);
        } else {
            $this->wsplanesdepResult = $wsplanesdepResult;
        }
        
        return $this;
    }
}
