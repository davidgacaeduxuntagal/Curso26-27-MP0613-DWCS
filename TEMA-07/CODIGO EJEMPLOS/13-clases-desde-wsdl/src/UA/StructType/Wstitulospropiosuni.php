<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wstitulospropiosuni StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wstitulospropiosuni extends AbstractStructBase
{
    /**
     * The plengua
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $plengua = null;
    /**
     * The pcurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pcurso = null;
    /**
     * The ptipocurso
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ptipocurso = null;
    /**
     * Constructor method for wstitulospropiosuni
     * @uses Wstitulospropiosuni::setPlengua()
     * @uses Wstitulospropiosuni::setPcurso()
     * @uses Wstitulospropiosuni::setPtipocurso()
     * @param string $plengua
     * @param string $pcurso
     * @param string $ptipocurso
     */
    public function __construct(?string $plengua = null, ?string $pcurso = null, ?string $ptipocurso = null)
    {
        $this
            ->setPlengua($plengua)
            ->setPcurso($pcurso)
            ->setPtipocurso($ptipocurso);
    }
    /**
     * Get plengua value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPlengua(): ?string
    {
        return $this->plengua ?? null;
    }
    /**
     * Set plengua value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $plengua
     * @return \Clases\UA\StructType\Wstitulospropiosuni
     */
    public function setPlengua(?string $plengua = null): self
    {
        // validation for constraint: string
        if (!is_null($plengua) && !is_string($plengua)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($plengua, true), gettype($plengua)), __LINE__);
        }
        if (is_null($plengua) || (is_array($plengua) && empty($plengua))) {
            unset($this->plengua);
        } else {
            $this->plengua = $plengua;
        }
        
        return $this;
    }
    /**
     * Get pcurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPcurso(): ?string
    {
        return $this->pcurso ?? null;
    }
    /**
     * Set pcurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pcurso
     * @return \Clases\UA\StructType\Wstitulospropiosuni
     */
    public function setPcurso(?string $pcurso = null): self
    {
        // validation for constraint: string
        if (!is_null($pcurso) && !is_string($pcurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pcurso, true), gettype($pcurso)), __LINE__);
        }
        if (is_null($pcurso) || (is_array($pcurso) && empty($pcurso))) {
            unset($this->pcurso);
        } else {
            $this->pcurso = $pcurso;
        }
        
        return $this;
    }
    /**
     * Get ptipocurso value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPtipocurso(): ?string
    {
        return $this->ptipocurso ?? null;
    }
    /**
     * Set ptipocurso value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ptipocurso
     * @return \Clases\UA\StructType\Wstitulospropiosuni
     */
    public function setPtipocurso(?string $ptipocurso = null): self
    {
        // validation for constraint: string
        if (!is_null($ptipocurso) && !is_string($ptipocurso)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ptipocurso, true), gettype($ptipocurso)), __LINE__);
        }
        if (is_null($ptipocurso) || (is_array($ptipocurso) && empty($ptipocurso))) {
            unset($this->ptipocurso);
        } else {
            $this->ptipocurso = $ptipocurso;
        }
        
        return $this;
    }
}
