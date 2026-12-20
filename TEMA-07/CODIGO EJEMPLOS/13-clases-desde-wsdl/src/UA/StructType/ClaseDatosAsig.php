<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseDatosAsig StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseDatosAsig extends AbstractStructBase
{
    /**
     * The caca
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $caca = null;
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
     * The nomasicorto
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomasicorto = null;
    /**
     * The crdtsteo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $crdtsteo = null;
    /**
     * The crdtspra
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $crdtspra = null;
    /**
     * The crdtects
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $crdtects = null;
    /**
     * The duracion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $duracion = null;
    /**
     * The duracion_codalf
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $duracion_codalf = null;
    /**
     * The tfg
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tfg = null;
    /**
     * The programa
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $programa = null;
    /**
     * Constructor method for ClaseDatosAsig
     * @uses ClaseDatosAsig::setCaca()
     * @uses ClaseDatosAsig::setCodasi()
     * @uses ClaseDatosAsig::setNomasi()
     * @uses ClaseDatosAsig::setNomasicorto()
     * @uses ClaseDatosAsig::setCrdtsteo()
     * @uses ClaseDatosAsig::setCrdtspra()
     * @uses ClaseDatosAsig::setCrdtects()
     * @uses ClaseDatosAsig::setDuracion()
     * @uses ClaseDatosAsig::setDuracion_codalf()
     * @uses ClaseDatosAsig::setTfg()
     * @uses ClaseDatosAsig::setPrograma()
     * @param string $caca
     * @param string $codasi
     * @param string $nomasi
     * @param string $nomasicorto
     * @param string $crdtsteo
     * @param string $crdtspra
     * @param string $crdtects
     * @param string $duracion
     * @param string $duracion_codalf
     * @param string $tfg
     * @param string $programa
     */
    public function __construct(?string $caca = null, ?string $codasi = null, ?string $nomasi = null, ?string $nomasicorto = null, ?string $crdtsteo = null, ?string $crdtspra = null, ?string $crdtects = null, ?string $duracion = null, ?string $duracion_codalf = null, ?string $tfg = null, ?string $programa = null)
    {
        $this
            ->setCaca($caca)
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setNomasicorto($nomasicorto)
            ->setCrdtsteo($crdtsteo)
            ->setCrdtspra($crdtspra)
            ->setCrdtects($crdtects)
            ->setDuracion($duracion)
            ->setDuracion_codalf($duracion_codalf)
            ->setTfg($tfg)
            ->setPrograma($programa);
    }
    /**
     * Get caca value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCaca(): ?string
    {
        return $this->caca ?? null;
    }
    /**
     * Set caca value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $caca
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setCaca(?string $caca = null): self
    {
        // validation for constraint: string
        if (!is_null($caca) && !is_string($caca)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($caca, true), gettype($caca)), __LINE__);
        }
        if (is_null($caca) || (is_array($caca) && empty($caca))) {
            unset($this->caca);
        } else {
            $this->caca = $caca;
        }
        
        return $this;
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
     * @return \Clases\UA\StructType\ClaseDatosAsig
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
     * @return \Clases\UA\StructType\ClaseDatosAsig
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
     * Get nomasicorto value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomasicorto(): ?string
    {
        return $this->nomasicorto ?? null;
    }
    /**
     * Set nomasicorto value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomasicorto
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setNomasicorto(?string $nomasicorto = null): self
    {
        // validation for constraint: string
        if (!is_null($nomasicorto) && !is_string($nomasicorto)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomasicorto, true), gettype($nomasicorto)), __LINE__);
        }
        if (is_null($nomasicorto) || (is_array($nomasicorto) && empty($nomasicorto))) {
            unset($this->nomasicorto);
        } else {
            $this->nomasicorto = $nomasicorto;
        }
        
        return $this;
    }
    /**
     * Get crdtsteo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCrdtsteo(): ?string
    {
        return $this->crdtsteo ?? null;
    }
    /**
     * Set crdtsteo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $crdtsteo
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setCrdtsteo(?string $crdtsteo = null): self
    {
        // validation for constraint: string
        if (!is_null($crdtsteo) && !is_string($crdtsteo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($crdtsteo, true), gettype($crdtsteo)), __LINE__);
        }
        if (is_null($crdtsteo) || (is_array($crdtsteo) && empty($crdtsteo))) {
            unset($this->crdtsteo);
        } else {
            $this->crdtsteo = $crdtsteo;
        }
        
        return $this;
    }
    /**
     * Get crdtspra value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCrdtspra(): ?string
    {
        return $this->crdtspra ?? null;
    }
    /**
     * Set crdtspra value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $crdtspra
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setCrdtspra(?string $crdtspra = null): self
    {
        // validation for constraint: string
        if (!is_null($crdtspra) && !is_string($crdtspra)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($crdtspra, true), gettype($crdtspra)), __LINE__);
        }
        if (is_null($crdtspra) || (is_array($crdtspra) && empty($crdtspra))) {
            unset($this->crdtspra);
        } else {
            $this->crdtspra = $crdtspra;
        }
        
        return $this;
    }
    /**
     * Get crdtects value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCrdtects(): ?string
    {
        return $this->crdtects ?? null;
    }
    /**
     * Set crdtects value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $crdtects
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setCrdtects(?string $crdtects = null): self
    {
        // validation for constraint: string
        if (!is_null($crdtects) && !is_string($crdtects)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($crdtects, true), gettype($crdtects)), __LINE__);
        }
        if (is_null($crdtects) || (is_array($crdtects) && empty($crdtects))) {
            unset($this->crdtects);
        } else {
            $this->crdtects = $crdtects;
        }
        
        return $this;
    }
    /**
     * Get duracion value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDuracion(): ?string
    {
        return $this->duracion ?? null;
    }
    /**
     * Set duracion value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $duracion
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setDuracion(?string $duracion = null): self
    {
        // validation for constraint: string
        if (!is_null($duracion) && !is_string($duracion)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($duracion, true), gettype($duracion)), __LINE__);
        }
        if (is_null($duracion) || (is_array($duracion) && empty($duracion))) {
            unset($this->duracion);
        } else {
            $this->duracion = $duracion;
        }
        
        return $this;
    }
    /**
     * Get duracion_codalf value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDuracion_codalf(): ?string
    {
        return $this->duracion_codalf ?? null;
    }
    /**
     * Set duracion_codalf value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $duracion_codalf
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setDuracion_codalf(?string $duracion_codalf = null): self
    {
        // validation for constraint: string
        if (!is_null($duracion_codalf) && !is_string($duracion_codalf)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($duracion_codalf, true), gettype($duracion_codalf)), __LINE__);
        }
        if (is_null($duracion_codalf) || (is_array($duracion_codalf) && empty($duracion_codalf))) {
            unset($this->duracion_codalf);
        } else {
            $this->duracion_codalf = $duracion_codalf;
        }
        
        return $this;
    }
    /**
     * Get tfg value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTfg(): ?string
    {
        return $this->tfg ?? null;
    }
    /**
     * Set tfg value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $tfg
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setTfg(?string $tfg = null): self
    {
        // validation for constraint: string
        if (!is_null($tfg) && !is_string($tfg)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tfg, true), gettype($tfg)), __LINE__);
        }
        if (is_null($tfg) || (is_array($tfg) && empty($tfg))) {
            unset($this->tfg);
        } else {
            $this->tfg = $tfg;
        }
        
        return $this;
    }
    /**
     * Get programa value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPrograma(): ?string
    {
        return $this->programa ?? null;
    }
    /**
     * Set programa value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $programa
     * @return \Clases\UA\StructType\ClaseDatosAsig
     */
    public function setPrograma(?string $programa = null): self
    {
        // validation for constraint: string
        if (!is_null($programa) && !is_string($programa)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($programa, true), gettype($programa)), __LINE__);
        }
        if (is_null($programa) || (is_array($programa) && empty($programa))) {
            unset($this->programa);
        } else {
            $this->programa = $programa;
        }
        
        return $this;
    }
}
