<?php

return [
    //list foreign Keys sepandar project
    //gateway table
    'GATEWAYS_NAME_UK' => 'نام دروازه',
    'GATEWAYS_SERIAL_UK' => 'سریال دروازه',
    //tsps table
    'TSPS_NAME_UK' => 'نام tsp',
    'TSPS_SERIAL_UK' => 'سریال tsp',
    'SSO_ID_UK' => 'sso_id',
    //vehicle table
    'VEHICLE_VEHICL_CLAS_UK' => 'نوع خودرو',//؟؟
    '-----' => 'کد خودرو',//؟؟؟
    //call_check_operates table
    'CA_CH_OPERA_TRAVE_OC_ID_UK' => 'شناسه ocr',
    //gateway_vehicles table
    'GATEW_VEHICL_GATEW_SERI_UK' => 'سریال در وازه یا کلاس خودرو',//compand 2 column//???????????????/
    //issuers table
    'ISSUERS_SSO_ID_UK' => 'sso_id',
    //providers table
    'PROVIDERS_NAME_UK' => 'نام',
    'PROVIDERS_SSO_ID_UK' => 'sso_id',
    //self_declarations table
    'SEL_DECLARATION_OC_ID_UK' => 'شناسه ocr',
    //toll_prices table
    'TO_PRI_GATE_SER_VEHI_CL_UK' => 'سریال در وازه یا کلاس خودرو',//compand 2 column
    //traverser_issuers table
    'TRAVERSE_ISSUER_SS_ID_UK' => 'sso_id',
    //traverser_ocrs table
    'TRAVER_LICEN_SS_ID_LICE_UK' => 'sso_id یا پلاک',//compand 2 column
    //tsp_configs table
    'TS_CO_CA_SE_TS_SE_GA_SE_UK' => 'sso_id یا پلاک',//compand 3 column
    //unassigned_tags table
    'UNASSIGNE_TAG_LICENS_UK' => 'پلاک',
    'UNASSIGNE_TAG_TA_SERIA_UK' => 'سریال تگ',


     //call_check_operates table
    'CA_CHE_OPERAT_TS_SERI_FK' => '',
    'CA_CH_OPERA_GATE_SER_FK' => '',
    'CA_CH_OPERA_TRAVE_OC_ID_FK' => '',


     //gateway_vehicles table
    'GATEW_VEHICL_GATEW_SERI_FK' => '',

     //gateway table
    'GATEWAYS_TSP_SERIAL_FK' => '',


     //self_declaration table
    'SE_DECLARATIO_PROVID_ID_FK' => '',
    'SE_DECLARATIO_VEHIC_CLA_FK' => '',
    'SE_DECLARATI_GATE_SER_FK' => '',

    //toll_prices table
    'ORET_TOL_PRICE_GATEWA_SERIA_FK' => '',
    'ORET_TOL_PRICE_VEHICL_CLAS_FK' => '',

    //traverse_ocrs table
    'ORET_TRAVERS_OCR_TS_SERIA_FK' => '',
    'ORE_TRAVER_OC_GATEW_SERI_FK' => '',
    'ORE_TRAVER_OC_VEHIC_CLA_FK' => '',


    //traverse_ocrs table
    'OR_TRAVE_DELEGA_US_GAT_SE_FK' => '',
    'ORE_TRAVER_OC_GATEW_SERI_FK' => '',
    'ORE_TRAVER_OC_VEHIC_CLA_FK' => '',

];
