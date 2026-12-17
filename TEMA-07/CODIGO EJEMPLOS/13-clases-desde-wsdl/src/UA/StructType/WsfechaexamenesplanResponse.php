<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsfechaexamenesplanResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsfechaexamenesplanResponse extends AbstractStructBase
{
    /**
     * The wsfechaexamenesplanResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan $wsfechaexamenesplanResult = null;
    /**
     * Constructor method for wsfechaexamenesplanResponse
     * @uses WsfechaexamenesplanResponse::setWsfechaexamenesplanResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan $wsfechaexamenesplanResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan $wsfechaexamenesplanResult = null)
    {
        $this
            ->setWsfechaexamenesplanResult($wsfechaexamenesplanResult);
    }
    /**
     * Get wsfechaexamenesplanResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan|null
     */
    public function getWsfechaexamenesplanResult(): ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan
    {
        return $this->wsfechaexamenesplanResult ?? null;
    }
    /**
     * Set wsfechaexamenesplanResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan $wsfechaexamenesplanResult
     * @return \Clases\UA\StructType\WsfechaexamenesplanResponse
     */
    public function setWsfechaexamenesplanResult(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesPlan $wsfechaexamenesplanResult = null): self
    {
        if (is_null($wsfechaexamenesplanResult) || (is_array($wsfechaexamenesplanResult) && empty($wsfechaexamenesplanResult))) {
            unset($this->wsfechaexamenesplanResult);
        } else {
            $this->wsfechaexamenesplanResult = $wsfechaexamenesplanResult;
        }
        
        return $this;
    }
}
