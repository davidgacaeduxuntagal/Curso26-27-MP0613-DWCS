<?php

declare(strict_types=1);

namespace Clases\UA\ServiceType;

use SoapFault;
use WsdlToPhp\PackageBase\AbstractSoapClientBase;

/**
 * This class stands for all operations
 * @subpackage Services
 */
class Service extends AbstractSoapClientBase
{
    /**
     * Method to call the operation originally named wsagrupaciones
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsagrupaciones $parameters
     * @return \Clases\UA\StructType\WsagrupacionesResponse|bool
     */
    public function wsagrupaciones(\Clases\UA\StructType\Wsagrupaciones $parameters)
    {
        try {
            $this->setResult($resultWsagrupaciones = $this->getSoapClient()->__soapCall('wsagrupaciones', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsagrupaciones;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsfechaexamenesasi
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsfechaexamenesasi $parameters
     * @return \Clases\UA\StructType\WsfechaexamenesasiResponse|bool
     */
    public function wsfechaexamenesasi(\Clases\UA\StructType\Wsfechaexamenesasi $parameters)
    {
        try {
            $this->setResult($resultWsfechaexamenesasi = $this->getSoapClient()->__soapCall('wsfechaexamenesasi', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsfechaexamenesasi;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsfechaexamenesasitotal
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsfechaexamenesasitotal $parameters
     * @return \Clases\UA\StructType\WsfechaexamenesasitotalResponse|bool
     */
    public function wsfechaexamenesasitotal(\Clases\UA\StructType\Wsfechaexamenesasitotal $parameters)
    {
        try {
            $this->setResult($resultWsfechaexamenesasitotal = $this->getSoapClient()->__soapCall('wsfechaexamenesasitotal', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsfechaexamenesasitotal;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsfechaexamenesasinue
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsfechaexamenesasinue $parameters
     * @return \Clases\UA\StructType\WsfechaexamenesasinueResponse|bool
     */
    public function wsfechaexamenesasinue(\Clases\UA\StructType\Wsfechaexamenesasinue $parameters)
    {
        try {
            $this->setResult($resultWsfechaexamenesasinue = $this->getSoapClient()->__soapCall('wsfechaexamenesasinue', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsfechaexamenesasinue;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsfechaexamenesplan
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsfechaexamenesplan $parameters
     * @return \Clases\UA\StructType\WsfechaexamenesplanResponse|bool
     */
    public function wsfechaexamenesplan(\Clases\UA\StructType\Wsfechaexamenesplan $parameters)
    {
        try {
            $this->setResult($resultWsfechaexamenesplan = $this->getSoapClient()->__soapCall('wsfechaexamenesplan', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsfechaexamenesplan;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsasidepto
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsasidepto $parameters
     * @return \Clases\UA\StructType\WsasideptoResponse|bool
     */
    public function wsasidepto(\Clases\UA\StructType\Wsasidepto $parameters)
    {
        try {
            $this->setResult($resultWsasidepto = $this->getSoapClient()->__soapCall('wsasidepto', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsasidepto;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsdatosasig
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsdatosasig $parameters
     * @return \Clases\UA\StructType\WsdatosasigResponse|bool
     */
    public function wsdatosasig(\Clases\UA\StructType\Wsdatosasig $parameters)
    {
        try {
            $this->setResult($resultWsdatosasig = $this->getSoapClient()->__soapCall('wsdatosasig', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsdatosasig;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wshorarioagrp
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wshorarioagrp $parameters
     * @return \Clases\UA\StructType\WshorarioagrpResponse|bool
     */
    public function wshorarioagrp(\Clases\UA\StructType\Wshorarioagrp $parameters)
    {
        try {
            $this->setResult($resultWshorarioagrp = $this->getSoapClient()->__soapCall('wshorarioagrp', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWshorarioagrp;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wshorarios
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wshorarios $parameters
     * @return \Clases\UA\StructType\WshorariosResponse|bool
     */
    public function wshorarios(\Clases\UA\StructType\Wshorarios $parameters)
    {
        try {
            $this->setResult($resultWshorarios = $this->getSoapClient()->__soapCall('wshorarios', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWshorarios;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wstitulosuni
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wstitulosuni $parameters
     * @return \Clases\UA\StructType\WstitulosuniResponse|bool
     */
    public function wstitulosuni(\Clases\UA\StructType\Wstitulosuni $parameters)
    {
        try {
            $this->setResult($resultWstitulosuni = $this->getSoapClient()->__soapCall('wstitulosuni', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWstitulosuni;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsdatosplan
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsdatosplan $parameters
     * @return \Clases\UA\StructType\WsdatosplanResponse|bool
     */
    public function wsdatosplan(\Clases\UA\StructType\Wsdatosplan $parameters)
    {
        try {
            $this->setResult($resultWsdatosplan = $this->getSoapClient()->__soapCall('wsdatosplan', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsdatosplan;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsplanesasig
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsplanesasig $parameters
     * @return \Clases\UA\StructType\WsplanesasigResponse|bool
     */
    public function wsplanesasig(\Clases\UA\StructType\Wsplanesasig $parameters)
    {
        try {
            $this->setResult($resultWsplanesasig = $this->getSoapClient()->__soapCall('wsplanesasig', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsplanesasig;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsplanesdep
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsplanesdep $parameters
     * @return \Clases\UA\StructType\WsplanesdepResponse|bool
     */
    public function wsplanesdep(\Clases\UA\StructType\Wsplanesdep $parameters)
    {
        try {
            $this->setResult($resultWsplanesdep = $this->getSoapClient()->__soapCall('wsplanesdep', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsplanesdep;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsdptoasig
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsdptoasig $parameters
     * @return \Clases\UA\StructType\WsdptoasigResponse|bool
     */
    public function wsdptoasig(\Clases\UA\StructType\Wsdptoasig $parameters)
    {
        try {
            $this->setResult($resultWsdptoasig = $this->getSoapClient()->__soapCall('wsdptoasig', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsdptoasig;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsareasdpto
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsareasdpto $parameters
     * @return \Clases\UA\StructType\WsareasdptoResponse|bool
     */
    public function wsareasdpto(\Clases\UA\StructType\Wsareasdpto $parameters)
    {
        try {
            $this->setResult($resultWsareasdpto = $this->getSoapClient()->__soapCall('wsareasdpto', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsareasdpto;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsdptocen
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsdptocen $parameters
     * @return \Clases\UA\StructType\WsdptocenResponse|bool
     */
    public function wsdptocen(\Clases\UA\StructType\Wsdptocen $parameters)
    {
        try {
            $this->setResult($resultWsdptocen = $this->getSoapClient()->__soapCall('wsdptocen', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsdptocen;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsasiplan
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsasiplan $parameters
     * @return \Clases\UA\StructType\WsasiplanResponse|bool
     */
    public function wsasiplan(\Clases\UA\StructType\Wsasiplan $parameters)
    {
        try {
            $this->setResult($resultWsasiplan = $this->getSoapClient()->__soapCall('wsasiplan', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsasiplan;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wscalificaciones
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wscalificaciones $parameters
     * @return \Clases\UA\StructType\WscalificacionesResponse|bool
     */
    public function wscalificaciones(\Clases\UA\StructType\Wscalificaciones $parameters)
    {
        try {
            $this->setResult($resultWscalificaciones = $this->getSoapClient()->__soapCall('wscalificaciones', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWscalificaciones;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsconvocatorias
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsconvocatorias $parameters
     * @return \Clases\UA\StructType\WsconvocatoriasResponse|bool
     */
    public function wsconvocatorias(\Clases\UA\StructType\Wsconvocatorias $parameters)
    {
        try {
            $this->setResult($resultWsconvocatorias = $this->getSoapClient()->__soapCall('wsconvocatorias', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsconvocatorias;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsgruposasi
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsgruposasi $parameters
     * @return \Clases\UA\StructType\WsgruposasiResponse|bool
     */
    public function wsgruposasi(\Clases\UA\StructType\Wsgruposasi $parameters)
    {
        try {
            $this->setResult($resultWsgruposasi = $this->getSoapClient()->__soapCall('wsgruposasi', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsgruposasi;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsconvemovilidad
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsconvemovilidad $parameters
     * @return \Clases\UA\StructType\WsconvemovilidadResponse|bool
     */
    public function wsconvemovilidad(\Clases\UA\StructType\Wsconvemovilidad $parameters)
    {
        try {
            $this->setResult($resultWsconvemovilidad = $this->getSoapClient()->__soapCall('wsconvemovilidad', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsconvemovilidad;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wstitulospropiosuni
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wstitulospropiosuni $parameters
     * @return \Clases\UA\StructType\WstitulospropiosuniResponse|bool
     */
    public function wstitulospropiosuni(\Clases\UA\StructType\Wstitulospropiosuni $parameters)
    {
        try {
            $this->setResult($resultWstitulospropiosuni = $this->getSoapClient()->__soapCall('wstitulospropiosuni', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWstitulospropiosuni;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Method to call the operation originally named wsreqidiomab1plan
     * @uses AbstractSoapClientBase::getSoapClient()
     * @uses AbstractSoapClientBase::setResult()
     * @uses AbstractSoapClientBase::saveLastError()
     * @param \Clases\UA\StructType\Wsreqidiomab1plan $parameters
     * @return \Clases\UA\StructType\Wsreqidiomab1planResponse|bool
     */
    public function wsreqidiomab1plan(\Clases\UA\StructType\Wsreqidiomab1plan $parameters)
    {
        try {
            $this->setResult($resultWsreqidiomab1plan = $this->getSoapClient()->__soapCall('wsreqidiomab1plan', [
                $parameters,
            ], [], [], $this->outputHeaders));
        
            return $resultWsreqidiomab1plan;
        } catch (SoapFault $soapFault) {
            $this->saveLastError(__METHOD__, $soapFault);
        
            return false;
        }
    }
    /**
     * Returns the result
     * @see AbstractSoapClientBase::getResult()
     * @return \Clases\UA\StructType\WsagrupacionesResponse|\Clases\UA\StructType\WsareasdptoResponse|\Clases\UA\StructType\WsasideptoResponse|\Clases\UA\StructType\WsasiplanResponse|\Clases\UA\StructType\WscalificacionesResponse|\Clases\UA\StructType\WsconvemovilidadResponse|\Clases\UA\StructType\WsconvocatoriasResponse|\Clases\UA\StructType\WsdatosasigResponse|\Clases\UA\StructType\WsdatosplanResponse|\Clases\UA\StructType\WsdptoasigResponse|\Clases\UA\StructType\WsdptocenResponse|\Clases\UA\StructType\WsfechaexamenesasinueResponse|\Clases\UA\StructType\WsfechaexamenesasiResponse|\Clases\UA\StructType\WsfechaexamenesasitotalResponse|\Clases\UA\StructType\WsfechaexamenesplanResponse|\Clases\UA\StructType\WsgruposasiResponse|\Clases\UA\StructType\WshorarioagrpResponse|\Clases\UA\StructType\WshorariosResponse|\Clases\UA\StructType\WsplanesasigResponse|\Clases\UA\StructType\WsplanesdepResponse|\Clases\UA\StructType\Wsreqidiomab1planResponse|\Clases\UA\StructType\WstitulospropiosuniResponse|\Clases\UA\StructType\WstitulosuniResponse
     */
    public function getResult()
    {
        return parent::getResult();
    }
}
