<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseFechaExamenesAsi StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseFechaExamenesAsi extends AbstractStructBase
{
    /**
     * The id
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $id = null;
    /**
     * The fecha
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $fecha = null;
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
     * The codgrp
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codgrp = null;
    /**
     * The codconv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codconv = null;
    /**
     * The conv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $conv = null;
    /**
     * The observaciones
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $observaciones = null;
    /**
     * The codest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codest = null;
    /**
     * The numcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $numcurso = null;
    /**
     * The desccurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desccurso = null;
    /**
     * The complform
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $complform = null;
    /**
     * The fechareal
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $fechareal = null;
    /**
     * The horaini
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $horaini = null;
    /**
     * The horafin
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $horafin = null;
    /**
     * The aula
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $aula = null;
    /**
     * The aulasig
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $aulasig = null;
    /**
     * The descaula
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descaula = null;
    /**
     * The dia
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $dia = null;
    /**
     * The orden
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $orden = null;
    /**
     * Constructor method for ClaseFechaExamenesAsi
     * @uses ClaseFechaExamenesAsi::setId()
     * @uses ClaseFechaExamenesAsi::setFecha()
     * @uses ClaseFechaExamenesAsi::setCodasi()
     * @uses ClaseFechaExamenesAsi::setNomasi()
     * @uses ClaseFechaExamenesAsi::setCodgrp()
     * @uses ClaseFechaExamenesAsi::setCodconv()
     * @uses ClaseFechaExamenesAsi::setConv()
     * @uses ClaseFechaExamenesAsi::setObservaciones()
     * @uses ClaseFechaExamenesAsi::setCodest()
     * @uses ClaseFechaExamenesAsi::setNumcurso()
     * @uses ClaseFechaExamenesAsi::setDesccurso()
     * @uses ClaseFechaExamenesAsi::setComplform()
     * @uses ClaseFechaExamenesAsi::setFechareal()
     * @uses ClaseFechaExamenesAsi::setHoraini()
     * @uses ClaseFechaExamenesAsi::setHorafin()
     * @uses ClaseFechaExamenesAsi::setAula()
     * @uses ClaseFechaExamenesAsi::setAulasig()
     * @uses ClaseFechaExamenesAsi::setDescaula()
     * @uses ClaseFechaExamenesAsi::setDia()
     * @uses ClaseFechaExamenesAsi::setOrden()
     * @param string $id
     * @param string $fecha
     * @param string $codasi
     * @param string $nomasi
     * @param string $codgrp
     * @param string $codconv
     * @param string $conv
     * @param string $observaciones
     * @param string $codest
     * @param string $numcurso
     * @param string $desccurso
     * @param string $complform
     * @param string $fechareal
     * @param string $horaini
     * @param string $horafin
     * @param string $aula
     * @param string $aulasig
     * @param string $descaula
     * @param string $dia
     * @param string $orden
     */
    public function __construct(?string $id = null, ?string $fecha = null, ?string $codasi = null, ?string $nomasi = null, ?string $codgrp = null, ?string $codconv = null, ?string $conv = null, ?string $observaciones = null, ?string $codest = null, ?string $numcurso = null, ?string $desccurso = null, ?string $complform = null, ?string $fechareal = null, ?string $horaini = null, ?string $horafin = null, ?string $aula = null, ?string $aulasig = null, ?string $descaula = null, ?string $dia = null, ?string $orden = null)
    {
        $this
            ->setId($id)
            ->setFecha($fecha)
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setCodgrp($codgrp)
            ->setCodconv($codconv)
            ->setConv($conv)
            ->setObservaciones($observaciones)
            ->setCodest($codest)
            ->setNumcurso($numcurso)
            ->setDesccurso($desccurso)
            ->setComplform($complform)
            ->setFechareal($fechareal)
            ->setHoraini($horaini)
            ->setHorafin($horafin)
            ->setAula($aula)
            ->setAulasig($aulasig)
            ->setDescaula($descaula)
            ->setDia($dia)
            ->setOrden($orden);
    }
    /**
     * Get id value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * Set id value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $id
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setId(?string $id = null): self
    {
        // validation for constraint: string
        if (!is_null($id) && !is_string($id)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($id, true), gettype($id)), __LINE__);
        }
        if (is_null($id) || (is_array($id) && empty($id))) {
            unset($this->id);
        } else {
            $this->id = $id;
        }
        
        return $this;
    }
    /**
     * Get fecha value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFecha(): ?string
    {
        return $this->fecha ?? null;
    }
    /**
     * Set fecha value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $fecha
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setFecha(?string $fecha = null): self
    {
        // validation for constraint: string
        if (!is_null($fecha) && !is_string($fecha)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($fecha, true), gettype($fecha)), __LINE__);
        }
        if (is_null($fecha) || (is_array($fecha) && empty($fecha))) {
            unset($this->fecha);
        } else {
            $this->fecha = $fecha;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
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
     * Get codgrp value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodgrp(): ?string
    {
        return $this->codgrp ?? null;
    }
    /**
     * Set codgrp value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codgrp
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setCodgrp(?string $codgrp = null): self
    {
        // validation for constraint: string
        if (!is_null($codgrp) && !is_string($codgrp)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codgrp, true), gettype($codgrp)), __LINE__);
        }
        if (is_null($codgrp) || (is_array($codgrp) && empty($codgrp))) {
            unset($this->codgrp);
        } else {
            $this->codgrp = $codgrp;
        }
        
        return $this;
    }
    /**
     * Get codconv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodconv(): ?string
    {
        return $this->codconv ?? null;
    }
    /**
     * Set codconv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codconv
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setCodconv(?string $codconv = null): self
    {
        // validation for constraint: string
        if (!is_null($codconv) && !is_string($codconv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codconv, true), gettype($codconv)), __LINE__);
        }
        if (is_null($codconv) || (is_array($codconv) && empty($codconv))) {
            unset($this->codconv);
        } else {
            $this->codconv = $codconv;
        }
        
        return $this;
    }
    /**
     * Get conv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getConv(): ?string
    {
        return $this->conv ?? null;
    }
    /**
     * Set conv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $conv
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setConv(?string $conv = null): self
    {
        // validation for constraint: string
        if (!is_null($conv) && !is_string($conv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($conv, true), gettype($conv)), __LINE__);
        }
        if (is_null($conv) || (is_array($conv) && empty($conv))) {
            unset($this->conv);
        } else {
            $this->conv = $conv;
        }
        
        return $this;
    }
    /**
     * Get observaciones value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getObservaciones(): ?string
    {
        return $this->observaciones ?? null;
    }
    /**
     * Set observaciones value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $observaciones
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setObservaciones(?string $observaciones = null): self
    {
        // validation for constraint: string
        if (!is_null($observaciones) && !is_string($observaciones)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($observaciones, true), gettype($observaciones)), __LINE__);
        }
        if (is_null($observaciones) || (is_array($observaciones) && empty($observaciones))) {
            unset($this->observaciones);
        } else {
            $this->observaciones = $observaciones;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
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
     * Get numcurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNumcurso(): ?string
    {
        return $this->numcurso ?? null;
    }
    /**
     * Set numcurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $numcurso
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setNumcurso(?string $numcurso = null): self
    {
        // validation for constraint: string
        if (!is_null($numcurso) && !is_string($numcurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($numcurso, true), gettype($numcurso)), __LINE__);
        }
        if (is_null($numcurso) || (is_array($numcurso) && empty($numcurso))) {
            unset($this->numcurso);
        } else {
            $this->numcurso = $numcurso;
        }
        
        return $this;
    }
    /**
     * Get desccurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesccurso(): ?string
    {
        return $this->desccurso ?? null;
    }
    /**
     * Set desccurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desccurso
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setDesccurso(?string $desccurso = null): self
    {
        // validation for constraint: string
        if (!is_null($desccurso) && !is_string($desccurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desccurso, true), gettype($desccurso)), __LINE__);
        }
        if (is_null($desccurso) || (is_array($desccurso) && empty($desccurso))) {
            unset($this->desccurso);
        } else {
            $this->desccurso = $desccurso;
        }
        
        return $this;
    }
    /**
     * Get complform value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getComplform(): ?string
    {
        return $this->complform ?? null;
    }
    /**
     * Set complform value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $complform
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setComplform(?string $complform = null): self
    {
        // validation for constraint: string
        if (!is_null($complform) && !is_string($complform)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($complform, true), gettype($complform)), __LINE__);
        }
        if (is_null($complform) || (is_array($complform) && empty($complform))) {
            unset($this->complform);
        } else {
            $this->complform = $complform;
        }
        
        return $this;
    }
    /**
     * Get fechareal value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFechareal(): ?string
    {
        return $this->fechareal ?? null;
    }
    /**
     * Set fechareal value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $fechareal
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setFechareal(?string $fechareal = null): self
    {
        // validation for constraint: string
        if (!is_null($fechareal) && !is_string($fechareal)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($fechareal, true), gettype($fechareal)), __LINE__);
        }
        if (is_null($fechareal) || (is_array($fechareal) && empty($fechareal))) {
            unset($this->fechareal);
        } else {
            $this->fechareal = $fechareal;
        }
        
        return $this;
    }
    /**
     * Get horaini value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getHoraini(): ?string
    {
        return $this->horaini ?? null;
    }
    /**
     * Set horaini value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $horaini
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setHoraini(?string $horaini = null): self
    {
        // validation for constraint: string
        if (!is_null($horaini) && !is_string($horaini)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($horaini, true), gettype($horaini)), __LINE__);
        }
        if (is_null($horaini) || (is_array($horaini) && empty($horaini))) {
            unset($this->horaini);
        } else {
            $this->horaini = $horaini;
        }
        
        return $this;
    }
    /**
     * Get horafin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getHorafin(): ?string
    {
        return $this->horafin ?? null;
    }
    /**
     * Set horafin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $horafin
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setHorafin(?string $horafin = null): self
    {
        // validation for constraint: string
        if (!is_null($horafin) && !is_string($horafin)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($horafin, true), gettype($horafin)), __LINE__);
        }
        if (is_null($horafin) || (is_array($horafin) && empty($horafin))) {
            unset($this->horafin);
        } else {
            $this->horafin = $horafin;
        }
        
        return $this;
    }
    /**
     * Get aula value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAula(): ?string
    {
        return $this->aula ?? null;
    }
    /**
     * Set aula value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $aula
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setAula(?string $aula = null): self
    {
        // validation for constraint: string
        if (!is_null($aula) && !is_string($aula)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($aula, true), gettype($aula)), __LINE__);
        }
        if (is_null($aula) || (is_array($aula) && empty($aula))) {
            unset($this->aula);
        } else {
            $this->aula = $aula;
        }
        
        return $this;
    }
    /**
     * Get aulasig value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAulasig(): ?string
    {
        return $this->aulasig ?? null;
    }
    /**
     * Set aulasig value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $aulasig
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setAulasig(?string $aulasig = null): self
    {
        // validation for constraint: string
        if (!is_null($aulasig) && !is_string($aulasig)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($aulasig, true), gettype($aulasig)), __LINE__);
        }
        if (is_null($aulasig) || (is_array($aulasig) && empty($aulasig))) {
            unset($this->aulasig);
        } else {
            $this->aulasig = $aulasig;
        }
        
        return $this;
    }
    /**
     * Get descaula value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescaula(): ?string
    {
        return $this->descaula ?? null;
    }
    /**
     * Set descaula value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descaula
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setDescaula(?string $descaula = null): self
    {
        // validation for constraint: string
        if (!is_null($descaula) && !is_string($descaula)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descaula, true), gettype($descaula)), __LINE__);
        }
        if (is_null($descaula) || (is_array($descaula) && empty($descaula))) {
            unset($this->descaula);
        } else {
            $this->descaula = $descaula;
        }
        
        return $this;
    }
    /**
     * Get dia value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDia(): ?string
    {
        return $this->dia ?? null;
    }
    /**
     * Set dia value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $dia
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setDia(?string $dia = null): self
    {
        // validation for constraint: string
        if (!is_null($dia) && !is_string($dia)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($dia, true), gettype($dia)), __LINE__);
        }
        if (is_null($dia) || (is_array($dia) && empty($dia))) {
            unset($this->dia);
        } else {
            $this->dia = $dia;
        }
        
        return $this;
    }
    /**
     * Get orden value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getOrden(): ?string
    {
        return $this->orden ?? null;
    }
    /**
     * Set orden value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $orden
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsi
     */
    public function setOrden(?string $orden = null): self
    {
        // validation for constraint: string
        if (!is_null($orden) && !is_string($orden)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($orden, true), gettype($orden)), __LINE__);
        }
        if (is_null($orden) || (is_array($orden) && empty($orden))) {
            unset($this->orden);
        } else {
            $this->orden = $orden;
        }
        
        return $this;
    }
}
