<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseConveMovilidad StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseConveMovilidad extends AbstractStructBase
{
    /**
     * The tip_codnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tip_codnum = null;
    /**
     * The uni_codalf
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $uni_codalf = null;
    /**
     * The pai_codalf
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pai_codalf = null;
    /**
     * The nombre
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nombre = null;
    /**
     * The nomuni
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomuni = null;
    /**
     * The are_codalf
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $are_codalf = null;
    /**
     * The desc_area_eng
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desc_area_eng = null;
    /**
     * The desc_area_val
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desc_area_val = null;
    /**
     * The desc_area_cas
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desc_area_cas = null;
    /**
     * The nivel
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nivel = null;
    /**
     * The plazas
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $plazas = null;
    /**
     * The meses
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $meses = null;
    /**
     * The vigente
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $vigente = null;
    /**
     * The desde
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desde = null;
    /**
     * The hasta
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $hasta = null;
    /**
     * The flgmodificable
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $flgmodificable = null;
    /**
     * The disp_desidi2
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $disp_desidi2 = null;
    /**
     * The prog_codnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $prog_codnum = null;
    /**
     * The cen_codnum
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $cen_codnum = null;
    /**
     * The nom_centro
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nom_centro = null;
    /**
     * The idi_universidad
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idi_universidad = null;
    /**
     * The modo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $modo = null;
    /**
     * The idiomas_nivel1
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idiomas_nivel1 = null;
    /**
     * The idiomas_nivel2
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idiomas_nivel2 = null;
    /**
     * The idiomas_nivel3
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $idiomas_nivel3 = null;
    /**
     * The nomcoordina
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomcoordina = null;
    /**
     * The promotor_ua
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $promotor_ua = null;
    /**
     * The web_uni
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $web_uni = null;
    /**
     * The web_oficina
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $web_oficina = null;
    /**
     * Constructor method for ClaseConveMovilidad
     * @uses ClaseConveMovilidad::setTip_codnum()
     * @uses ClaseConveMovilidad::setUni_codalf()
     * @uses ClaseConveMovilidad::setPai_codalf()
     * @uses ClaseConveMovilidad::setNombre()
     * @uses ClaseConveMovilidad::setNomuni()
     * @uses ClaseConveMovilidad::setAre_codalf()
     * @uses ClaseConveMovilidad::setDesc_area_eng()
     * @uses ClaseConveMovilidad::setDesc_area_val()
     * @uses ClaseConveMovilidad::setDesc_area_cas()
     * @uses ClaseConveMovilidad::setNivel()
     * @uses ClaseConveMovilidad::setPlazas()
     * @uses ClaseConveMovilidad::setMeses()
     * @uses ClaseConveMovilidad::setVigente()
     * @uses ClaseConveMovilidad::setDesde()
     * @uses ClaseConveMovilidad::setHasta()
     * @uses ClaseConveMovilidad::setFlgmodificable()
     * @uses ClaseConveMovilidad::setDisp_desidi2()
     * @uses ClaseConveMovilidad::setProg_codnum()
     * @uses ClaseConveMovilidad::setCen_codnum()
     * @uses ClaseConveMovilidad::setNom_centro()
     * @uses ClaseConveMovilidad::setIdi_universidad()
     * @uses ClaseConveMovilidad::setModo()
     * @uses ClaseConveMovilidad::setIdiomas_nivel1()
     * @uses ClaseConveMovilidad::setIdiomas_nivel2()
     * @uses ClaseConveMovilidad::setIdiomas_nivel3()
     * @uses ClaseConveMovilidad::setNomcoordina()
     * @uses ClaseConveMovilidad::setPromotor_ua()
     * @uses ClaseConveMovilidad::setWeb_uni()
     * @uses ClaseConveMovilidad::setWeb_oficina()
     * @param string $tip_codnum
     * @param string $uni_codalf
     * @param string $pai_codalf
     * @param string $nombre
     * @param string $nomuni
     * @param string $are_codalf
     * @param string $desc_area_eng
     * @param string $desc_area_val
     * @param string $desc_area_cas
     * @param string $nivel
     * @param string $plazas
     * @param string $meses
     * @param string $vigente
     * @param string $desde
     * @param string $hasta
     * @param string $flgmodificable
     * @param string $disp_desidi2
     * @param string $prog_codnum
     * @param string $cen_codnum
     * @param string $nom_centro
     * @param string $idi_universidad
     * @param string $modo
     * @param string $idiomas_nivel1
     * @param string $idiomas_nivel2
     * @param string $idiomas_nivel3
     * @param string $nomcoordina
     * @param string $promotor_ua
     * @param string $web_uni
     * @param string $web_oficina
     */
    public function __construct(?string $tip_codnum = null, ?string $uni_codalf = null, ?string $pai_codalf = null, ?string $nombre = null, ?string $nomuni = null, ?string $are_codalf = null, ?string $desc_area_eng = null, ?string $desc_area_val = null, ?string $desc_area_cas = null, ?string $nivel = null, ?string $plazas = null, ?string $meses = null, ?string $vigente = null, ?string $desde = null, ?string $hasta = null, ?string $flgmodificable = null, ?string $disp_desidi2 = null, ?string $prog_codnum = null, ?string $cen_codnum = null, ?string $nom_centro = null, ?string $idi_universidad = null, ?string $modo = null, ?string $idiomas_nivel1 = null, ?string $idiomas_nivel2 = null, ?string $idiomas_nivel3 = null, ?string $nomcoordina = null, ?string $promotor_ua = null, ?string $web_uni = null, ?string $web_oficina = null)
    {
        $this
            ->setTip_codnum($tip_codnum)
            ->setUni_codalf($uni_codalf)
            ->setPai_codalf($pai_codalf)
            ->setNombre($nombre)
            ->setNomuni($nomuni)
            ->setAre_codalf($are_codalf)
            ->setDesc_area_eng($desc_area_eng)
            ->setDesc_area_val($desc_area_val)
            ->setDesc_area_cas($desc_area_cas)
            ->setNivel($nivel)
            ->setPlazas($plazas)
            ->setMeses($meses)
            ->setVigente($vigente)
            ->setDesde($desde)
            ->setHasta($hasta)
            ->setFlgmodificable($flgmodificable)
            ->setDisp_desidi2($disp_desidi2)
            ->setProg_codnum($prog_codnum)
            ->setCen_codnum($cen_codnum)
            ->setNom_centro($nom_centro)
            ->setIdi_universidad($idi_universidad)
            ->setModo($modo)
            ->setIdiomas_nivel1($idiomas_nivel1)
            ->setIdiomas_nivel2($idiomas_nivel2)
            ->setIdiomas_nivel3($idiomas_nivel3)
            ->setNomcoordina($nomcoordina)
            ->setPromotor_ua($promotor_ua)
            ->setWeb_uni($web_uni)
            ->setWeb_oficina($web_oficina);
    }
    /**
     * Get tip_codnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTip_codnum(): ?string
    {
        return $this->tip_codnum ?? null;
    }
    /**
     * Set tip_codnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $tip_codnum
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setTip_codnum(?string $tip_codnum = null): self
    {
        // validation for constraint: string
        if (!is_null($tip_codnum) && !is_string($tip_codnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tip_codnum, true), gettype($tip_codnum)), __LINE__);
        }
        if (is_null($tip_codnum) || (is_array($tip_codnum) && empty($tip_codnum))) {
            unset($this->tip_codnum);
        } else {
            $this->tip_codnum = $tip_codnum;
        }
        
        return $this;
    }
    /**
     * Get uni_codalf value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getUni_codalf(): ?string
    {
        return $this->uni_codalf ?? null;
    }
    /**
     * Set uni_codalf value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $uni_codalf
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setUni_codalf(?string $uni_codalf = null): self
    {
        // validation for constraint: string
        if (!is_null($uni_codalf) && !is_string($uni_codalf)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($uni_codalf, true), gettype($uni_codalf)), __LINE__);
        }
        if (is_null($uni_codalf) || (is_array($uni_codalf) && empty($uni_codalf))) {
            unset($this->uni_codalf);
        } else {
            $this->uni_codalf = $uni_codalf;
        }
        
        return $this;
    }
    /**
     * Get pai_codalf value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPai_codalf(): ?string
    {
        return $this->pai_codalf ?? null;
    }
    /**
     * Set pai_codalf value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pai_codalf
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setPai_codalf(?string $pai_codalf = null): self
    {
        // validation for constraint: string
        if (!is_null($pai_codalf) && !is_string($pai_codalf)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pai_codalf, true), gettype($pai_codalf)), __LINE__);
        }
        if (is_null($pai_codalf) || (is_array($pai_codalf) && empty($pai_codalf))) {
            unset($this->pai_codalf);
        } else {
            $this->pai_codalf = $pai_codalf;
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
     * @return \Clases\UA\StructType\ClaseConveMovilidad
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
     * Get nomuni value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomuni(): ?string
    {
        return $this->nomuni ?? null;
    }
    /**
     * Set nomuni value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomuni
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setNomuni(?string $nomuni = null): self
    {
        // validation for constraint: string
        if (!is_null($nomuni) && !is_string($nomuni)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomuni, true), gettype($nomuni)), __LINE__);
        }
        if (is_null($nomuni) || (is_array($nomuni) && empty($nomuni))) {
            unset($this->nomuni);
        } else {
            $this->nomuni = $nomuni;
        }
        
        return $this;
    }
    /**
     * Get are_codalf value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getAre_codalf(): ?string
    {
        return $this->are_codalf ?? null;
    }
    /**
     * Set are_codalf value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $are_codalf
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setAre_codalf(?string $are_codalf = null): self
    {
        // validation for constraint: string
        if (!is_null($are_codalf) && !is_string($are_codalf)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($are_codalf, true), gettype($are_codalf)), __LINE__);
        }
        if (is_null($are_codalf) || (is_array($are_codalf) && empty($are_codalf))) {
            unset($this->are_codalf);
        } else {
            $this->are_codalf = $are_codalf;
        }
        
        return $this;
    }
    /**
     * Get desc_area_eng value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesc_area_eng(): ?string
    {
        return $this->desc_area_eng ?? null;
    }
    /**
     * Set desc_area_eng value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desc_area_eng
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setDesc_area_eng(?string $desc_area_eng = null): self
    {
        // validation for constraint: string
        if (!is_null($desc_area_eng) && !is_string($desc_area_eng)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desc_area_eng, true), gettype($desc_area_eng)), __LINE__);
        }
        if (is_null($desc_area_eng) || (is_array($desc_area_eng) && empty($desc_area_eng))) {
            unset($this->desc_area_eng);
        } else {
            $this->desc_area_eng = $desc_area_eng;
        }
        
        return $this;
    }
    /**
     * Get desc_area_val value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesc_area_val(): ?string
    {
        return $this->desc_area_val ?? null;
    }
    /**
     * Set desc_area_val value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desc_area_val
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setDesc_area_val(?string $desc_area_val = null): self
    {
        // validation for constraint: string
        if (!is_null($desc_area_val) && !is_string($desc_area_val)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desc_area_val, true), gettype($desc_area_val)), __LINE__);
        }
        if (is_null($desc_area_val) || (is_array($desc_area_val) && empty($desc_area_val))) {
            unset($this->desc_area_val);
        } else {
            $this->desc_area_val = $desc_area_val;
        }
        
        return $this;
    }
    /**
     * Get desc_area_cas value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesc_area_cas(): ?string
    {
        return $this->desc_area_cas ?? null;
    }
    /**
     * Set desc_area_cas value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desc_area_cas
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setDesc_area_cas(?string $desc_area_cas = null): self
    {
        // validation for constraint: string
        if (!is_null($desc_area_cas) && !is_string($desc_area_cas)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desc_area_cas, true), gettype($desc_area_cas)), __LINE__);
        }
        if (is_null($desc_area_cas) || (is_array($desc_area_cas) && empty($desc_area_cas))) {
            unset($this->desc_area_cas);
        } else {
            $this->desc_area_cas = $desc_area_cas;
        }
        
        return $this;
    }
    /**
     * Get nivel value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNivel(): ?string
    {
        return $this->nivel ?? null;
    }
    /**
     * Set nivel value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nivel
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setNivel(?string $nivel = null): self
    {
        // validation for constraint: string
        if (!is_null($nivel) && !is_string($nivel)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nivel, true), gettype($nivel)), __LINE__);
        }
        if (is_null($nivel) || (is_array($nivel) && empty($nivel))) {
            unset($this->nivel);
        } else {
            $this->nivel = $nivel;
        }
        
        return $this;
    }
    /**
     * Get plazas value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPlazas(): ?string
    {
        return $this->plazas ?? null;
    }
    /**
     * Set plazas value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $plazas
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setPlazas(?string $plazas = null): self
    {
        // validation for constraint: string
        if (!is_null($plazas) && !is_string($plazas)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($plazas, true), gettype($plazas)), __LINE__);
        }
        if (is_null($plazas) || (is_array($plazas) && empty($plazas))) {
            unset($this->plazas);
        } else {
            $this->plazas = $plazas;
        }
        
        return $this;
    }
    /**
     * Get meses value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getMeses(): ?string
    {
        return $this->meses ?? null;
    }
    /**
     * Set meses value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $meses
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setMeses(?string $meses = null): self
    {
        // validation for constraint: string
        if (!is_null($meses) && !is_string($meses)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($meses, true), gettype($meses)), __LINE__);
        }
        if (is_null($meses) || (is_array($meses) && empty($meses))) {
            unset($this->meses);
        } else {
            $this->meses = $meses;
        }
        
        return $this;
    }
    /**
     * Get vigente value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getVigente(): ?string
    {
        return $this->vigente ?? null;
    }
    /**
     * Set vigente value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $vigente
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setVigente(?string $vigente = null): self
    {
        // validation for constraint: string
        if (!is_null($vigente) && !is_string($vigente)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($vigente, true), gettype($vigente)), __LINE__);
        }
        if (is_null($vigente) || (is_array($vigente) && empty($vigente))) {
            unset($this->vigente);
        } else {
            $this->vigente = $vigente;
        }
        
        return $this;
    }
    /**
     * Get desde value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesde(): ?string
    {
        return $this->desde ?? null;
    }
    /**
     * Set desde value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desde
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setDesde(?string $desde = null): self
    {
        // validation for constraint: string
        if (!is_null($desde) && !is_string($desde)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desde, true), gettype($desde)), __LINE__);
        }
        if (is_null($desde) || (is_array($desde) && empty($desde))) {
            unset($this->desde);
        } else {
            $this->desde = $desde;
        }
        
        return $this;
    }
    /**
     * Get hasta value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getHasta(): ?string
    {
        return $this->hasta ?? null;
    }
    /**
     * Set hasta value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $hasta
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setHasta(?string $hasta = null): self
    {
        // validation for constraint: string
        if (!is_null($hasta) && !is_string($hasta)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($hasta, true), gettype($hasta)), __LINE__);
        }
        if (is_null($hasta) || (is_array($hasta) && empty($hasta))) {
            unset($this->hasta);
        } else {
            $this->hasta = $hasta;
        }
        
        return $this;
    }
    /**
     * Get flgmodificable value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getFlgmodificable(): ?string
    {
        return $this->flgmodificable ?? null;
    }
    /**
     * Set flgmodificable value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $flgmodificable
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setFlgmodificable(?string $flgmodificable = null): self
    {
        // validation for constraint: string
        if (!is_null($flgmodificable) && !is_string($flgmodificable)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($flgmodificable, true), gettype($flgmodificable)), __LINE__);
        }
        if (is_null($flgmodificable) || (is_array($flgmodificable) && empty($flgmodificable))) {
            unset($this->flgmodificable);
        } else {
            $this->flgmodificable = $flgmodificable;
        }
        
        return $this;
    }
    /**
     * Get disp_desidi2 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDisp_desidi2(): ?string
    {
        return $this->disp_desidi2 ?? null;
    }
    /**
     * Set disp_desidi2 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $disp_desidi2
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setDisp_desidi2(?string $disp_desidi2 = null): self
    {
        // validation for constraint: string
        if (!is_null($disp_desidi2) && !is_string($disp_desidi2)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($disp_desidi2, true), gettype($disp_desidi2)), __LINE__);
        }
        if (is_null($disp_desidi2) || (is_array($disp_desidi2) && empty($disp_desidi2))) {
            unset($this->disp_desidi2);
        } else {
            $this->disp_desidi2 = $disp_desidi2;
        }
        
        return $this;
    }
    /**
     * Get prog_codnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getProg_codnum(): ?string
    {
        return $this->prog_codnum ?? null;
    }
    /**
     * Set prog_codnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $prog_codnum
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setProg_codnum(?string $prog_codnum = null): self
    {
        // validation for constraint: string
        if (!is_null($prog_codnum) && !is_string($prog_codnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($prog_codnum, true), gettype($prog_codnum)), __LINE__);
        }
        if (is_null($prog_codnum) || (is_array($prog_codnum) && empty($prog_codnum))) {
            unset($this->prog_codnum);
        } else {
            $this->prog_codnum = $prog_codnum;
        }
        
        return $this;
    }
    /**
     * Get cen_codnum value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCen_codnum(): ?string
    {
        return $this->cen_codnum ?? null;
    }
    /**
     * Set cen_codnum value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $cen_codnum
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setCen_codnum(?string $cen_codnum = null): self
    {
        // validation for constraint: string
        if (!is_null($cen_codnum) && !is_string($cen_codnum)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($cen_codnum, true), gettype($cen_codnum)), __LINE__);
        }
        if (is_null($cen_codnum) || (is_array($cen_codnum) && empty($cen_codnum))) {
            unset($this->cen_codnum);
        } else {
            $this->cen_codnum = $cen_codnum;
        }
        
        return $this;
    }
    /**
     * Get nom_centro value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNom_centro(): ?string
    {
        return $this->nom_centro ?? null;
    }
    /**
     * Set nom_centro value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nom_centro
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setNom_centro(?string $nom_centro = null): self
    {
        // validation for constraint: string
        if (!is_null($nom_centro) && !is_string($nom_centro)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nom_centro, true), gettype($nom_centro)), __LINE__);
        }
        if (is_null($nom_centro) || (is_array($nom_centro) && empty($nom_centro))) {
            unset($this->nom_centro);
        } else {
            $this->nom_centro = $nom_centro;
        }
        
        return $this;
    }
    /**
     * Get idi_universidad value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdi_universidad(): ?string
    {
        return $this->idi_universidad ?? null;
    }
    /**
     * Set idi_universidad value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idi_universidad
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setIdi_universidad(?string $idi_universidad = null): self
    {
        // validation for constraint: string
        if (!is_null($idi_universidad) && !is_string($idi_universidad)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idi_universidad, true), gettype($idi_universidad)), __LINE__);
        }
        if (is_null($idi_universidad) || (is_array($idi_universidad) && empty($idi_universidad))) {
            unset($this->idi_universidad);
        } else {
            $this->idi_universidad = $idi_universidad;
        }
        
        return $this;
    }
    /**
     * Get modo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getModo(): ?string
    {
        return $this->modo ?? null;
    }
    /**
     * Set modo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $modo
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setModo(?string $modo = null): self
    {
        // validation for constraint: string
        if (!is_null($modo) && !is_string($modo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($modo, true), gettype($modo)), __LINE__);
        }
        if (is_null($modo) || (is_array($modo) && empty($modo))) {
            unset($this->modo);
        } else {
            $this->modo = $modo;
        }
        
        return $this;
    }
    /**
     * Get idiomas_nivel1 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdiomas_nivel1(): ?string
    {
        return $this->idiomas_nivel1 ?? null;
    }
    /**
     * Set idiomas_nivel1 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idiomas_nivel1
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setIdiomas_nivel1(?string $idiomas_nivel1 = null): self
    {
        // validation for constraint: string
        if (!is_null($idiomas_nivel1) && !is_string($idiomas_nivel1)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idiomas_nivel1, true), gettype($idiomas_nivel1)), __LINE__);
        }
        if (is_null($idiomas_nivel1) || (is_array($idiomas_nivel1) && empty($idiomas_nivel1))) {
            unset($this->idiomas_nivel1);
        } else {
            $this->idiomas_nivel1 = $idiomas_nivel1;
        }
        
        return $this;
    }
    /**
     * Get idiomas_nivel2 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdiomas_nivel2(): ?string
    {
        return $this->idiomas_nivel2 ?? null;
    }
    /**
     * Set idiomas_nivel2 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idiomas_nivel2
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setIdiomas_nivel2(?string $idiomas_nivel2 = null): self
    {
        // validation for constraint: string
        if (!is_null($idiomas_nivel2) && !is_string($idiomas_nivel2)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idiomas_nivel2, true), gettype($idiomas_nivel2)), __LINE__);
        }
        if (is_null($idiomas_nivel2) || (is_array($idiomas_nivel2) && empty($idiomas_nivel2))) {
            unset($this->idiomas_nivel2);
        } else {
            $this->idiomas_nivel2 = $idiomas_nivel2;
        }
        
        return $this;
    }
    /**
     * Get idiomas_nivel3 value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getIdiomas_nivel3(): ?string
    {
        return $this->idiomas_nivel3 ?? null;
    }
    /**
     * Set idiomas_nivel3 value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $idiomas_nivel3
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setIdiomas_nivel3(?string $idiomas_nivel3 = null): self
    {
        // validation for constraint: string
        if (!is_null($idiomas_nivel3) && !is_string($idiomas_nivel3)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($idiomas_nivel3, true), gettype($idiomas_nivel3)), __LINE__);
        }
        if (is_null($idiomas_nivel3) || (is_array($idiomas_nivel3) && empty($idiomas_nivel3))) {
            unset($this->idiomas_nivel3);
        } else {
            $this->idiomas_nivel3 = $idiomas_nivel3;
        }
        
        return $this;
    }
    /**
     * Get nomcoordina value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomcoordina(): ?string
    {
        return $this->nomcoordina ?? null;
    }
    /**
     * Set nomcoordina value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomcoordina
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setNomcoordina(?string $nomcoordina = null): self
    {
        // validation for constraint: string
        if (!is_null($nomcoordina) && !is_string($nomcoordina)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomcoordina, true), gettype($nomcoordina)), __LINE__);
        }
        if (is_null($nomcoordina) || (is_array($nomcoordina) && empty($nomcoordina))) {
            unset($this->nomcoordina);
        } else {
            $this->nomcoordina = $nomcoordina;
        }
        
        return $this;
    }
    /**
     * Get promotor_ua value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPromotor_ua(): ?string
    {
        return $this->promotor_ua ?? null;
    }
    /**
     * Set promotor_ua value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $promotor_ua
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setPromotor_ua(?string $promotor_ua = null): self
    {
        // validation for constraint: string
        if (!is_null($promotor_ua) && !is_string($promotor_ua)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($promotor_ua, true), gettype($promotor_ua)), __LINE__);
        }
        if (is_null($promotor_ua) || (is_array($promotor_ua) && empty($promotor_ua))) {
            unset($this->promotor_ua);
        } else {
            $this->promotor_ua = $promotor_ua;
        }
        
        return $this;
    }
    /**
     * Get web_uni value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getWeb_uni(): ?string
    {
        return $this->web_uni ?? null;
    }
    /**
     * Set web_uni value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $web_uni
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setWeb_uni(?string $web_uni = null): self
    {
        // validation for constraint: string
        if (!is_null($web_uni) && !is_string($web_uni)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($web_uni, true), gettype($web_uni)), __LINE__);
        }
        if (is_null($web_uni) || (is_array($web_uni) && empty($web_uni))) {
            unset($this->web_uni);
        } else {
            $this->web_uni = $web_uni;
        }
        
        return $this;
    }
    /**
     * Get web_oficina value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getWeb_oficina(): ?string
    {
        return $this->web_oficina ?? null;
    }
    /**
     * Set web_oficina value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $web_oficina
     * @return \Clases\UA\StructType\ClaseConveMovilidad
     */
    public function setWeb_oficina(?string $web_oficina = null): self
    {
        // validation for constraint: string
        if (!is_null($web_oficina) && !is_string($web_oficina)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($web_oficina, true), gettype($web_oficina)), __LINE__);
        }
        if (is_null($web_oficina) || (is_array($web_oficina) && empty($web_oficina))) {
            unset($this->web_oficina);
        } else {
            $this->web_oficina = $web_oficina;
        }
        
        return $this;
    }
}
