<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseTitulosUni StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseTitulosUni extends AbstractStructBase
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
     * The tipo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tipo = null;
    /**
     * The area
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $area = null;
    /**
     * The url
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $url = null;
    /**
     * The imagen
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $imagen = null;
    /**
     * Constructor method for ClaseTitulosUni
     * @uses ClaseTitulosUni::setCodigo()
     * @uses ClaseTitulosUni::setNombre()
     * @uses ClaseTitulosUni::setTipo()
     * @uses ClaseTitulosUni::setArea()
     * @uses ClaseTitulosUni::setUrl()
     * @uses ClaseTitulosUni::setImagen()
     * @param string $codigo
     * @param string $nombre
     * @param string $tipo
     * @param string $area
     * @param string $url
     * @param string $imagen
     */
    public function __construct(?string $codigo = null, ?string $nombre = null, ?string $tipo = null, ?string $area = null, ?string $url = null, ?string $imagen = null)
    {
        $this
            ->setCodigo($codigo)
            ->setNombre($nombre)
            ->setTipo($tipo)
            ->setArea($area)
            ->setUrl($url)
            ->setImagen($imagen);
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
     * @return \Clases\UA\StructType\ClaseTitulosUni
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
     * @return \Clases\UA\StructType\ClaseTitulosUni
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
     * @return \Clases\UA\StructType\ClaseTitulosUni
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
     * Get area value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getArea(): ?string
    {
        return $this->area ?? null;
    }
    /**
     * Set area value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $area
     * @return \Clases\UA\StructType\ClaseTitulosUni
     */
    public function setArea(?string $area = null): self
    {
        // validation for constraint: string
        if (!is_null($area) && !is_string($area)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($area, true), gettype($area)), __LINE__);
        }
        if (is_null($area) || (is_array($area) && empty($area))) {
            unset($this->area);
        } else {
            $this->area = $area;
        }
        
        return $this;
    }
    /**
     * Get url value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url ?? null;
    }
    /**
     * Set url value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $url
     * @return \Clases\UA\StructType\ClaseTitulosUni
     */
    public function setUrl(?string $url = null): self
    {
        // validation for constraint: string
        if (!is_null($url) && !is_string($url)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($url, true), gettype($url)), __LINE__);
        }
        if (is_null($url) || (is_array($url) && empty($url))) {
            unset($this->url);
        } else {
            $this->url = $url;
        }
        
        return $this;
    }
    /**
     * Get imagen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getImagen(): ?string
    {
        return $this->imagen ?? null;
    }
    /**
     * Set imagen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $imagen
     * @return \Clases\UA\StructType\ClaseTitulosUni
     */
    public function setImagen(?string $imagen = null): self
    {
        // validation for constraint: string
        if (!is_null($imagen) && !is_string($imagen)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($imagen, true), gettype($imagen)), __LINE__);
        }
        if (is_null($imagen) || (is_array($imagen) && empty($imagen))) {
            unset($this->imagen);
        } else {
            $this->imagen = $imagen;
        }
        
        return $this;
    }
}
