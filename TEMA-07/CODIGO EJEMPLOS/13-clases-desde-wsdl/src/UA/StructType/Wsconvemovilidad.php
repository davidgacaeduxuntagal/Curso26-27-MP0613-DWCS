<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wsconvemovilidad StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wsconvemovilidad extends AbstractStructBase
{
    /**
     * The ptipoflujo
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $ptipoflujo = null;
    /**
     * Constructor method for wsconvemovilidad
     * @uses Wsconvemovilidad::setPtipoflujo()
     * @param string $ptipoflujo
     */
    public function __construct(?string $ptipoflujo = null)
    {
        $this
            ->setPtipoflujo($ptipoflujo);
    }
    /**
     * Get ptipoflujo value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPtipoflujo(): ?string
    {
        return $this->ptipoflujo ?? null;
    }
    /**
     * Set ptipoflujo value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $ptipoflujo
     * @return \Clases\UA\StructType\Wsconvemovilidad
     */
    public function setPtipoflujo(?string $ptipoflujo = null): self
    {
        // validation for constraint: string
        if (!is_null($ptipoflujo) && !is_string($ptipoflujo)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($ptipoflujo, true), gettype($ptipoflujo)), __LINE__);
        }
        if (is_null($ptipoflujo) || (is_array($ptipoflujo) && empty($ptipoflujo))) {
            unset($this->ptipoflujo);
        } else {
            $this->ptipoflujo = $ptipoflujo;
        }
        
        return $this;
    }
}
