<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClasePlanesAsig StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClasePlanesAsig extends AbstractStructBase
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
     * The asignatura
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $asignatura = null;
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
     * The codcen
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codcen = null;
    /**
     * Constructor method for ClasePlanesAsig
     * @uses ClasePlanesAsig::setCurso()
     * @uses ClasePlanesAsig::setAsignatura()
     * @uses ClasePlanesAsig::setCodplan()
     * @uses ClasePlanesAsig::setNomplan()
     * @uses ClasePlanesAsig::setCodcen()
     * @param string $curso
     * @param string $asignatura
     * @param string $codplan
     * @param string $nomplan
     * @param string $codcen
     */
    public function __construct(?string $curso = null, ?string $asignatura = null, ?string $codplan = null, ?string $nomplan = null, ?string $codcen = null)
    {
        $this
            ->setCurso($curso)
            ->setAsignatura($asignatura)
            ->setCodplan($codplan)
            ->setNomplan($nomplan)
            ->setCodcen($codcen);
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
     * @return \Clases\UA\StructType\ClasePlanesAsig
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
     * Get asignatura value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAsignatura(): ?string
    {
        return $this->asignatura ?? null;
    }
    /**
     * Set asignatura value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $asignatura
     * @return \Clases\UA\StructType\ClasePlanesAsig
     */
    public function setAsignatura(?string $asignatura = null): self
    {
        // validation for constraint: string
        if (!is_null($asignatura) && !is_string($asignatura)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($asignatura, true), gettype($asignatura)), __LINE__);
        }
        if (is_null($asignatura) || (is_array($asignatura) && empty($asignatura))) {
            unset($this->asignatura);
        } else {
            $this->asignatura = $asignatura;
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
     * @return \Clases\UA\StructType\ClasePlanesAsig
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
     * @return \Clases\UA\StructType\ClasePlanesAsig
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
    /**
     * Get codcen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodcen(): ?string
    {
        return $this->codcen ?? null;
    }
    /**
     * Set codcen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codcen
     * @return \Clases\UA\StructType\ClasePlanesAsig
     */
    public function setCodcen(?string $codcen = null): self
    {
        // validation for constraint: string
        if (!is_null($codcen) && !is_string($codcen)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codcen, true), gettype($codcen)), __LINE__);
        }
        if (is_null($codcen) || (is_array($codcen) && empty($codcen))) {
            unset($this->codcen);
        } else {
            $this->codcen = $codcen;
        }
        
        return $this;
    }
}
