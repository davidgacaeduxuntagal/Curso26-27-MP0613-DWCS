<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseAsiDepto StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseAsiDepto extends AbstractStructBase
{
    /**
     * The codasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codasi = null;
    /**
     * The nomasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomasi = null;
    /**
     * The enlaceasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $enlaceasi = null;
    /**
     * The codest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codest = null;
    /**
     * The nomest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomest = null;
    /**
     * The cred_teoasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_teoasi = null;
    /**
     * The cred_prasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_prasi = null;
    /**
     * The cred_asignatura
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_asignatura = null;
    /**
     * The cred_no_presenciales
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_no_presenciales = null;
    /**
     * The cred_teodepare
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_teodepare = null;
    /**
     * The cred_pradepare
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cred_pradepare = null;
    /**
     * Constructor method for ClaseAsiDepto
     * @uses ClaseAsiDepto::setCodasi()
     * @uses ClaseAsiDepto::setNomasi()
     * @uses ClaseAsiDepto::setEnlaceasi()
     * @uses ClaseAsiDepto::setCodest()
     * @uses ClaseAsiDepto::setNomest()
     * @uses ClaseAsiDepto::setCred_teoasi()
     * @uses ClaseAsiDepto::setCred_prasi()
     * @uses ClaseAsiDepto::setCred_asignatura()
     * @uses ClaseAsiDepto::setCred_no_presenciales()
     * @uses ClaseAsiDepto::setCred_teodepare()
     * @uses ClaseAsiDepto::setCred_pradepare()
     * @param string $codasi
     * @param string $nomasi
     * @param string $enlaceasi
     * @param string $codest
     * @param string $nomest
     * @param string $cred_teoasi
     * @param string $cred_prasi
     * @param string $cred_asignatura
     * @param string $cred_no_presenciales
     * @param string $cred_teodepare
     * @param string $cred_pradepare
     */
    public function __construct(?string $codasi = null, ?string $nomasi = null, ?string $enlaceasi = null, ?string $codest = null, ?string $nomest = null, ?string $cred_teoasi = null, ?string $cred_prasi = null, ?string $cred_asignatura = null, ?string $cred_no_presenciales = null, ?string $cred_teodepare = null, ?string $cred_pradepare = null)
    {
        $this
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setEnlaceasi($enlaceasi)
            ->setCodest($codest)
            ->setNomest($nomest)
            ->setCred_teoasi($cred_teoasi)
            ->setCred_prasi($cred_prasi)
            ->setCred_asignatura($cred_asignatura)
            ->setCred_no_presenciales($cred_no_presenciales)
            ->setCred_teodepare($cred_teodepare)
            ->setCred_pradepare($cred_pradepare);
    }
    /**
     * Get codasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodasi(): ?string
    {
        return $this->codasi ?? null;
    }
    /**
     * Set codasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codasi
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCodasi(?string $codasi = null): self
    {
        // validation for constraint: string
        if (!is_null($codasi) && !is_string($codasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codasi, true), gettype($codasi)), __LINE__);
        }
        if (is_null($codasi) || (is_array($codasi) && empty($codasi))) {
            unset($this->codasi);
        } else {
            $this->codasi = $codasi;
        }
        
        return $this;
    }
    /**
     * Get nomasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomasi(): ?string
    {
        return $this->nomasi ?? null;
    }
    /**
     * Set nomasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomasi
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setNomasi(?string $nomasi = null): self
    {
        // validation for constraint: string
        if (!is_null($nomasi) && !is_string($nomasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomasi, true), gettype($nomasi)), __LINE__);
        }
        if (is_null($nomasi) || (is_array($nomasi) && empty($nomasi))) {
            unset($this->nomasi);
        } else {
            $this->nomasi = $nomasi;
        }
        
        return $this;
    }
    /**
     * Get enlaceasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getEnlaceasi(): ?string
    {
        return $this->enlaceasi ?? null;
    }
    /**
     * Set enlaceasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $enlaceasi
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setEnlaceasi(?string $enlaceasi = null): self
    {
        // validation for constraint: string
        if (!is_null($enlaceasi) && !is_string($enlaceasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($enlaceasi, true), gettype($enlaceasi)), __LINE__);
        }
        if (is_null($enlaceasi) || (is_array($enlaceasi) && empty($enlaceasi))) {
            unset($this->enlaceasi);
        } else {
            $this->enlaceasi = $enlaceasi;
        }
        
        return $this;
    }
    /**
     * Get codest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodest(): ?string
    {
        return $this->codest ?? null;
    }
    /**
     * Set codest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codest
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCodest(?string $codest = null): self
    {
        // validation for constraint: string
        if (!is_null($codest) && !is_string($codest)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codest, true), gettype($codest)), __LINE__);
        }
        if (is_null($codest) || (is_array($codest) && empty($codest))) {
            unset($this->codest);
        } else {
            $this->codest = $codest;
        }
        
        return $this;
    }
    /**
     * Get nomest value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomest(): ?string
    {
        return $this->nomest ?? null;
    }
    /**
     * Set nomest value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomest
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setNomest(?string $nomest = null): self
    {
        // validation for constraint: string
        if (!is_null($nomest) && !is_string($nomest)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomest, true), gettype($nomest)), __LINE__);
        }
        if (is_null($nomest) || (is_array($nomest) && empty($nomest))) {
            unset($this->nomest);
        } else {
            $this->nomest = $nomest;
        }
        
        return $this;
    }
    /**
     * Get cred_teoasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_teoasi(): ?string
    {
        return $this->cred_teoasi ?? null;
    }
    /**
     * Set cred_teoasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_teoasi
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_teoasi(?string $cred_teoasi = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_teoasi) && !is_string($cred_teoasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_teoasi, true), gettype($cred_teoasi)), __LINE__);
        }
        if (is_null($cred_teoasi) || (is_array($cred_teoasi) && empty($cred_teoasi))) {
            unset($this->cred_teoasi);
        } else {
            $this->cred_teoasi = $cred_teoasi;
        }
        
        return $this;
    }
    /**
     * Get cred_prasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_prasi(): ?string
    {
        return $this->cred_prasi ?? null;
    }
    /**
     * Set cred_prasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_prasi
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_prasi(?string $cred_prasi = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_prasi) && !is_string($cred_prasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_prasi, true), gettype($cred_prasi)), __LINE__);
        }
        if (is_null($cred_prasi) || (is_array($cred_prasi) && empty($cred_prasi))) {
            unset($this->cred_prasi);
        } else {
            $this->cred_prasi = $cred_prasi;
        }
        
        return $this;
    }
    /**
     * Get cred_asignatura value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_asignatura(): ?string
    {
        return $this->cred_asignatura ?? null;
    }
    /**
     * Set cred_asignatura value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_asignatura
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_asignatura(?string $cred_asignatura = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_asignatura) && !is_string($cred_asignatura)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_asignatura, true), gettype($cred_asignatura)), __LINE__);
        }
        if (is_null($cred_asignatura) || (is_array($cred_asignatura) && empty($cred_asignatura))) {
            unset($this->cred_asignatura);
        } else {
            $this->cred_asignatura = $cred_asignatura;
        }
        
        return $this;
    }
    /**
     * Get cred_no_presenciales value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_no_presenciales(): ?string
    {
        return $this->cred_no_presenciales ?? null;
    }
    /**
     * Set cred_no_presenciales value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_no_presenciales
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_no_presenciales(?string $cred_no_presenciales = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_no_presenciales) && !is_string($cred_no_presenciales)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_no_presenciales, true), gettype($cred_no_presenciales)), __LINE__);
        }
        if (is_null($cred_no_presenciales) || (is_array($cred_no_presenciales) && empty($cred_no_presenciales))) {
            unset($this->cred_no_presenciales);
        } else {
            $this->cred_no_presenciales = $cred_no_presenciales;
        }
        
        return $this;
    }
    /**
     * Get cred_teodepare value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_teodepare(): ?string
    {
        return $this->cred_teodepare ?? null;
    }
    /**
     * Set cred_teodepare value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_teodepare
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_teodepare(?string $cred_teodepare = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_teodepare) && !is_string($cred_teodepare)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_teodepare, true), gettype($cred_teodepare)), __LINE__);
        }
        if (is_null($cred_teodepare) || (is_array($cred_teodepare) && empty($cred_teodepare))) {
            unset($this->cred_teodepare);
        } else {
            $this->cred_teodepare = $cred_teodepare;
        }
        
        return $this;
    }
    /**
     * Get cred_pradepare value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCred_pradepare(): ?string
    {
        return $this->cred_pradepare ?? null;
    }
    /**
     * Set cred_pradepare value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cred_pradepare
     * @return \Clases\UA\StructType\ClaseAsiDepto
     */
    public function setCred_pradepare(?string $cred_pradepare = null): self
    {
        // validation for constraint: string
        if (!is_null($cred_pradepare) && !is_string($cred_pradepare)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cred_pradepare, true), gettype($cred_pradepare)), __LINE__);
        }
        if (is_null($cred_pradepare) || (is_array($cred_pradepare) && empty($cred_pradepare))) {
            unset($this->cred_pradepare);
        } else {
            $this->cred_pradepare = $cred_pradepare;
        }
        
        return $this;
    }
}
