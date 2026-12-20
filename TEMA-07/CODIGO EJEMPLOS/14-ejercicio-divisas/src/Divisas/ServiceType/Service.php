<?php

declare(strict_types=1);

namespace Clases\Divisas\ServiceType;

use SoapFault;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for all operations
 * @subpackage Services
 */
class Service extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named ISOCodesDetailed
     * Meta information extracted from the WSDL
     * - documentation: Detailed list of codes.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ISOCodesDetailed $parameters
     * @return \Clases\Divisas\StructType\ISOCodesDetailedResponse|bool
     */
    public function ISOCodesDetailed(\Clases\Divisas\StructType\ISOCodesDetailed $parameters)
    {
        try {
            $this->setResult($resultISOCodesDetailed = $this->getSoapClient()->__soapCall('ISOCodesDetailed', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultISOCodesDetailed;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ISOCodes
     * Meta information extracted from the WSDL
     * - documentation: List of the latest available ISO codes. Based on latest published rates.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ISOCodes $parameters
     * @return \Clases\Divisas\StructType\ISOCodesResponse|bool
     */
    public function ISOCodes(\Clases\Divisas\StructType\ISOCodes $parameters)
    {
        try {
            $this->setResult($resultISOCodes = $this->getSoapClient()->__soapCall('ISOCodes', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultISOCodes;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ExchangeRatesLatestByISO
     * Meta information extracted from the WSDL
     * - documentation: Retrieves latest rates of the specified ISO, will return single line. Includes trend. Check ISO Codes method for all available codes.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ExchangeRatesLatestByISO $parameters
     * @return \Clases\Divisas\StructType\ExchangeRatesLatestByISOResponse|bool
     */
    public function ExchangeRatesLatestByISO(\Clases\Divisas\StructType\ExchangeRatesLatestByISO $parameters)
    {
        try {
            $this->setResult($resultExchangeRatesLatestByISO = $this->getSoapClient()->__soapCall('ExchangeRatesLatestByISO', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultExchangeRatesLatestByISO;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ExchangeRatesByDateByISO
     * Meta information extracted from the WSDL
     * - documentation: Retrieves latest rates of the specified date and ISO, will return single line. Includes trend. Check ISO Codes method for all available codes.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ExchangeRatesByDateByISO $parameters
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateByISOResponse|bool
     */
    public function ExchangeRatesByDateByISO(\Clases\Divisas\StructType\ExchangeRatesByDateByISO $parameters)
    {
        try {
            $this->setResult($resultExchangeRatesByDateByISO = $this->getSoapClient()->__soapCall('ExchangeRatesByDateByISO', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultExchangeRatesByDateByISO;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ExchangeRatesByDate
     * Meta information extracted from the WSDL
     * - documentation: Retrieves all available rates of the specified date. Includes trend.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ExchangeRatesByDate $parameters
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateResponse|bool
     */
    public function ExchangeRatesByDate(\Clases\Divisas\StructType\ExchangeRatesByDate $parameters)
    {
        try {
            $this->setResult($resultExchangeRatesByDate = $this->getSoapClient()->__soapCall('ExchangeRatesByDate', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultExchangeRatesByDate;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ExchangeRatesLatest
     * Meta information extracted from the WSDL
     * - documentation: Retrieves the lastest published rates. Includes trend. Recommended for Web sites integration.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ExchangeRatesLatest $parameters
     * @return \Clases\Divisas\StructType\ExchangeRatesLatestResponse|bool
     */
    public function ExchangeRatesLatest(\Clases\Divisas\StructType\ExchangeRatesLatest $parameters)
    {
        try {
            $this->setResult($resultExchangeRatesLatest = $this->getSoapClient()->__soapCall('ExchangeRatesLatest', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultExchangeRatesLatest;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named ExchangeRatesByDateRangeByISO
     * Meta information extracted from the WSDL
     * - documentation: Retrieves rates for the specified period for comma separated ISO codes list.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISO $parameters
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResponse|bool
     */
    public function ExchangeRatesByDateRangeByISO(\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISO $parameters)
    {
        try {
            $this->setResult($resultExchangeRatesByDateRangeByISO = $this->getSoapClient()->__soapCall('ExchangeRatesByDateRangeByISO', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultExchangeRatesByDateRangeByISO;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Returns the result
     * @see AbstractSoapClientBase::getResult()
     * @return \Clases\Divisas\StructType\ExchangeRatesByDateByISOResponse|\Clases\Divisas\StructType\ExchangeRatesByDateRangeByISOResponse|\Clases\Divisas\StructType\ExchangeRatesByDateResponse|\Clases\Divisas\StructType\ExchangeRatesLatestByISOResponse|\Clases\Divisas\StructType\ExchangeRatesLatestResponse|\Clases\Divisas\StructType\ISOCodesDetailedResponse|\Clases\Divisas\StructType\ISOCodesResponse
     */
    public function getResult()
    {
        return parent::getResult();
    }
}
