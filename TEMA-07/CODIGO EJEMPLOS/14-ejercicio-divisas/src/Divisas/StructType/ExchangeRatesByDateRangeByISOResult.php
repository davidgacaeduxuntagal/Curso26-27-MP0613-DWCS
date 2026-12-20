<?php

declare(strict_types=1);

namespace Clases\Divisas\StructType;

use InvalidArgumentException;
use WsdlToPhp\PackageBase\AbstractStructBase;

/**
 * This class stands for ExchangeRatesByDateRangeByISOResult StructType
 * @subpackage Structs
 */
#[\AllowDynamicProperties]
class ExchangeRatesByDateRangeByISOResult extends AbstractStructBase
{
    /**
     * The any
     * @var \DOMDocument|string|null
     */
    protected $any;
    /**
     * The namespace
     * Meta information extracted from the WSDL
     * - fixed: http://tempuri.org/ExchangeRatesDS.xsd
     * @var string
     */
    protected string $namespace;
    /**
     * The tableTypeName
     * Meta information extracted from the WSDL
     * - fixed: ExchangeRatesByRangeDataTable
     * @var string
     */
    protected string $tableTypeName;
    /**
     * Constructor method for ExchangeRatesByDateRangeByISOResult
     * @uses ExchangeRatesByDateRangeByISOResult::setAny()
     * @uses ExchangeRatesByDateRangeByISOResult::setNamespace()
     * @uses ExchangeRatesByDateRangeByISOResult::setTableTypeName()
     * @param \DOMDocument|string|null $any
     * @param string $namespace
     * @param string $tableTypeName
     */
    public function __construct($any, string $namespace, string $tableTypeName)
    {
        $this
            ->setAny($any)
            ->setNamespace($namespace)
            ->setTableTypeName($tableTypeName);
    }
    /**
     * Get any value
     * @uses \DOMDocument::loadXML()
     * @param bool $asDomDocument true: returns \DOMDocument, false: returns XML string
     * @return \DOMDocument|string|null
     */
    public function getAny(bool $asDomDocument = false)
    {
        $domDocument = null;
        if (!empty($this->any) && $asDomDocument) {
            $domDocument = new \DOMDocument('1.0', 'UTF-8');
            $domDocument->loadXML($this->any);
        }
        return $asDomDocument ? $domDocument : $this->any;
    }
    /**
     * Set any value
     * @uses \DOMDocument::hasChildNodes()
     * @uses \DOMDocument::saveXML()
     * @uses \DOMNode::item()
     * @param \DOMDocument|string|null $any
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult
     */
    public function setAny($any): self
    {
        // validation for constraint: xml
        if (!is_null($any) && !$any instanceof \DOMDocument && (!is_string($any) || (is_string($any) && (empty($any) || (($anyDoc = new \DOMDocument()) && false === $anyDoc->loadXML($any)))))) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a valid XML string', var_export($any, true)), __LINE__);
        }
        $this->any = ($any instanceof \DOMDocument) ? $any->saveXML($any->hasChildNodes() ? $any->childNodes->item(0) : null) : $any;
        
        return $this;
    }
    /**
     * Get namespace value
     * @return string
     */
    public function getNamespace(): string
    {
        return $this->namespace;
    }
    /**
     * Set namespace value
     * @param string $namespace
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult
     */
    public function setNamespace(string $namespace): self
    {
        // validation for constraint: string
        if (!is_null($namespace) && !is_string($namespace)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($namespace, true), gettype($namespace)), __LINE__);
        }
        $this->namespace = $namespace;
        
        return $this;
    }
    /**
     * Get tableTypeName value
     * @return string
     */
    public function getTableTypeName(): string
    {
        return $this->tableTypeName;
    }
    /**
     * Set tableTypeName value
     * @param string $tableTypeName
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResult
     */
    public function setTableTypeName(string $tableTypeName): self
    {
        // validation for constraint: string
        if (!is_null($tableTypeName) && !is_string($tableTypeName)) {
            throw new InvalidArgumentException(sprintf('Invalid value %s, please provide a string, %s given', var_export($tableTypeName, true), gettype($tableTypeName)), __LINE__);
        }
        $this->tableTypeName = $tableTypeName;
        
        return $this;
    }
}
