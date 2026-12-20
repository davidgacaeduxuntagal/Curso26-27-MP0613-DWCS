<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wshorarioagrpResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WshorarioagrpResponse extends AbstractStructBase
{
    /**
     * The wshorarioagrpResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp $wshorarioagrpResult = null;
    /**
     * Constructor method for wshorarioagrpResponse
     * @uses WshorarioagrpResponse::setWshorarioagrpResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp $wshorarioagrpResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp $wshorarioagrpResult = null)
    {
        $this
            ->setWshorarioagrpResult($wshorarioagrpResult);
    }
    /**
     * Get wshorarioagrpResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp|null
     */
    public function getWshorarioagrpResult(): ?\Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp
    {
        return $this->wshorarioagrpResult ?? null;
    }
    /**
     * Set wshorarioagrpResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp $wshorarioagrpResult
     * @return \Clases\UA\StructType\WshorarioagrpResponse
     */
    public function setWshorarioagrpResult(?\Clases\UA\ArrayType\ArrayOfClaseHorarioAgrp $wshorarioagrpResult = null): self
    {
        if (is_null($wshorarioagrpResult) || (is_array($wshorarioagrpResult) && empty($wshorarioagrpResult))) {
            unset($this->wshorarioagrpResult);
        } else {
            $this->wshorarioagrpResult = $wshorarioagrpResult;
        }
        
        return $this;
    }
}
