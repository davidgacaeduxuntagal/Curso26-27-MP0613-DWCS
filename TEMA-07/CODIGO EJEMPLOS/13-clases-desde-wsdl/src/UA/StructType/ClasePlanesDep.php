<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClasePlanesDep StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClasePlanesDep extends AbstractStructBase
{
    /**
     * The curso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $curso = null;
    /**
     * The coddep
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $coddep = null;
    /**
     * The codplan
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codplan = null;
    /**
     * The nomplan
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomplan = null;
    /**
     * Constructor method for ClasePlanesDep
     * @uses ClasePlanesDep::setCurso()
     * @uses ClasePlanesDep::setCoddep()
     * @uses ClasePlanesDep::setCodplan()
     * @uses ClasePlanesDep::setNomplan()
     * @param string $curso
     * @param string $coddep
     * @param string $codplan
     * @param string $nomplan
     */
    public function __construct(?string $curso = null, ?string $coddep = null, ?string $codplan = null, ?string $nomplan = null)
    {
        $this
            ->setCurso($curso)
            ->setCoddep($coddep)
            ->setCodplan($codplan)
            ->setNomplan($nomplan);
    }
    /**
     * Get curso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCurso(): ?string
    {
        return $this->curso ?? null;
    }
    /**
     * Set curso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $curso
     * @return \Clases\UA\StructType\ClasePlanesDep
     */
    public function setCurso(?string $curso = null): self
    {
        // validation for constraint: string
        if (!is_null($curso) && !is_string($curso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($curso, true), gettype($curso)), __LINE__);
        }
        if (is_null($curso) || (is_array($curso) && empty($curso))) {
            unset($this->curso);
        } else {
            $this->curso = $curso;
        }
        
        return $this;
    }
    /**
     * Get coddep value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCoddep(): ?string
    {
        return $this->coddep ?? null;
    }
    /**
     * Set coddep value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $coddep
     * @return \Clases\UA\StructType\ClasePlanesDep
     */
    public function setCoddep(?string $coddep = null): self
    {
        // validation for constraint: string
        if (!is_null($coddep) && !is_string($coddep)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($coddep, true), gettype($coddep)), __LINE__);
        }
        if (is_null($coddep) || (is_array($coddep) && empty($coddep))) {
            unset($this->coddep);
        } else {
            $this->coddep = $coddep;
        }
        
        return $this;
    }
    /**
     * Get codplan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodplan(): ?string
    {
        return $this->codplan ?? null;
    }
    /**
     * Set codplan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codplan
     * @return \Clases\UA\StructType\ClasePlanesDep
     */
    public function setCodplan(?string $codplan = null): self
    {
        // validation for constraint: string
        if (!is_null($codplan) && !is_string($codplan)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codplan, true), gettype($codplan)), __LINE__);
        }
        if (is_null($codplan) || (is_array($codplan) && empty($codplan))) {
            unset($this->codplan);
        } else {
            $this->codplan = $codplan;
        }
        
        return $this;
    }
    /**
     * Get nomplan value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomplan(): ?string
    {
        return $this->nomplan ?? null;
    }
    /**
     * Set nomplan value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomplan
     * @return \Clases\UA\StructType\ClasePlanesDep
     */
    public function setNomplan(?string $nomplan = null): self
    {
        // validation for constraint: string
        if (!is_null($nomplan) && !is_string($nomplan)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomplan, true), gettype($nomplan)), __LINE__);
        }
        if (is_null($nomplan) || (is_array($nomplan) && empty($nomplan))) {
            unset($this->nomplan);
        } else {
            $this->nomplan = $nomplan;
        }
        
        return $this;
    }
}
