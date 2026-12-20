<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseTitulosPropiosUni StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseTitulosPropiosUni extends AbstractStructBase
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
     * The tipocurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $tipocurso = null;
    /**
     * The desctipocurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $desctipocurso = null;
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
     * Constructor method for ClaseTitulosPropiosUni
     * @uses ClaseTitulosPropiosUni::setCodigo()
     * @uses ClaseTitulosPropiosUni::setNombre()
     * @uses ClaseTitulosPropiosUni::setTipocurso()
     * @uses ClaseTitulosPropiosUni::setDesctipocurso()
     * @uses ClaseTitulosPropiosUni::setUrl()
     * @uses ClaseTitulosPropiosUni::setImagen()
     * @param string $codigo
     * @param string $nombre
     * @param string $tipocurso
     * @param string $desctipocurso
     * @param string $url
     * @param string $imagen
     */
    public function __construct(?string $codigo = null, ?string $nombre = null, ?string $tipocurso = null, ?string $desctipocurso = null, ?string $url = null, ?string $imagen = null)
    {
        $this
            ->setCodigo($codigo)
            ->setNombre($nombre)
            ->setTipocurso($tipocurso)
            ->setDesctipocurso($desctipocurso)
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
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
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
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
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
     * Get tipocurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getTipocurso(): ?string
    {
        return $this->tipocurso ?? null;
    }
    /**
     * Set tipocurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $tipocurso
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
     */
    public function setTipocurso(?string $tipocurso = null): self
    {
        // validation for constraint: string
        if (!is_null($tipocurso) && !is_string($tipocurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tipocurso, true), gettype($tipocurso)), __LINE__);
        }
        if (is_null($tipocurso) || (is_array($tipocurso) && empty($tipocurso))) {
            unset($this->tipocurso);
        } else {
            $this->tipocurso = $tipocurso;
        }
        
        return $this;
    }
    /**
     * Get desctipocurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getDesctipocurso(): ?string
    {
        return $this->desctipocurso ?? null;
    }
    /**
     * Set desctipocurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $desctipocurso
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
     */
    public function setDesctipocurso(?string $desctipocurso = null): self
    {
        // validation for constraint: string
        if (!is_null($desctipocurso) && !is_string($desctipocurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($desctipocurso, true), gettype($desctipocurso)), __LINE__);
        }
        if (is_null($desctipocurso) || (is_array($desctipocurso) && empty($desctipocurso))) {
            unset($this->desctipocurso);
        } else {
            $this->desctipocurso = $desctipocurso;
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
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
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
     * @return \Clases\UA\StructType\ClaseTitulosPropiosUni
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
