<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseFechaExamenesPlan StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseFechaExamenesPlan extends AbstractStructBase
{
    /**
     * The codexa
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codexa = null;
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
     * The idactiv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idactiv = null;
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
     * The idperiodo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idperiodo = null;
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
     * The tipo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tipo = null;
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
     * The diasemana
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $diasemana = null;
    /**
     * The abrdsm
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $abrdsm = null;
    /**
     * The dsm
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $dsm = null;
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
     * The campus
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $campus = null;
    /**
     * The edificio
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $edificio = null;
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
     * Constructor method for ClaseFechaExamenesPlan
     * @uses ClaseFechaExamenesPlan::setCodexa()
     * @uses ClaseFechaExamenesPlan::setFecha()
     * @uses ClaseFechaExamenesPlan::setCodasi()
     * @uses ClaseFechaExamenesPlan::setNomasi()
     * @uses ClaseFechaExamenesPlan::setIdactiv()
     * @uses ClaseFechaExamenesPlan::setCodgrp()
     * @uses ClaseFechaExamenesPlan::setCodconv()
     * @uses ClaseFechaExamenesPlan::setConv()
     * @uses ClaseFechaExamenesPlan::setIdperiodo()
     * @uses ClaseFechaExamenesPlan::setObservaciones()
     * @uses ClaseFechaExamenesPlan::setCodest()
     * @uses ClaseFechaExamenesPlan::setNumcurso()
     * @uses ClaseFechaExamenesPlan::setDesccurso()
     * @uses ClaseFechaExamenesPlan::setTipo()
     * @uses ClaseFechaExamenesPlan::setFechareal()
     * @uses ClaseFechaExamenesPlan::setHoraini()
     * @uses ClaseFechaExamenesPlan::setHorafin()
     * @uses ClaseFechaExamenesPlan::setDiasemana()
     * @uses ClaseFechaExamenesPlan::setAbrdsm()
     * @uses ClaseFechaExamenesPlan::setDsm()
     * @uses ClaseFechaExamenesPlan::setAula()
     * @uses ClaseFechaExamenesPlan::setAulasig()
     * @uses ClaseFechaExamenesPlan::setDescaula()
     * @uses ClaseFechaExamenesPlan::setCampus()
     * @uses ClaseFechaExamenesPlan::setEdificio()
     * @uses ClaseFechaExamenesPlan::setOrden()
     * @uses ClaseFechaExamenesPlan::setFlgaula()
     * @uses ClaseFechaExamenesPlan::setTurno()
     * @uses ClaseFechaExamenesPlan::setDuracion()
     * @uses ClaseFechaExamenesPlan::setCapacidad_aulas()
     * @uses ClaseFechaExamenesPlan::setObserva_ge()
     * @param string $codexa
     * @param string $fecha
     * @param string $codasi
     * @param string $nomasi
     * @param string $idactiv
     * @param string $codgrp
     * @param string $codconv
     * @param string $conv
     * @param string $idperiodo
     * @param string $observaciones
     * @param string $codest
     * @param string $numcurso
     * @param string $desccurso
     * @param string $tipo
     * @param string $fechareal
     * @param string $horaini
     * @param string $horafin
     * @param string $diasemana
     * @param string $abrdsm
     * @param string $dsm
     * @param string $aula
     * @param string $aulasig
     * @param string $descaula
     * @param string $campus
     * @param string $edificio
     * @param string $orden
     * @param string $flgaula
     * @param string $turno
     * @param string $duracion
     * @param string $capacidad_aulas
     * @param string $observa_ge
     */
    public function __construct(?string $codexa = null, ?string $fecha = null, ?string $codasi = null, ?string $nomasi = null, ?string $idactiv = null, ?string $codgrp = null, ?string $codconv = null, ?string $conv = null, ?string $idperiodo = null, ?string $observaciones = null, ?string $codest = null, ?string $numcurso = null, ?string $desccurso = null, ?string $tipo = null, ?string $fechareal = null, ?string $horaini = null, ?string $horafin = null, ?string $diasemana = null, ?string $abrdsm = null, ?string $dsm = null, ?string $aula = null, ?string $aulasig = null, ?string $descaula = null, ?string $campus = null, ?string $edificio = null, ?string $orden = null, ?string $flgaula = null, ?string $turno = null, ?string $duracion = null, ?string $capacidad_aulas = null, ?string $observa_ge = null)
    {
        $this
            ->setCodexa($codexa)
            ->setFecha($fecha)
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setIdactiv($idactiv)
            ->setCodgrp($codgrp)
            ->setCodconv($codconv)
            ->setConv($conv)
            ->setIdperiodo($idperiodo)
            ->setObservaciones($observaciones)
            ->setCodest($codest)
            ->setNumcurso($numcurso)
            ->setDesccurso($desccurso)
            ->setTipo($tipo)
            ->setFechareal($fechareal)
            ->setHoraini($horaini)
            ->setHorafin($horafin)
            ->setDiasemana($diasemana)
            ->setAbrdsm($abrdsm)
            ->setDsm($dsm)
            ->setAula($aula)
            ->setAulasig($aulasig)
            ->setDescaula($descaula)
            ->setCampus($campus)
            ->setEdificio($edificio)
            ->setOrden($orden)
            ->setFlgaula($flgaula)
            ->setTurno($turno)
            ->setDuracion($duracion)
            ->setCapacidad_aulas($capacidad_aulas)
            ->setObserva_ge($observa_ge);
    }
    /**
     * Get codexa value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodexa(): ?string
    {
        return $this->codexa ?? null;
    }
    /**
     * Set codexa value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codexa
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setCodexa(?string $codexa = null): self
    {
        // validation for constraint: string
        if (!is_null($codexa) && !is_string($codexa)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codexa, true), gettype($codexa)), __LINE__);
        }
        if (is_null($codexa) || (is_array($codexa) && empty($codexa))) {
            unset($this->codexa);
        } else {
            $this->codexa = $codexa;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * Get idactiv value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdactiv(): ?string
    {
        return $this->idactiv ?? null;
    }
    /**
     * Set idactiv value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idactiv
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setIdactiv(?string $idactiv = null): self
    {
        // validation for constraint: string
        if (!is_null($idactiv) && !is_string($idactiv)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idactiv, true), gettype($idactiv)), __LINE__);
        }
        if (is_null($idactiv) || (is_array($idactiv) && empty($idactiv))) {
            unset($this->idactiv);
        } else {
            $this->idactiv = $idactiv;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * Get idperiodo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdperiodo(): ?string
    {
        return $this->idperiodo ?? null;
    }
    /**
     * Set idperiodo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idperiodo
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setIdperiodo(?string $idperiodo = null): self
    {
        // validation for constraint: string
        if (!is_null($idperiodo) && !is_string($idperiodo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idperiodo, true), gettype($idperiodo)), __LINE__);
        }
        if (is_null($idperiodo) || (is_array($idperiodo) && empty($idperiodo))) {
            unset($this->idperiodo);
        } else {
            $this->idperiodo = $idperiodo;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * Get tipo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTipo(): ?string
    {
        return $this->tipo ?? null;
    }
    /**
     * Set tipo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $tipo
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setTipo(?string $tipo = null): self
    {
        // validation for constraint: string
        if (!is_null($tipo) && !is_string($tipo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tipo, true), gettype($tipo)), __LINE__);
        }
        if (is_null($tipo) || (is_array($tipo) && empty($tipo))) {
            unset($this->tipo);
        } else {
            $this->tipo = $tipo;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * Get diasemana value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDiasemana(): ?string
    {
        return $this->diasemana ?? null;
    }
    /**
     * Set diasemana value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $diasemana
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setDiasemana(?string $diasemana = null): self
    {
        // validation for constraint: string
        if (!is_null($diasemana) && !is_string($diasemana)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($diasemana, true), gettype($diasemana)), __LINE__);
        }
        if (is_null($diasemana) || (is_array($diasemana) && empty($diasemana))) {
            unset($this->diasemana);
        } else {
            $this->diasemana = $diasemana;
        }
        
        return $this;
    }
    /**
     * Get abrdsm value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAbrdsm(): ?string
    {
        return $this->abrdsm ?? null;
    }
    /**
     * Set abrdsm value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $abrdsm
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setAbrdsm(?string $abrdsm = null): self
    {
        // validation for constraint: string
        if (!is_null($abrdsm) && !is_string($abrdsm)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($abrdsm, true), gettype($abrdsm)), __LINE__);
        }
        if (is_null($abrdsm) || (is_array($abrdsm) && empty($abrdsm))) {
            unset($this->abrdsm);
        } else {
            $this->abrdsm = $abrdsm;
        }
        
        return $this;
    }
    /**
     * Get dsm value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDsm(): ?string
    {
        return $this->dsm ?? null;
    }
    /**
     * Set dsm value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $dsm
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setDsm(?string $dsm = null): self
    {
        // validation for constraint: string
        if (!is_null($dsm) && !is_string($dsm)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($dsm, true), gettype($dsm)), __LINE__);
        }
        if (is_null($dsm) || (is_array($dsm) && empty($dsm))) {
            unset($this->dsm);
        } else {
            $this->dsm = $dsm;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * Get campus value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCampus(): ?string
    {
        return $this->campus ?? null;
    }
    /**
     * Set campus value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $campus
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setCampus(?string $campus = null): self
    {
        // validation for constraint: string
        if (!is_null($campus) && !is_string($campus)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($campus, true), gettype($campus)), __LINE__);
        }
        if (is_null($campus) || (is_array($campus) && empty($campus))) {
            unset($this->campus);
        } else {
            $this->campus = $campus;
        }
        
        return $this;
    }
    /**
     * Get edificio value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getEdificio(): ?string
    {
        return $this->edificio ?? null;
    }
    /**
     * Set edificio value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $edificio
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
     */
    public function setEdificio(?string $edificio = null): self
    {
        // validation for constraint: string
        if (!is_null($edificio) && !is_string($edificio)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($edificio, true), gettype($edificio)), __LINE__);
        }
        if (is_null($edificio) || (is_array($edificio) && empty($edificio))) {
            unset($this->edificio);
        } else {
            $this->edificio = $edificio;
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
     * @return \Clases\UA\StructType\ClaseFechaExamenesPlan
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
