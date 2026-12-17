<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ClaseDptoCen StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ClaseDptoCen extends AbstractStructBase
{
    /**
     * The codcen
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $codcen = null;
    /**
     * The coddep
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $coddep = null;
    /**
     * The nomdep
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $nomdep = null;
    /**
     * The emaildep
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $emaildep = null;
    /**
     * Constructor method for ClaseDptoCen
     * @uses ClaseDptoCen::setCodcen()
     * @uses ClaseDptoCen::setCoddep()
     * @uses ClaseDptoCen::setNomdep()
     * @uses ClaseDptoCen::setEmaildep()
     * @param string $codcen
     * @param string $coddep
     * @param string $nomdep
     * @param string $emaildep
     */
    public function __construct(?string $codcen = null, ?string $coddep = null, ?string $nomdep = null, ?string $emaildep = null)
    {
        $this
            ->setCodcen($codcen)
            ->setCoddep($coddep)
            ->setNomdep($nomdep)
            ->setEmaildep($emaildep);
    }
    /**
     * Get codcen value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCodcen(): ?string
    {
        return $this->codcen ?? null;
    }
    /**
     * Set codcen value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $codcen
     * @return \Clases\UA\StructType\ClaseDptoCen
     */
    public function setCodcen(?string $codcen = null): self
    {
        // validation for constraint: string
        if (!is_null($codcen) && !is_string($codcen)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($codcen, true), gettype($codcen)), __LINE__);
        }
        if (is_null($codcen) || (is_array($codcen) && empty($codcen))) {
            unset($this->codcen);
        } else {
            $this->codcen = $codcen;
        }
        
        return $this;
    }
    /**
     * Get coddep value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getCoddep(): ?string
    {
        return $this->coddep ?? null;
    }
    /**
     * Set coddep value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $coddep
     * @return \Clases\UA\StructType\ClaseDptoCen
     */
    public function setCoddep(?string $coddep = null): self
    {
        // validation for constraint: string
        if (!is_null($coddep) && !is_string($coddep)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($coddep, true), gettype($coddep)), __LINE__);
        }
        if (is_null($coddep) || (is_array($coddep) && empty($coddep))) {
            unset($this->coddep);
        } else {
            $this->coddep = $coddep;
        }
        
        return $this;
    }
    /**
     * Get nomdep value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getNomdep(): ?string
    {
        return $this->nomdep ?? null;
    }
    /**
     * Set nomdep value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $nomdep
     * @return \Clases\UA\StructType\ClaseDptoCen
     */
    public function setNomdep(?string $nomdep = null): self
    {
        // validation for constraint: string
        if (!is_null($nomdep) && !is_string($nomdep)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($nomdep, true), gettype($nomdep)), __LINE__);
        }
        if (is_null($nomdep) || (is_array($nomdep) && empty($nomdep))) {
            unset($this->nomdep);
        } else {
            $this->nomdep = $nomdep;
        }
        
        return $this;
    }
    /**
     * Get emaildep value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getEmaildep(): ?string
    {
        return $this->emaildep ?? null;
    }
    /**
     * Set emaildep value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $emaildep
     * @return \Clases\UA\StructType\ClaseDptoCen
     */
    public function setEmaildep(?string $emaildep = null): self
    {
        // validation for constraint: string
        if (!is_null($emaildep) && !is_string($emaildep)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($emaildep, true), gettype($emaildep)), __LINE__);
        }
        if (is_null($emaildep) || (is_array($emaildep) && empty($emaildep))) {
            unset($this->emaildep);
        } else {
            $this->emaildep = $emaildep;
        }
        
        return $this;
    }
}
