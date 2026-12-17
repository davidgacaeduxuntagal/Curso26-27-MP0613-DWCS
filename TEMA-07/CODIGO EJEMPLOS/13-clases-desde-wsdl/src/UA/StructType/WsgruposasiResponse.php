<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsgruposasiResponse StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class WsgruposasiResponse extends AbstractStructBase
{
    /**
     * The wsgruposasiResult
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var \Clases\UA\ArrayType\ArrayOfClaseGrupoAsi|null
     */
    protected ?\Clases\UA\ArrayType\ArrayOfClaseGrupoAsi $wsgruposasiResult = null;
    /**
     * Constructor method for wsgruposasiResponse
     * @uses WsgruposasiResponse::setWsgruposasiResult()
     * @param \Clases\UA\ArrayType\ArrayOfClaseGrupoAsi $wsgruposasiResult
     */
    public function __construct(?\Clases\UA\ArrayType\ArrayOfClaseGrupoAsi $wsgruposasiResult = null)
    {
        $this
            ->setWsgruposasiResult($wsgruposasiResult);
    }
    /**
     * Get wsgruposasiResult value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return \Clases\UA\ArrayType\ArrayOfClaseGrupoAsi|null
     */
    public function getWsgruposasiResult(): ?\Clases\UA\ArrayType\ArrayOfClaseGrupoAsi
    {
        return $this->wsgruposasiResult ?? null;
    }
    /**
     * Set wsgruposasiResult value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param \Clases\UA\ArrayType\ArrayOfClaseGrupoAsi $wsgruposasiResult
     * @return \Clases\UA\StructType\WsgruposasiResponse
     */
    public function setWsgruposasiResult(?\Clases\UA\ArrayType\ArrayOfClaseGrupoAsi $wsgruposasiResult = null): self
    {
        if (is_null($wsgruposasiResult) || (is_array($wsgruposasiResult) && empty($wsgruposasiResult))) {
            unset($this->wsgruposasiResult);
        } else {
            $this->wsgruposasiResult = $wsgruposasiResult;
        }
        
        return $this;
    }
}
