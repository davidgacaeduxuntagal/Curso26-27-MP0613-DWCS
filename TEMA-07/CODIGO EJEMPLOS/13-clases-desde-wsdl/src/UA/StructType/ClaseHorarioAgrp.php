<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseHorarioAgrp StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseHorarioAgrp extends AbstractStructBase
{
    /**
     * The idagrupa
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idagrupa = null;
    /**
     * The descagr
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descagr = null;
    /**
     * The codgrp
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codgrp = null;
    /**
     * The nomgrp
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomgrp = null;
    /**
     * The aula
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $aula = null;
    /**
     * The descaula
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $descaula = null;
    /**
     * The dni
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $dni = null;
    /**
     * The nombre
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nombre = null;
    /**
     * The apellido1
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $apellido1 = null;
    /**
     * The apellido2
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $apellido2 = null;
    /**
     * The idplaza
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idplaza = null;
    /**
     * The nomplaz
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomplaz = null;
    /**
     * The fechainicio
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $fechainicio = null;
    /**
     * The fechafin
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $fechafin = null;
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
     * The idactiv
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idactiv = null;
    /**
     * The nomact
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomact = null;
    /**
     * The teopra
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $teopra = null;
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
     * The dia
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $dia = null;
    /**
     * The diasem
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $diasem = null;
    /**
     * The edificio
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $edificio = null;
    /**
     * The aulasig
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $aulasig = null;
    /**
     * Constructor method for ClaseHorarioAgrp
     * @uses ClaseHorarioAgrp::setIdagrupa()
     * @uses ClaseHorarioAgrp::setDescagr()
     * @uses ClaseHorarioAgrp::setCodgrp()
     * @uses ClaseHorarioAgrp::setNomgrp()
     * @uses ClaseHorarioAgrp::setAula()
     * @uses ClaseHorarioAgrp::setDescaula()
     * @uses ClaseHorarioAgrp::setDni()
     * @uses ClaseHorarioAgrp::setNombre()
     * @uses ClaseHorarioAgrp::setApellido1()
     * @uses ClaseHorarioAgrp::setApellido2()
     * @uses ClaseHorarioAgrp::setIdplaza()
     * @uses ClaseHorarioAgrp::setNomplaz()
     * @uses ClaseHorarioAgrp::setFechainicio()
     * @uses ClaseHorarioAgrp::setFechafin()
     * @uses ClaseHorarioAgrp::setHoraini()
     * @uses ClaseHorarioAgrp::setHorafin()
     * @uses ClaseHorarioAgrp::setIdactiv()
     * @uses ClaseHorarioAgrp::setNomact()
     * @uses ClaseHorarioAgrp::setTeopra()
     * @uses ClaseHorarioAgrp::setCodasi()
     * @uses ClaseHorarioAgrp::setNomasi()
     * @uses ClaseHorarioAgrp::setDia()
     * @uses ClaseHorarioAgrp::setDiasem()
     * @uses ClaseHorarioAgrp::setEdificio()
     * @uses ClaseHorarioAgrp::setAulasig()
     * @param string $idagrupa
     * @param string $descagr
     * @param string $codgrp
     * @param string $nomgrp
     * @param string $aula
     * @param string $descaula
     * @param string $dni
     * @param string $nombre
     * @param string $apellido1
     * @param string $apellido2
     * @param string $idplaza
     * @param string $nomplaz
     * @param string $fechainicio
     * @param string $fechafin
     * @param string $horaini
     * @param string $horafin
     * @param string $idactiv
     * @param string $nomact
     * @param string $teopra
     * @param string $codasi
     * @param string $nomasi
     * @param string $dia
     * @param string $diasem
     * @param string $edificio
     * @param string $aulasig
     */
    public function __construct(?string $idagrupa = null, ?string $descagr = null, ?string $codgrp = null, ?string $nomgrp = null, ?string $aula = null, ?string $descaula = null, ?string $dni = null, ?string $nombre = null, ?string $apellido1 = null, ?string $apellido2 = null, ?string $idplaza = null, ?string $nomplaz = null, ?string $fechainicio = null, ?string $fechafin = null, ?string $horaini = null, ?string $horafin = null, ?string $idactiv = null, ?string $nomact = null, ?string $teopra = null, ?string $codasi = null, ?string $nomasi = null, ?string $dia = null, ?string $diasem = null, ?string $edificio = null, ?string $aulasig = null)
    {
        $this
            ->setIdagrupa($idagrupa)
            ->setDescagr($descagr)
            ->setCodgrp($codgrp)
            ->setNomgrp($nomgrp)
            ->setAula($aula)
            ->setDescaula($descaula)
            ->setDni($dni)
            ->setNombre($nombre)
            ->setApellido1($apellido1)
            ->setApellido2($apellido2)
            ->setIdplaza($idplaza)
            ->setNomplaz($nomplaz)
            ->setFechainicio($fechainicio)
            ->setFechafin($fechafin)
            ->setHoraini($horaini)
            ->setHorafin($horafin)
            ->setIdactiv($idactiv)
            ->setNomact($nomact)
            ->setTeopra($teopra)
            ->setCodasi($codasi)
            ->setNomasi($nomasi)
            ->setDia($dia)
            ->setDiasem($diasem)
            ->setEdificio($edificio)
            ->setAulasig($aulasig);
    }
    /**
     * Get idagrupa value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdagrupa(): ?string
    {
        return $this->idagrupa ?? null;
    }
    /**
     * Set idagrupa value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idagrupa
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setIdagrupa(?string $idagrupa = null): self
    {
        // validation for constraint: string
        if (!is_null($idagrupa) && !is_string($idagrupa)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idagrupa, true), gettype($idagrupa)), __LINE__);
        }
        if (is_null($idagrupa) || (is_array($idagrupa) && empty($idagrupa))) {
            unset($this->idagrupa);
        } else {
            $this->idagrupa = $idagrupa;
        }
        
        return $this;
    }
    /**
     * Get descagr value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDescagr(): ?string
    {
        return $this->descagr ?? null;
    }
    /**
     * Set descagr value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $descagr
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setDescagr(?string $descagr = null): self
    {
        // validation for constraint: string
        if (!is_null($descagr) && !is_string($descagr)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($descagr, true), gettype($descagr)), __LINE__);
        }
        if (is_null($descagr) || (is_array($descagr) && empty($descagr))) {
            unset($this->descagr);
        } else {
            $this->descagr = $descagr;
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * Get nomgrp value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomgrp(): ?string
    {
        return $this->nomgrp ?? null;
    }
    /**
     * Set nomgrp value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomgrp
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setNomgrp(?string $nomgrp = null): self
    {
        // validation for constraint: string
        if (!is_null($nomgrp) && !is_string($nomgrp)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomgrp, true), gettype($nomgrp)), __LINE__);
        }
        if (is_null($nomgrp) || (is_array($nomgrp) && empty($nomgrp))) {
            unset($this->nomgrp);
        } else {
            $this->nomgrp = $nomgrp;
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * Get dni value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDni(): ?string
    {
        return $this->dni ?? null;
    }
    /**
     * Set dni value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $dni
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setDni(?string $dni = null): self
    {
        // validation for constraint: string
        if (!is_null($dni) && !is_string($dni)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($dni, true), gettype($dni)), __LINE__);
        }
        if (is_null($dni) || (is_array($dni) && empty($dni))) {
            unset($this->dni);
        } else {
            $this->dni = $dni;
        }
        
        return $this;
    }
    /**
     * Get nombre value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNombre(): ?string
    {
        return $this->nombre ?? null;
    }
    /**
     * Set nombre value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nombre
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setNombre(?string $nombre = null): self
    {
        // validation for constraint: string
        if (!is_null($nombre) && !is_string($nombre)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nombre, true), gettype($nombre)), __LINE__);
        }
        if (is_null($nombre) || (is_array($nombre) && empty($nombre))) {
            unset($this->nombre);
        } else {
            $this->nombre = $nombre;
        }
        
        return $this;
    }
    /**
     * Get apellido1 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getApellido1(): ?string
    {
        return $this->apellido1 ?? null;
    }
    /**
     * Set apellido1 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $apellido1
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setApellido1(?string $apellido1 = null): self
    {
        // validation for constraint: string
        if (!is_null($apellido1) && !is_string($apellido1)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($apellido1, true), gettype($apellido1)), __LINE__);
        }
        if (is_null($apellido1) || (is_array($apellido1) && empty($apellido1))) {
            unset($this->apellido1);
        } else {
            $this->apellido1 = $apellido1;
        }
        
        return $this;
    }
    /**
     * Get apellido2 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getApellido2(): ?string
    {
        return $this->apellido2 ?? null;
    }
    /**
     * Set apellido2 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $apellido2
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setApellido2(?string $apellido2 = null): self
    {
        // validation for constraint: string
        if (!is_null($apellido2) && !is_string($apellido2)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($apellido2, true), gettype($apellido2)), __LINE__);
        }
        if (is_null($apellido2) || (is_array($apellido2) && empty($apellido2))) {
            unset($this->apellido2);
        } else {
            $this->apellido2 = $apellido2;
        }
        
        return $this;
    }
    /**
     * Get idplaza value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdplaza(): ?string
    {
        return $this->idplaza ?? null;
    }
    /**
     * Set idplaza value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idplaza
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setIdplaza(?string $idplaza = null): self
    {
        // validation for constraint: string
        if (!is_null($idplaza) && !is_string($idplaza)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idplaza, true), gettype($idplaza)), __LINE__);
        }
        if (is_null($idplaza) || (is_array($idplaza) && empty($idplaza))) {
            unset($this->idplaza);
        } else {
            $this->idplaza = $idplaza;
        }
        
        return $this;
    }
    /**
     * Get nomplaz value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomplaz(): ?string
    {
        return $this->nomplaz ?? null;
    }
    /**
     * Set nomplaz value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomplaz
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setNomplaz(?string $nomplaz = null): self
    {
        // validation for constraint: string
        if (!is_null($nomplaz) && !is_string($nomplaz)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomplaz, true), gettype($nomplaz)), __LINE__);
        }
        if (is_null($nomplaz) || (is_array($nomplaz) && empty($nomplaz))) {
            unset($this->nomplaz);
        } else {
            $this->nomplaz = $nomplaz;
        }
        
        return $this;
    }
    /**
     * Get fechainicio value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFechainicio(): ?string
    {
        return $this->fechainicio ?? null;
    }
    /**
     * Set fechainicio value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $fechainicio
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setFechainicio(?string $fechainicio = null): self
    {
        // validation for constraint: string
        if (!is_null($fechainicio) && !is_string($fechainicio)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($fechainicio, true), gettype($fechainicio)), __LINE__);
        }
        if (is_null($fechainicio) || (is_array($fechainicio) && empty($fechainicio))) {
            unset($this->fechainicio);
        } else {
            $this->fechainicio = $fechainicio;
        }
        
        return $this;
    }
    /**
     * Get fechafin value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFechafin(): ?string
    {
        return $this->fechafin ?? null;
    }
    /**
     * Set fechafin value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $fechafin
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setFechafin(?string $fechafin = null): self
    {
        // validation for constraint: string
        if (!is_null($fechafin) && !is_string($fechafin)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($fechafin, true), gettype($fechafin)), __LINE__);
        }
        if (is_null($fechafin) || (is_array($fechafin) && empty($fechafin))) {
            unset($this->fechafin);
        } else {
            $this->fechafin = $fechafin;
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * Get nomact value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomact(): ?string
    {
        return $this->nomact ?? null;
    }
    /**
     * Set nomact value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomact
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setNomact(?string $nomact = null): self
    {
        // validation for constraint: string
        if (!is_null($nomact) && !is_string($nomact)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomact, true), gettype($nomact)), __LINE__);
        }
        if (is_null($nomact) || (is_array($nomact) && empty($nomact))) {
            unset($this->nomact);
        } else {
            $this->nomact = $nomact;
        }
        
        return $this;
    }
    /**
     * Get teopra value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTeopra(): ?string
    {
        return $this->teopra ?? null;
    }
    /**
     * Set teopra value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $teopra
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setTeopra(?string $teopra = null): self
    {
        // validation for constraint: string
        if (!is_null($teopra) && !is_string($teopra)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($teopra, true), gettype($teopra)), __LINE__);
        }
        if (is_null($teopra) || (is_array($teopra) && empty($teopra))) {
            unset($this->teopra);
        } else {
            $this->teopra = $teopra;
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * Get diasem value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDiasem(): ?string
    {
        return $this->diasem ?? null;
    }
    /**
     * Set diasem value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $diasem
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
     */
    public function setDiasem(?string $diasem = null): self
    {
        // validation for constraint: string
        if (!is_null($diasem) && !is_string($diasem)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($diasem, true), gettype($diasem)), __LINE__);
        }
        if (is_null($diasem) || (is_array($diasem) && empty($diasem))) {
            unset($this->diasem);
        } else {
            $this->diasem = $diasem;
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
     * @return \Clases\UA\StructType\ClaseHorarioAgrp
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
}
