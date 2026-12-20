<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsfechaexamenesasiResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsfechaexamenesasiResponse extends AbstractStructBase
{
    /**
     * The wsfechaexamenesasiResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi $wsfechaexamenesasiResult = null;
    /**
     * Constructor method for wsfechaexamenesasiResponse
     * @uses WsfechaexamenesasiResponse::setWsfechaexamenesasiResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi $wsfechaexamenesasiResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi $wsfechaexamenesasiResult = null)
    {
        $this
            ->setWsfechaexamenesasiResult($wsfechaexamenesasiResult);
    }
    /**
     * Get wsfechaexamenesasiResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi|null
     */
    public function getWsfechaexamenesasiResult(): ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi
    {
        return $this->wsfechaexamenesasiResult ?? null;
    }
    /**
     * Set wsfechaexamenesasiResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi $wsfechaexamenesasiResult
     * @return \Clases\UA\StructType\WsfechaexamenesasiResponse
     */
    public function setWsfechaexamenesasiResult(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsi $wsfechaexamenesasiResult = null): self
    {
        if (is_null($wsfechaexamenesasiResult) || (is_array($wsfechaexamenesasiResult) && empty($wsfechaexamenesasiResult))) {
            unset($this->wsfechaexamenesasiResult);
        } else {
            $this->wsfechaexamenesasiResult = $wsfechaexamenesasiResult;
        }
        
        return $this;
    }
}
