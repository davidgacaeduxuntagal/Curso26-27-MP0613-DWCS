<?php

declare(strict_types=1);

namespace Clases\Cliente\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for Clases.Producto StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Clases_Producto extends AbstractStructBase
{
    /**
     * The id
     * @var int
     */
    protected int $id;
    /**
     * The nombre_corto
     * @var string
     */
    protected string $nombre_corto;
    /**
     * The nombre
     * @var string
     */
    protected string $nombre;
    /**
     * The pvp
     * @var float
     */
    protected float $pvp;
    /**
     * The familia
     * @var string
     */
    protected string $familia;
    /**
     * Constructor method for Clases.Producto
     * @uses Clases_Producto::setId()
     * @uses Clases_Producto::setNombre_corto()
     * @uses Clases_Producto::setNombre()
     * @uses Clases_Producto::setPvp()
     * @uses Clases_Producto::setFamilia()
     * @param int $id
     * @param string $nombre_corto
     * @param string $nombre
     * @param float $pvp
     * @param string $familia
     */
    public function __construct(int $id, string $nombre_corto, string $nombre, float $pvp, string $familia)
    {
        $this
            ->setId($id)
            ->setNombre_corto($nombre_corto)
            ->setNombre($nombre)
            ->setPvp($pvp)
            ->setFamilia($familia);
    }
    /**
     * Get id value
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }
    /**
     * Set id value
     * @param int $id
     * @return \Clases\Cliente\StructType\Clases_Producto
     */
    public function setId(int $id): self
    {
        // validation for constraint: int
        if (!is_null($id) && !(is_int($id) || ctype_digit($id))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide an integer value, %s given', var_export($id, true), gettype($id)), __LINE__);
        }
        $this->id = $id;
        
        return $this;
    }
    /**
     * Get nombre_corto value
     * @return string
     */
    public function getNombre_corto(): string
    {
        return $this->nombre_corto;
    }
    /**
     * Set nombre_corto value
     * @param string $nombre_corto
     * @return \Clases\Cliente\StructType\Clases_Producto
     */
    public function setNombre_corto(string $nombre_corto): self
    {
        // validation for constraint: string
        if (!is_null($nombre_corto) && !is_string($nombre_corto)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nombre_corto, true), gettype($nombre_corto)), __LINE__);
        }
        $this->nombre_corto = $nombre_corto;
        
        return $this;
    }
    /**
     * Get nombre value
     * @return string
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }
    /**
     * Set nombre value
     * @param string $nombre
     * @return \Clases\Cliente\StructType\Clases_Producto
     */
    public function setNombre(string $nombre): self
    {
        // validation for constraint: string
        if (!is_null($nombre) && !is_string($nombre)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nombre, true), gettype($nombre)), __LINE__);
        }
        $this->nombre = $nombre;
        
        return $this;
    }
    /**
     * Get pvp value
     * @return float
     */
    public function getPvp(): float
    {
        return $this->pvp;
    }
    /**
     * Set pvp value
     * @param float $pvp
     * @return \Clases\Cliente\StructType\Clases_Producto
     */
    public function setPvp(float $pvp): self
    {
        // validation for constraint: float
        if (!is_null($pvp) && !(is_float($pvp) || is_numeric($pvp))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a float value, %s given', var_export($pvp, true), gettype($pvp)), __LINE__);
        }
        $this->pvp = $pvp;
        
        return $this;
    }
    /**
     * Get familia value
     * @return string
     */
    public function getFamilia(): string
    {
        return $this->familia;
    }
    /**
     * Set familia value
     * @param string $familia
     * @return \Clases\Cliente\StructType\Clases_Producto
     */
    public function setFamilia(string $familia): self
    {
        // validation for constraint: string
        if (!is_null($familia) && !is_string($familia)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($familia, true), gettype($familia)), __LINE__);
        }
        $this->familia = $familia;
        
        return $this;
    }
}
