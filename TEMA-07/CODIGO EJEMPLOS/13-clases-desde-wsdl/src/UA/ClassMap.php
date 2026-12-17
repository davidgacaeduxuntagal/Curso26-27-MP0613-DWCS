<?php

declare(strict_types=1);

namespace Clases\UA;

/**
 * Class which returns the class map definition
 */
class ClassMap
{
    /**
     * Returns the mapping between the WSDL Structs and generated Structs' classes
     * This array is sent to the \SoapClient when calling the WS
     * @return string[]
     */
    final public static function get(): array
    {
        return [
            'wsagrupaciones' => '\\Clases\\UA\\StructType\\Wsagrupaciones',
            'wsagrupacionesResponse' => '\\Clases\\UA\\StructType\\WsagrupacionesResponse',
            'ArrayOfClaseAgrupaciones' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseAgrupaciones',
            'ClaseAgrupaciones' => '\\Clases\\UA\\StructType\\ClaseAgrupaciones',
            'wsfechaexamenesasi' => '\\Clases\\UA\\StructType\\Wsfechaexamenesasi',
            'wsfechaexamenesasiResponse' => '\\Clases\\UA\\StructType\\WsfechaexamenesasiResponse',
            'ArrayOfClaseFechaExamenesAsi' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseFechaExamenesAsi',
            'ClaseFechaExamenesAsi' => '\\Clases\\UA\\StructType\\ClaseFechaExamenesAsi',
            'wsfechaexamenesasitotal' => '\\Clases\\UA\\StructType\\Wsfechaexamenesasitotal',
            'wsfechaexamenesasitotalResponse' => '\\Clases\\UA\\StructType\\WsfechaexamenesasitotalResponse',
            'ArrayOfClaseFechaExamenesAsiTotal' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseFechaExamenesAsiTotal',
            'ClaseFechaExamenesAsiTotal' => '\\Clases\\UA\\StructType\\ClaseFechaExamenesAsiTotal',
            'wsfechaexamenesasinue' => '\\Clases\\UA\\StructType\\Wsfechaexamenesasinue',
            'wsfechaexamenesasinueResponse' => '\\Clases\\UA\\StructType\\WsfechaexamenesasinueResponse',
            'ArrayOfClaseFechaExamenesAsiNue' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseFechaExamenesAsiNue',
            'ClaseFechaExamenesAsiNue' => '\\Clases\\UA\\StructType\\ClaseFechaExamenesAsiNue',
            'wsfechaexamenesplan' => '\\Clases\\UA\\StructType\\Wsfechaexamenesplan',
            'wsfechaexamenesplanResponse' => '\\Clases\\UA\\StructType\\WsfechaexamenesplanResponse',
            'ArrayOfClaseFechaExamenesPlan' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseFechaExamenesPlan',
            'ClaseFechaExamenesPlan' => '\\Clases\\UA\\StructType\\ClaseFechaExamenesPlan',
            'wsasidepto' => '\\Clases\\UA\\StructType\\Wsasidepto',
            'wsasideptoResponse' => '\\Clases\\UA\\StructType\\WsasideptoResponse',
            'ArrayOfClaseAsiDepto' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseAsiDepto',
            'ClaseAsiDepto' => '\\Clases\\UA\\StructType\\ClaseAsiDepto',
            'wsdatosasig' => '\\Clases\\UA\\StructType\\Wsdatosasig',
            'wsdatosasigResponse' => '\\Clases\\UA\\StructType\\WsdatosasigResponse',
            'ArrayOfClaseDatosAsig' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseDatosAsig',
            'ClaseDatosAsig' => '\\Clases\\UA\\StructType\\ClaseDatosAsig',
            'wshorarioagrp' => '\\Clases\\UA\\StructType\\Wshorarioagrp',
            'wshorarioagrpResponse' => '\\Clases\\UA\\StructType\\WshorarioagrpResponse',
            'ArrayOfClaseHorarioAgrp' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseHorarioAgrp',
            'ClaseHorarioAgrp' => '\\Clases\\UA\\StructType\\ClaseHorarioAgrp',
            'wshorarios' => '\\Clases\\UA\\StructType\\Wshorarios',
            'wshorariosResponse' => '\\Clases\\UA\\StructType\\WshorariosResponse',
            'ArrayOfClaseHorarios' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseHorarios',
            'ClaseHorarios' => '\\Clases\\UA\\StructType\\ClaseHorarios',
            'wstitulosuni' => '\\Clases\\UA\\StructType\\Wstitulosuni',
            'wstitulosuniResponse' => '\\Clases\\UA\\StructType\\WstitulosuniResponse',
            'ArrayOfClaseTitulosUni' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseTitulosUni',
            'ClaseTitulosUni' => '\\Clases\\UA\\StructType\\ClaseTitulosUni',
            'wsdatosplan' => '\\Clases\\UA\\StructType\\Wsdatosplan',
            'wsdatosplanResponse' => '\\Clases\\UA\\StructType\\WsdatosplanResponse',
            'ArrayOfClaseDatosPlan' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseDatosPlan',
            'ClaseDatosPlan' => '\\Clases\\UA\\StructType\\ClaseDatosPlan',
            'wsplanesasig' => '\\Clases\\UA\\StructType\\Wsplanesasig',
            'wsplanesasigResponse' => '\\Clases\\UA\\StructType\\WsplanesasigResponse',
            'ArrayOfClasePlanesAsig' => '\\Clases\\UA\\ArrayType\\ArrayOfClasePlanesAsig',
            'ClasePlanesAsig' => '\\Clases\\UA\\StructType\\ClasePlanesAsig',
            'wsplanesdep' => '\\Clases\\UA\\StructType\\Wsplanesdep',
            'wsplanesdepResponse' => '\\Clases\\UA\\StructType\\WsplanesdepResponse',
            'ArrayOfClasePlanesDep' => '\\Clases\\UA\\ArrayType\\ArrayOfClasePlanesDep',
            'ClasePlanesDep' => '\\Clases\\UA\\StructType\\ClasePlanesDep',
            'wsdptoasig' => '\\Clases\\UA\\StructType\\Wsdptoasig',
            'wsdptoasigResponse' => '\\Clases\\UA\\StructType\\WsdptoasigResponse',
            'ArrayOfClaseDptoAsig' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseDptoAsig',
            'ClaseDptoAsig' => '\\Clases\\UA\\StructType\\ClaseDptoAsig',
            'wsareasdpto' => '\\Clases\\UA\\StructType\\Wsareasdpto',
            'wsareasdptoResponse' => '\\Clases\\UA\\StructType\\WsareasdptoResponse',
            'ArrayOfClaseAreasDpto' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseAreasDpto',
            'ClaseAreasDpto' => '\\Clases\\UA\\StructType\\ClaseAreasDpto',
            'wsdptocen' => '\\Clases\\UA\\StructType\\Wsdptocen',
            'wsdptocenResponse' => '\\Clases\\UA\\StructType\\WsdptocenResponse',
            'ArrayOfClaseDptoCen' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseDptoCen',
            'ClaseDptoCen' => '\\Clases\\UA\\StructType\\ClaseDptoCen',
            'wsasiplan' => '\\Clases\\UA\\StructType\\Wsasiplan',
            'wsasiplanResponse' => '\\Clases\\UA\\StructType\\WsasiplanResponse',
            'ArrayOfClaseAsiPlan' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseAsiPlan',
            'ClaseAsiPlan' => '\\Clases\\UA\\StructType\\ClaseAsiPlan',
            'wscalificaciones' => '\\Clases\\UA\\StructType\\Wscalificaciones',
            'wscalificacionesResponse' => '\\Clases\\UA\\StructType\\WscalificacionesResponse',
            'ArrayOfClaseCalificaciones' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseCalificaciones',
            'ClaseCalificaciones' => '\\Clases\\UA\\StructType\\ClaseCalificaciones',
            'wsconvocatorias' => '\\Clases\\UA\\StructType\\Wsconvocatorias',
            'wsconvocatoriasResponse' => '\\Clases\\UA\\StructType\\WsconvocatoriasResponse',
            'ArrayOfClaseConvocatorias' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseConvocatorias',
            'ClaseConvocatorias' => '\\Clases\\UA\\StructType\\ClaseConvocatorias',
            'wsgruposasi' => '\\Clases\\UA\\StructType\\Wsgruposasi',
            'wsgruposasiResponse' => '\\Clases\\UA\\StructType\\WsgruposasiResponse',
            'ArrayOfClaseGrupoAsi' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseGrupoAsi',
            'ClaseGrupoAsi' => '\\Clases\\UA\\StructType\\ClaseGrupoAsi',
            'wsconvemovilidad' => '\\Clases\\UA\\StructType\\Wsconvemovilidad',
            'wsconvemovilidadResponse' => '\\Clases\\UA\\StructType\\WsconvemovilidadResponse',
            'ArrayOfClaseConveMovilidad' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseConveMovilidad',
            'ClaseConveMovilidad' => '\\Clases\\UA\\StructType\\ClaseConveMovilidad',
            'wstitulospropiosuni' => '\\Clases\\UA\\StructType\\Wstitulospropiosuni',
            'wstitulospropiosuniResponse' => '\\Clases\\UA\\StructType\\WstitulospropiosuniResponse',
            'ArrayOfClaseTitulosPropiosUni' => '\\Clases\\UA\\ArrayType\\ArrayOfClaseTitulosPropiosUni',
            'ClaseTitulosPropiosUni' => '\\Clases\\UA\\StructType\\ClaseTitulosPropiosUni',
            'wsreqidiomab1plan' => '\\Clases\\UA\\StructType\\Wsreqidiomab1plan',
            'wsreqidiomab1planResponse' => '\\Clases\\UA\\StructType\\Wsreqidiomab1planResponse',
            'ClaseReqidiomab1plan' => '\\Clases\\UA\\StructType\\ClaseReqidiomab1plan',
        ];
    }
}
