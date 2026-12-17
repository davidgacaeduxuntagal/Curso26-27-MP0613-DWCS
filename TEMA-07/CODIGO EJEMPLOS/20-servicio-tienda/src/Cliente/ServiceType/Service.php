<?php

declare(strict_types=1);

namespace Clases\Cliente\ServiceType;

use SoapFault;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for all operations
 * @subpackage Services
 */
class Service extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named getPvp
     * Meta information extracted from the WSDL
     * - documentation: Obtiene el PVP de un producto a partir de su código.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param string $codP
     * @return float|bool
     */
    public function getPvp($codP)
    {
        try {
            $this->setResult($resultGetPvp = $this->getSoapClient()->__soapCall('getPvp', [
                $codP,
            ], [], [], $this->outputHeaders));
        
            return $resultGetPvp;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named getStock
     * Meta information extracted from the WSDL
     * - documentation: Devuelve el número de unidades de un producto que hay en una tienda.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param string $codP
     * @param string $codT
     * @return int|bool
     */
    public function getStock($codP, $codT)
    {
        try {
            $this->setResult($resultGetStock = $this->getSoapClient()->__soapCall('getStock', [
                $codP,
                $codT,
            ], [], [], $this->outputHeaders));
        
            return $resultGetStock;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named getFamilias
     * Meta information extracted from the WSDL
     * - documentation: Devuelve un array con los códigos de todas las familias.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @return Array|bool
     */
    public function getFamilias()
    {
        try {
            $this->setResult($resultGetFamilias = $this->getSoapClient()->__soapCall('getFamilias', [], [], [], $this->outputHeaders));
        
            return $resultGetFamilias;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named getProductosFamilia
     * Meta information extracted from the WSDL
     * - documentation: Devuelve un array con los nombres de los productos de una familia.
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param string $codF
     * @return Array|bool
     */
    public function getProductosFamilia($codF)
    {
        try {
            $this->setResult($resultGetProductosFamilia = $this->getSoapClient()->__soapCall('getProductosFamilia', [
                $codF,
            ], [], [], $this->outputHeaders));
        
            return $resultGetProductosFamilia;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named getProductos
     * Meta information extracted from the WSDL
     * - documentation: Devuelve los productos de una familia con todos sus datos (id, nombre corto, nombre, PVP y familia).
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param string $codF
     * @return \Clases\Cliente\StructType\Clases_Producto[]|bool
     */
    public function getProductos($codF)
    {
        try {
            $this->setResult($resultGetProductos = $this->getSoapClient()->__soapCall('getProductos', [
                $codF,
            ], [], [], $this->outputHeaders));
        
            return $resultGetProductos;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Returns the result
     * @see AbstractSoapClientBase::getResult()
     * @return Array|float|int|\Clases\Cliente\StructType\Clases_Producto[]
     */
    public function getResult()
    {
        return parent::getResult();
    }
}
