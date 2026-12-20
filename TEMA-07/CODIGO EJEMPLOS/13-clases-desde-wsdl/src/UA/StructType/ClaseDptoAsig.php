<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseDptoAsig StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseDptoAsig extends AbstractStructBase
{
    /**
     * The codigo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codigo = null;
    /**
     * The nombre
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nombre = null;
    /**
     * The responsable
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $responsable = null;
    /**
     * The porcentaje
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $porcentaje = null;
    /**
     * Constructor method for ClaseDptoAsig
     * @uses ClaseDptoAsig::setCodigo()
     * @uses ClaseDptoAsig::setNombre()
     * @uses ClaseDptoAsig::setResponsable()
     * @uses ClaseDptoAsig::setPorcentaje()
     * @param string $codigo
     * @param string $nombre
     * @param string $responsable
     * @param string $porcentaje
     */
    public function __construct(?string $codigo = null, ?string $nombre = null, ?string $responsable = null, ?string $porcentaje = null)
    {
        $this
            ->setCodigo($codigo)
            ->setNombre($nombre)
            ->setResponsable($responsable)
            ->setPorcentaje($porcentaje);
    }
    /**
     * Get codigo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodigo(): ?string
    {
        return $this->codigo ?? null;
    }
    /**
     * Set codigo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codigo
     * @return \Clases\UA\StructType\ClaseDptoAsig
     */
    public function setCodigo(?string $codigo = null): self
    {
        // validation for constraint: string
        if (!is_null($codigo) && !is_string($codigo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codigo, true), gettype($codigo)), __LINE__);
        }
        if (is_null($codigo) || (is_array($codigo) && empty($codigo))) {
            unset($this->codigo);
        } else {
            $this->codigo = $codigo;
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
     * @return \Clases\UA\StructType\ClaseDptoAsig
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
     * Get responsable value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getResponsable(): ?string
    {
        return $this->responsable ?? null;
    }
    /**
     * Set responsable value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $responsable
     * @return \Clases\UA\StructType\ClaseDptoAsig
     */
    public function setResponsable(?string $responsable = null): self
    {
        // validation for constraint: string
        if (!is_null($responsable) && !is_string($responsable)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($responsable, true), gettype($responsable)), __LINE__);
        }
        if (is_null($responsable) || (is_array($responsable) && empty($responsable))) {
            unset($this->responsable);
        } else {
            $this->responsable = $responsable;
        }
        
        return $this;
    }
    /**
     * Get porcentaje value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPorcentaje(): ?string
    {
        return $this->porcentaje ?? null;
    }
    /**
     * Set porcentaje value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $porcentaje
     * @return \Clases\UA\StructType\ClaseDptoAsig
     */
    public function setPorcentaje(?string $porcentaje = null): self
    {
        // validation for constraint: string
        if (!is_null($porcentaje) && !is_string($porcentaje)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($porcentaje, true), gettype($porcentaje)), __LINE__);
        }
        if (is_null($porcentaje) || (is_array($porcentaje) && empty($porcentaje))) {
            unset($this->porcentaje);
        } else {
            $this->porcentaje = $porcentaje;
        }
        
        return $this;
    }
}
