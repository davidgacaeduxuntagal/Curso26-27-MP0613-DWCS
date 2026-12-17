<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wstitulospropiosuniResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WstitulospropiosuniResponse extends AbstractStructBase
{
    /**
     * The wstitulospropiosuniResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni $wstitulospropiosuniResult = null;
    /**
     * Constructor method for wstitulospropiosuniResponse
     * @uses WstitulospropiosuniResponse::setWstitulospropiosuniResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni $wstitulospropiosuniResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni $wstitulospropiosuniResult = null)
    {
        $this
            ->setWstitulospropiosuniResult($wstitulospropiosuniResult);
    }
    /**
     * Get wstitulospropiosuniResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni|null
     */
    public function getWstitulospropiosuniResult(): ?\Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni
    {
        return $this->wstitulospropiosuniResult ?? null;
    }
    /**
     * Set wstitulospropiosuniResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni $wstitulospropiosuniResult
     * @return \Clases\UA\StructType\WstitulospropiosuniResponse
     */
    public function setWstitulospropiosuniResult(?\Clases\UA\ArrayType\ArrayOfClaseTitulosPropiosUni $wstitulospropiosuniResult = null): self
    {
        if (is_null($wstitulospropiosuniResult) || (is_array($wstitulospropiosuniResult) && empty($wstitulospropiosuniResult))) {
            unset($this->wstitulospropiosuniResult);
        } else {
            $this->wstitulospropiosuniResult = $wstitulospropiosuniResult;
        }
        
        return $this;
    }
}
