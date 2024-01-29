<?php

return [
    /*
     * Error code oracle
     */

    'ORA-00001' => 'فیلد #field وارد شده تکراری می باشد' ,
    'ORA-02291' => 'مقدار #field وارد شده اشتباه است' ,
    'ORA-01400' => 'فیلد #field الزامیست' ,
    'ORA-01438' => 'تعداد کاراکتر وارد شده بیش از حد مجاز است' ,
    'ORA-01722' => 'مقدار وارد شده معتبر نمی باشد و می بایست عدد باشد' ,
    'ORA-02292' =>  'فیلد #field نامعتبر می باشد' ,

    /*
     * Unique
     */


    //gateway table
    'GATEWAYS_NAME_UK' => 'نام دروازه',
    'GATEWAYS_SERIAL_UK' => 'سریال دروازه',
     'GATEWAYS_FREEWAY_SERIAL_FK'=>'سریال آزاد راه',

    //tsps table
    'TSPS_NAME_UK' => 'نام tsp',
    'TSPS_SERIAL_UK' => 'سریال tsp',
    'SSO_ID_UK' => 'sso_id',

    //vehicle table
    'VEHICLE_VEHICL_CLAS_UK' => 'کلاس خودرو',//؟؟؟؟؟
    'VEHICLES_NAME_UK' => 'نام خودرو',//؟؟؟؟؟

    //call_check_operates table
    'CA_CH_OPERA_TRAVE_OC_ID_UK' => 'شناسه ocr',
    'CA_CH_OPER_TRAV_OC_ID_UK' => 'شناسه ocr',////////////////

    //gateway_vehicles table
    'GATEW_VEHICL_GATEW_SERI_UK' => 'سریال دروازه',//compand 2 column
    'GATE_VEHIC_GATE_SER_UK' => 'سریال دروازه',//compand 2 column

    //issuers table
    'ISSUERS_SSO_ID_UK' => 'شناسه کاربر',

    //providers table
    'PROVIDERS_NAME_UK' => 'نام',
    'PROVIDERS_SSO_ID_UK' => 'شناسه کاربر',

    //self_declarations table
    'SEL_DECLARATION_OC_ID_UK' => 'شناسه ocr',
    'SE_DECLARATIO_OC_ID_UK' => 'شناسه ocr',////////////

    //toll_prices table
    'TO_PRI_GATE_SER_VEHI_CL_UK' => 'سریال در وازه یا کلاس خودرو',//compand 2 column
    'TO_PR_GAT_SE_VEH_CL_UK' => ' سریال در وازه یا کلاس خودرو  یا تاریخ اعمال',//compand 2 column ////////////////
    'TOL_PRICE_PRODUC_ID_UK' => 'شناسه محصول',

    //traverser_issuers table
    'TRAVERSE_ISSUER_SS_ID_UK' => 'شناسه کاربر',
    'TRAVERS_ISSUE_SS_ID_UK' => 'شناسه کاربر',
    'TRAVERS_LICENS_LICEN_UK' => 'شناسه کاربر',


    //traverser_license table
    'TRAVERS_LICENS_LICEN_UK' => 'پلاک خودرو',

    //traverser_ocrs table
    'TRAVER_LICEN_SS_ID_LICE_UK' => 'شناسه کاربر یا پلاک',//compand 2 column

    //tsp_configs table
    'TS_CO_CA_SE_TS_SE_GA_SE_UK' => 'سریال دوربین',//compand 3 column

    //unassigned_tags table
    'UNASSIGNE_TAG_LICENS_UK' => 'پلاک',
    'UNASSIGNE_TAG_TA_SERIA_UK' => 'سریال تگ',

    //traverser_state table
    'TRAVERSE_STATE_SS_ID_UK' => 'شناسه کاربر',

    //pod_business table
    'PO_BUSINESSE_SERIA_UK' => 'سریال کسب و کار',
    'PO_BUSINESS_BUSINE_ID_UK' => 'شناسه کسب و کار',
    'PO_BUSINESS_SSO_ID' => 'شناسه sso',


    //license_tag table
    'LICENS_TAG_LICENS_UK' => 'پلاک خودرو',



    /*
     * foreign keys
     */

    //call_check_operates table
    'CA_CHE_OPERAT_TS_SERI_FK' => 'سریال tsp',
    'CA_CH_OPERA_GATE_SER_FK' => 'سریال دروازه',
    'CA_CH_OPERA_TRAVE_OC_ID_FK' => 'شناسه ocr',
    'CA_CH_OPER_TRAV_OC_ID_FK' => 'شناسه ocr',///////////////

    //gateway_vehicles table
    'GATEW_VEHICL_GATEW_SERI_FK' => 'سریال دروازه',
    'GATE_VEHIC_GATE_SER_FK' => 'سریال دروازه',/////////////

    //gateway table
    'GATEWAYS_TSP_SERIAL_FK' => 'سریال tsp',

    //self_declaration table
    'SE_DECLARATIO_PROVID_ID_FK' => 'شناسه سرویس دهنده',
    'SE_DECLARATIO_VEHIC_CLA_FK' => 'کلاس خودرو',
    'SE_DECLARATI_GATE_SER_FK' => 'سریال دروازه',
    'SE_DECLARATIO_LICEN_FK'=>'پلاک خودرو',
    'SE_DECLARATI_VEHI_CL_FK'=>'کلاس خودرو',
    'SE_DECLARATIO_OC_ID_FK'=>'شناسه ocr',

    //toll_prices table
    'TOL_PRICE_GATEWA_SERIA_FK' => 'سریال دروازه',
    'TO_PRIC_GATEW_SERI_FK' => 'سریال دروازه',//////////////////
    'TOL_PRICE_VEHICL_CLAS_FK' => 'کلاس خودرو',
    'TO_PRIC_VEHIC_CLA_FK' => 'کلاس خودرو',

    //traverse_ocrs table
    'TRAVERS_OCR_TS_SERIA_FK' => 'سریال tsp',
    'TRAVER_OC_GATEW_SERI_FK' => 'سریال دروازه',
    'TRAVER_OC_VEHIC_CLA_FK' => 'کلاس خودرو',

    //traverser_delegation_uses table
    'TRAVE_DELEGA_US_GAT_SE_FK' => 'سریال دروازه',

    //traverser_state table
    'TRAVERSE_STATE_SS_ID_FK' => 'شناسه کاربر',
    'TS_CONFIG_GATEWA_SERIA_FK' => 'سریال دروازه',
    'TS_CONFIG_TS_SERIA_FK' => 'سریال tsp',

    //tsp_configs table
    'GATEW_SHAR_BUSINE_ID_FK' => 'شناسه کسب و کار',
    'GAT_SH_BUSI_ID_GAT_SE_UK' => 'شناسه کسب و کار یا سریال دروازه' ,
    'GATEW_SHAR_GATEW_SERI_FK' =>  'سریال دروازه',
    'TS_CONFI_GATEW_SERI_FK' =>  'سریال دروازه',


    //operators table
    'OPERATORS_USER_ID_UK' => 'شناسه کاربر',
    'OPERATORS_SSO_ID_UK' => 'شناسه sso',
    'OPERATOR_TS_SERIA_FK' => 'شناسه tsp',

    //reject_ocrs table
    'REJE_OC_TRAVER_OC_ID_UK' => 'شناسه تردد',


    //yellow_ocrs table
    'YELLOW_OCRS_OCR_ID_UK' => 'شناسه تردد',

    //pay_back table
    'PAY_BACK_LICENSE_UK' => 'پلاک خودرو',

    //discount_package table
    'DISCO_PACKA_PACK_NA_UK' => 'نام بسته',

    //discount_package_gateways table
    'DISC_PAC_GATE_GAT_SE_FK' => 'سریال دروازه',

    //freeways table
    'FREEWAYS_SERIAL_UK' => 'سریال آزاد راه',
    'FREEWAYS_NAME_UK' => 'نام آزاد راه',
    'FREEWAYS_TSP_FK' => 'سریال tsp',
    'FREEWAYS_COMPANY_FK' => 'سریال شرکت آزادراهی',

    //segments table
//    'SEGMENTS_SERIAL_UK' => 'سریال قطعه',
//    'SEGMENTS_NAME_UK' => 'نام قطعه',
//    'SEGMENT_FREEWA_SERIA_FK' =>'سریال آزاد راه',
//    'GATEW_SEGMENT_SERIA_FK' =>'سریال قطعه',
//    ORETCS2_GATEWAYS_SERIAL_UK

    //toll_exemption table
    'TOL_EXEMPTION_LICENS_UK' => 'پلاک',

    /*
    * Exception
    */

    'undefinedError' => 'بروز خطای سیستمی',
    'undefinedService' => 'سرویس مورد نظر یافت نشد',
];
