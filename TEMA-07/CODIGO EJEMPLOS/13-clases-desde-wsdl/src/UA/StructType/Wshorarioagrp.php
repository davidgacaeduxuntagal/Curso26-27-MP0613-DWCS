<?php

declare(strict_types=1);

namespace Clases\UA\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for wshorarioagrp StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class Wshorarioagrp extends AbstractStructBase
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
     * The pagrupa
     * Meta information extracted from the WSDL
     * - maxOccurs: 1
     * - minOccurs: 0
     * @var string|null
     */
    protected ?string $pagrupa = null;
    /**
     * Constructor method for wshorarioagrp
     * @uses Wshorarioagrp::setPlengua()
     * @uses Wshorarioagrp::setPcurso()
     * @uses Wshorarioagrp::setPagrupa()
     * @param string $plengua
     * @param string $pcurso
     * @param string $pagrupa
     */
    public function __construct(?string $plengua = null, ?string $pcurso = null, ?string $pagrupa = null)
    {
        $this
            ->setPlengua($plengua)
            ->setPcurso($pcurso)
            ->setPagrupa($pagrupa);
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
     * @return \Clases\UA\StructType\Wshorarioagrp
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
     * @return \Clases\UA\StructType\Wshorarioagrp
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
     * Get pagrupa value
     * An additional test has been added (isset) before returning the property value as
     * this property may have been unset before, due to the fact that this property is
     * removable from the request (nillable=true+minOccurs=0)
     * @return string|null
     */
    public function getPagrupa(): ?string
    {
        return $this->pagrupa ?? null;
    }
    /**
     * Set pagrupa value
     * This property is removable from request (nillable=true+minOccurs=0), therefore
     * if the value assigned to this property is null, it is removed from this object
     * @param string $pagrupa
     * @return \Clases\UA\StructType\Wshorarioagrp
     */
    public function setPagrupa(?string $pagrupa = null): self
    {
        // validation for constraint: string
        if (!is_null($pagrupa) && !is_string($pagrupa)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($pagrupa, true), gettype($pagrupa)), __LINE__);
        }
        if (is_null($pagrupa) || (is_array($pagrupa) && empty($pagrupa))) {
            unset($this->pagrupa);
        } else {
            $this->pagrupa = $pagrupa;
        }
        
        return $this;
    }
}
