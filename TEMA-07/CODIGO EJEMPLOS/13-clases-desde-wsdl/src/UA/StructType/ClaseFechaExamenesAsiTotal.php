<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseFechaExamenesAsiTotal StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseFechaExamenesAsiTotal extends AbstractStructBase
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
     * The flgaula
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $flgaula = null;
    /**
     * The turno
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $turno = null;
    /**
     * The duracion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $duracion = null;
    /**
     * The capacidad_aulas
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $capacidad_aulas = null;
    /**
     * The observa_ge
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $observa_ge = null;
    /**
     * Constructor method for ClaseFechaExamenesAsiTotal
     * @uses ClaseFechaExamenesAsiTotal::setId()
     * @uses ClaseFechaExamenesAsiTotal::setFecha()
     * @uses ClaseFechaExamenesAsiTotal::setCodasi()
     * @uses ClaseFechaExamenesAsiTotal::setNomasi()
     * @uses ClaseFechaExamenesAsiTotal::setCodgrp()
     * @uses ClaseFechaExamenesAsiTotal::setCodconv()
     * @uses ClaseFechaExamenesAsiTotal::setConv()
     * @uses ClaseFechaExamenesAsiTotal::setObservaciones()
     * @uses ClaseFechaExamenesAsiTotal::setCodest()
     * @uses ClaseFechaExamenesAsiTotal::setNumcurso()
     * @uses ClaseFechaExamenesAsiTotal::setDesccurso()
     * @uses ClaseFechaExamenesAsiTotal::setComplform()
     * @uses ClaseFechaExamenesAsiTotal::setFechareal()
     * @uses ClaseFechaExamenesAsiTotal::setHoraini()
     * @uses ClaseFechaExamenesAsiTotal::setHorafin()
     * @uses ClaseFechaExamenesAsiTotal::setAula()
     * @uses ClaseFechaExamenesAsiTotal::setAulasig()
     * @uses ClaseFechaExamenesAsiTotal::setDescaula()
     * @uses ClaseFechaExamenesAsiTotal::setDia()
     * @uses ClaseFechaExamenesAsiTotal::setOrden()
     * @uses ClaseFechaExamenesAsiTotal::setFlgaula()
     * @uses ClaseFechaExamenesAsiTotal::setTurno()
     * @uses ClaseFechaExamenesAsiTotal::setDuracion()
     * @uses ClaseFechaExamenesAsiTotal::setCapacidad_aulas()
     * @uses ClaseFechaExamenesAsiTotal::setObserva_ge()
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
     * @param string $flgaula
     * @param string $turno
     * @param string $duracion
     * @param string $capacidad_aulas
     * @param string $observa_ge
     */
    public function __construct(?string $id = null, ?string $fecha = null, ?string $codasi = null, ?string $nomasi = null, ?string $codgrp = null, ?string $codconv = null, ?string $conv = null, ?string $observaciones = null, ?string $codest = null, ?string $numcurso = null, ?string $desccurso = null, ?string $complform = null, ?string $fechareal = null, ?string $horaini = null, ?string $horafin = null, ?string $aula = null, ?string $aulasig = null, ?string $descaula = null, ?string $dia = null, ?string $orden = null, ?string $flgaula = null, ?string $turno = null, ?string $duracion = null, ?string $capacidad_aulas = null, ?string $observa_ge = null)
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
            ->setOrden($orden)
            ->setFlgaula($flgaula)
            ->setTurno($turno)
            ->setDuracion($duracion)
            ->setCapacidad_aulas($capacidad_aulas)
            ->setObserva_ge($observa_ge);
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
    /**
     * Get flgaula value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFlgaula(): ?string
    {
        return $this->flgaula ?? null;
    }
    /**
     * Set flgaula value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $flgaula
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
     */
    public function setFlgaula(?string $flgaula = null): self
    {
        // validation for constraint: string
        if (!is_null($flgaula) && !is_string($flgaula)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($flgaula, true), gettype($flgaula)), __LINE__);
        }
        if (is_null($flgaula) || (is_array($flgaula) && empty($flgaula))) {
            unset($this->flgaula);
        } else {
            $this->flgaula = $flgaula;
        }
        
        return $this;
    }
    /**
     * Get turno value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTurno(): ?string
    {
        return $this->turno ?? null;
    }
    /**
     * Set turno value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $turno
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
     */
    public function setTurno(?string $turno = null): self
    {
        // validation for constraint: string
        if (!is_null($turno) && !is_string($turno)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($turno, true), gettype($turno)), __LINE__);
        }
        if (is_null($turno) || (is_array($turno) && empty($turno))) {
            unset($this->turno);
        } else {
            $this->turno = $turno;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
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
     * Get capacidad_aulas value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCapacidad_aulas(): ?string
    {
        return $this->capacidad_aulas ?? null;
    }
    /**
     * Set capacidad_aulas value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $capacidad_aulas
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
     */
    public function setCapacidad_aulas(?string $capacidad_aulas = null): self
    {
        // validation for constraint: string
        if (!is_null($capacidad_aulas) && !is_string($capacidad_aulas)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($capacidad_aulas, true), gettype($capacidad_aulas)), __LINE__);
        }
        if (is_null($capacidad_aulas) || (is_array($capacidad_aulas) && empty($capacidad_aulas))) {
            unset($this->capacidad_aulas);
        } else {
            $this->capacidad_aulas = $capacidad_aulas;
        }
        
        return $this;
    }
    /**
     * Get observa_ge value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getObserva_ge(): ?string
    {
        return $this->observa_ge ?? null;
    }
    /**
     * Set observa_ge value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $observa_ge
     * @return \Clases\UA\StructType\ClaseFechaExamenesAsiTotal
     */
    public function setObserva_ge(?string $observa_ge = null): self
    {
        // validation for constraint: string
        if (!is_null($observa_ge) && !is_string($observa_ge)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($observa_ge, true), gettype($observa_ge)), __LINE__);
        }
        if (is_null($observa_ge) || (is_array($observa_ge) && empty($observa_ge))) {
            unset($this->observa_ge);
        } else {
            $this->observa_ge = $observa_ge;
        }
        
        return $this;
    }
}
