<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsconvocatoriasResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsconvocatoriasResponse extends AbstractStructBase
{
    /**
     * The wsconvocatoriasResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseConvocatorias|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseConvocatorias $wsconvocatoriasResult = null;
    /**
     * Constructor method for wsconvocatoriasResponse
     * @uses WsconvocatoriasResponse::setWsconvocatoriasResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseConvocatorias $wsconvocatoriasResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseConvocatorias $wsconvocatoriasResult = null)
    {
        $this
            ->setWsconvocatoriasResult($wsconvocatoriasResult);
    }
    /**
     * Get wsconvocatoriasResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseConvocatorias|null
     */
    public function getWsconvocatoriasResult(): ?\Clases\UA\ArrayType\ArrayOfClaseConvocatorias
    {
        return $this->wsconvocatoriasResult ?? null;
    }
    /**
     * Set wsconvocatoriasResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseConvocatorias $wsconvocatoriasResult
     * @return \Clases\UA\StructType\WsconvocatoriasResponse
     */
    public function setWsconvocatoriasResult(?\Clases\UA\ArrayType\ArrayOfClaseConvocatorias $wsconvocatoriasResult = null): self
    {
        if (is_null($wsconvocatoriasResult) || (is_array($wsconvocatoriasResult) && empty($wsconvocatoriasResult))) {
            unset($this->wsconvocatoriasResult);
        } else {
            $this->wsconvocatoriasResult = $wsconvocatoriasResult;
        }
        
        return $this;
    }
}
