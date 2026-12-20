<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsfechaexamenesasinue StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsfechaexamenesasinue extends AbstractStructBase
{
    /**
     * The plengua
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $plengua = null;
    /**
     * The pcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcurso = null;
    /**
     * The pcodasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodasi = null;
    /**
     * The pcodconv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcodconv = null;
    /**
     * The porden
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $porden = null;
    /**
     * Constructor method for wsfechaexamenesasinue
     * @uses Wsfechaexamenesasinue::setPlengua()
     * @uses Wsfechaexamenesasinue::setPcurso()
     * @uses Wsfechaexamenesasinue::setPcodasi()
     * @uses Wsfechaexamenesasinue::setPcodconv()
     * @uses Wsfechaexamenesasinue::setPorden()
     * @param string $plengua
     * @param string $pcurso
     * @param string $pcodasi
     * @param string $pcodconv
     * @param string $porden
     */
    public function __construct(?string $plengua = null, ?string $pcurso = null, ?string $pcodasi = null, ?string $pcodconv = null, ?string $porden = null)
    {
        $this
            ->setPlengua($plengua)
            ->setPcurso($pcurso)
            ->setPcodasi($pcodasi)
            ->setPcodconv($pcodconv)
            ->setPorden($porden);
    }
    /**
     * Get plengua value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPlengua(): ?string
    {
        return $this->plengua ?? null;
    }
    /**
     * Set plengua value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $plengua
     * @return \Clases\UA\StructType\Wsfechaexamenesasinue
     */
    public function setPlengua(?string $plengua = null): self
    {
        // validation for constraint: string
        if (!is_null($plengua) && !is_string($plengua)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($plengua, true), gettype($plengua)), __LINE__);
        }
        if (is_null($plengua) || (is_array($plengua) && empty($plengua))) {
            unset($this->plengua);
        } else {
            $this->plengua = $plengua;
        }
        
        return $this;
    }
    /**
     * Get pcurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcurso(): ?string
    {
        return $this->pcurso ?? null;
    }
    /**
     * Set pcurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcurso
     * @return \Clases\UA\StructType\Wsfechaexamenesasinue
     */
    public function setPcurso(?string $pcurso = null): self
    {
        // validation for constraint: string
        if (!is_null($pcurso) && !is_string($pcurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcurso, true), gettype($pcurso)), __LINE__);
        }
        if (is_null($pcurso) || (is_array($pcurso) && empty($pcurso))) {
            unset($this->pcurso);
        } else {
            $this->pcurso = $pcurso;
        }
        
        return $this;
    }
    /**
     * Get pcodasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodasi(): ?string
    {
        return $this->pcodasi ?? null;
    }
    /**
     * Set pcodasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodasi
     * @return \Clases\UA\StructType\Wsfechaexamenesasinue
     */
    public function setPcodasi(?string $pcodasi = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodasi) && !is_string($pcodasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodasi, true), gettype($pcodasi)), __LINE__);
        }
        if (is_null($pcodasi) || (is_array($pcodasi) && empty($pcodasi))) {
            unset($this->pcodasi);
        } else {
            $this->pcodasi = $pcodasi;
        }
        
        return $this;
    }
    /**
     * Get pcodconv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcodconv(): ?string
    {
        return $this->pcodconv ?? null;
    }
    /**
     * Set pcodconv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcodconv
     * @return \Clases\UA\StructType\Wsfechaexamenesasinue
     */
    public function setPcodconv(?string $pcodconv = null): self
    {
        // validation for constraint: string
        if (!is_null($pcodconv) && !is_string($pcodconv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcodconv, true), gettype($pcodconv)), __LINE__);
        }
        if (is_null($pcodconv) || (is_array($pcodconv) && empty($pcodconv))) {
            unset($this->pcodconv);
        } else {
            $this->pcodconv = $pcodconv;
        }
        
        return $this;
    }
    /**
     * Get porden value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPorden(): ?string
    {
        return $this->porden ?? null;
    }
    /**
     * Set porden value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $porden
     * @return \Clases\UA\StructType\Wsfechaexamenesasinue
     */
    public function setPorden(?string $porden = null): self
    {
        // validation for constraint: string
        if (!is_null($porden) && !is_string($porden)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($porden, true), gettype($porden)), __LINE__);
        }
        if (is_null($porden) || (is_array($porden) && empty($porden))) {
            unset($this->porden);
        } else {
            $this->porden = $porden;
        }
        
        return $this;
    }
}
