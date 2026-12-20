<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsfechaexamenesasitotalResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsfechaexamenesasitotalResponse extends AbstractStructBase
{
    /**
     * The wsfechaexamenesasitotalResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal $wsfechaexamenesasitotalResult = null;
    /**
     * Constructor method for wsfechaexamenesasitotalResponse
     * @uses WsfechaexamenesasitotalResponse::setWsfechaexamenesasitotalResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal $wsfechaexamenesasitotalResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal $wsfechaexamenesasitotalResult = null)
    {
        $this
            ->setWsfechaexamenesasitotalResult($wsfechaexamenesasitotalResult);
    }
    /**
     * Get wsfechaexamenesasitotalResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal|null
     */
    public function getWsfechaexamenesasitotalResult(): ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal
    {
        return $this->wsfechaexamenesasitotalResult ?? null;
    }
    /**
     * Set wsfechaexamenesasitotalResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal $wsfechaexamenesasitotalResult
     * @return \Clases\UA\StructType\WsfechaexamenesasitotalResponse
     */
    public function setWsfechaexamenesasitotalResult(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiTotal $wsfechaexamenesasitotalResult = null): self
    {
        if (is_null($wsfechaexamenesasitotalResult) || (is_array($wsfechaexamenesasitotalResult) && empty($wsfechaexamenesasitotalResult))) {
            unset($this->wsfechaexamenesasitotalResult);
        } else {
            $this->wsfechaexamenesasitotalResult = $wsfechaexamenesasitotalResult;
        }
        
        return $this;
    }
}
