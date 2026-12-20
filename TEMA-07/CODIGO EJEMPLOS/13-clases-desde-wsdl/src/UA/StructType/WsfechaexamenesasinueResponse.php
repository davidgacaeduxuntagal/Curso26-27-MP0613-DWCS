<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsfechaexamenesasinueResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsfechaexamenesasinueResponse extends AbstractStructBase
{
    /**
     * The wsfechaexamenesasinueResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue $wsfechaexamenesasinueResult = null;
    /**
     * Constructor method for wsfechaexamenesasinueResponse
     * @uses WsfechaexamenesasinueResponse::setWsfechaexamenesasinueResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue $wsfechaexamenesasinueResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue $wsfechaexamenesasinueResult = null)
    {
        $this
            ->setWsfechaexamenesasinueResult($wsfechaexamenesasinueResult);
    }
    /**
     * Get wsfechaexamenesasinueResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue|null
     */
    public function getWsfechaexamenesasinueResult(): ?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue
    {
        return $this->wsfechaexamenesasinueResult ?? null;
    }
    /**
     * Set wsfechaexamenesasinueResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue $wsfechaexamenesasinueResult
     * @return \Clases\UA\StructType\WsfechaexamenesasinueResponse
     */
    public function setWsfechaexamenesasinueResult(?\Clases\UA\ArrayType\ArrayOfClaseFechaExamenesAsiNue $wsfechaexamenesasinueResult = null): self
    {
        if (is_null($wsfechaexamenesasinueResult) || (is_array($wsfechaexamenesasinueResult) && empty($wsfechaexamenesasinueResult))) {
            unset($this->wsfechaexamenesasinueResult);
        } else {
            $this->wsfechaexamenesasinueResult = $wsfechaexamenesasinueResult;
        }
        
        return $this;
    }
}
