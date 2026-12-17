<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseAsiPlan StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseAsiPlan extends AbstractStructBase
{
    /**
     * The codest
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codest = null;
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
     * The tipo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tipo = null;
    /**
     * The ciclo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ciclo = null;
    /**
     * The curso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $curso = null;
    /**
     * The desccurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desccurso = null;
    /**
     * The ofertada
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ofertada = null;
    /**
     * The docencia
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $docencia = null;
    /**
     * The complform
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $complform = null;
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
     * The crdtsects
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $crdtsects = null;
    /**
     * The duracion
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $duracion = null;
    /**
     * The tfg
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tfg = null;
    /**
     * The estadoasi
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $estadoasi = null;
    /**
     * Constructor method for ClaseAsiPlan
     * @uses ClaseAsiPlan::setCodest()
     * @uses ClaseAsiPlan::setCaca()
     * @uses ClaseAsiPlan::setCodasi()
     * @uses ClaseAsiPlan::setNomasi()
     * @uses ClaseAsiPlan::setNomasicorto()
     * @uses ClaseAsiPlan::setTipo()
     * @uses ClaseAsiPlan::setCiclo()
     * @uses ClaseAsiPlan::setCurso()
     * @uses ClaseAsiPlan::setDesccurso()
     * @uses ClaseAsiPlan::setOfertada()
     * @uses ClaseAsiPlan::setDocencia()
     * @uses ClaseAsiPlan::setComplform()
     * @uses ClaseAsiPlan::setCrdtsteo()
     * @uses ClaseAsiPlan::setCrdtspra()
     * @uses ClaseAsiPlan::setCrdtsects()
     * @uses ClaseAsiPlan::setDuracion()
     * @uses ClaseAsiPlan::setTfg()
     * @uses ClaseAsiPlan::setEstadoasi()
     * @param string $codest
     * @param string $caca
     * @param string $codasi
     * @param string $nomasi
     * @param string $nomasicorto
     * @param string $tipo
     * @param string $ciclo
     * @param string $curso
     * @param string $desccurso
     * @param string $ofertada
     * @param string $docencia
     * @param string $complform
     * @param string $crdtsteo
     * @param string $crdtspra
     * @param string $crdtsects
     * @param string $duracion
     * @param string $tfg
     * @param string $estadoasi
     */
    public function __construct(?string $codest = null, ?string $caca = null, ?string $codasi = null, ?string $nomasi = null, ?string $nomasicorto = null, ?string $tipo = null, ?string $ciclo = null, ?string $curso = null, ?string $desccurso = null, ?string $ofertada = null, ?string $docencia = null, ?string $complform = null, ?string $crdtsteo = null, ?string $crdtspra = null, ?string $crdtsects = null, ?string $duracion = null, ?string $tfg = null, ?string $estadoasi = null)
    {
        $this
            ->setCodest($codest)
            ->setCaca($caca)
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setNomasicorto($nomasicorto)
            ->setTipo($tipo)
            ->setCiclo($ciclo)
            ->setCurso($curso)
            ->setDesccurso($desccurso)
            ->setOfertada($ofertada)
            ->setDocencia($docencia)
            ->setComplform($complform)
            ->setCrdtsteo($crdtsteo)
            ->setCrdtspra($crdtspra)
            ->setCrdtsects($crdtsects)
            ->setDuracion($duracion)
            ->setTfg($tfg)
            ->setEstadoasi($estadoasi);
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * Get ciclo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCiclo(): ?string
    {
        return $this->ciclo ?? null;
    }
    /**
     * Set ciclo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ciclo
     * @return \Clases\UA\StructType\ClaseAsiPlan
     */
    public function setCiclo(?string $ciclo = null): self
    {
        // validation for constraint: string
        if (!is_null($ciclo) && !is_string($ciclo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ciclo, true), gettype($ciclo)), __LINE__);
        }
        if (is_null($ciclo) || (is_array($ciclo) && empty($ciclo))) {
            unset($this->ciclo);
        } else {
            $this->ciclo = $ciclo;
        }
        
        return $this;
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * Get ofertada value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getOfertada(): ?string
    {
        return $this->ofertada ?? null;
    }
    /**
     * Set ofertada value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ofertada
     * @return \Clases\UA\StructType\ClaseAsiPlan
     */
    public function setOfertada(?string $ofertada = null): self
    {
        // validation for constraint: string
        if (!is_null($ofertada) && !is_string($ofertada)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ofertada, true), gettype($ofertada)), __LINE__);
        }
        if (is_null($ofertada) || (is_array($ofertada) && empty($ofertada))) {
            unset($this->ofertada);
        } else {
            $this->ofertada = $ofertada;
        }
        
        return $this;
    }
    /**
     * Get docencia value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDocencia(): ?string
    {
        return $this->docencia ?? null;
    }
    /**
     * Set docencia value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $docencia
     * @return \Clases\UA\StructType\ClaseAsiPlan
     */
    public function setDocencia(?string $docencia = null): self
    {
        // validation for constraint: string
        if (!is_null($docencia) && !is_string($docencia)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($docencia, true), gettype($docencia)), __LINE__);
        }
        if (is_null($docencia) || (is_array($docencia) && empty($docencia))) {
            unset($this->docencia);
        } else {
            $this->docencia = $docencia;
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * Get crdtsects value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCrdtsects(): ?string
    {
        return $this->crdtsects ?? null;
    }
    /**
     * Set crdtsects value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $crdtsects
     * @return \Clases\UA\StructType\ClaseAsiPlan
     */
    public function setCrdtsects(?string $crdtsects = null): self
    {
        // validation for constraint: string
        if (!is_null($crdtsects) && !is_string($crdtsects)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($crdtsects, true), gettype($crdtsects)), __LINE__);
        }
        if (is_null($crdtsects) || (is_array($crdtsects) && empty($crdtsects))) {
            unset($this->crdtsects);
        } else {
            $this->crdtsects = $crdtsects;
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * @return \Clases\UA\StructType\ClaseAsiPlan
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
     * Get estadoasi value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getEstadoasi(): ?string
    {
        return $this->estadoasi ?? null;
    }
    /**
     * Set estadoasi value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $estadoasi
     * @return \Clases\UA\StructType\ClaseAsiPlan
     */
    public function setEstadoasi(?string $estadoasi = null): self
    {
        // validation for constraint: string
        if (!is_null($estadoasi) && !is_string($estadoasi)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($estadoasi, true), gettype($estadoasi)), __LINE__);
        }
        if (is_null($estadoasi) || (is_array($estadoasi) && empty($estadoasi))) {
            unset($this->estadoasi);
        } else {
            $this->estadoasi = $estadoasi;
        }
        
        return $this;
    }
}
