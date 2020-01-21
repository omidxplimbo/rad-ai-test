#!/usr/bin/env bash


echo "Please enter a project name(sepandar => s,avand => a,all => all):"
read type
case $type in
	    "all")
    /var/www/html/radapi/vendor/zircote/swagger-php/bin/swagger \
--output /var/www/html \

	;;
    "s" | "S")
    /var/www/html/radapi/vendor/zircote/swagger-php/bin/swagger \
/var/www/html/radapi/spod_cms_services/packages/traverser_state \
/var/www/html/radapi/spod_cms_services/packages/toll_price \
/var/www/html/radapi/spod_cms_services/packages/traverse_ocr \
/var/www/html/radapi/spod_cms_services/packages/license_tag \
/var/www/html/radapi/spod_cms_services/packages/call_check_operate \
/var/www/html/radapi/spod_cms_services/packages/gateway_vehicle \
/var/www/html/radapi/spod_cms_services/packages/gateway_share \
/var/www/html/radapi/spod_cms_services/packages/traverser \
/var/www/html/radapi/spod_cms_services/packages/pod_business \
/var/www/html/radapi/spod_cms_services/packages/operator_package \
/var/www/html/radapi/spod_cms_services/packages/assigned_operator_package \
/var/www/html/radapi/spod_cms_services/packages/operator \
/var/www/html/radapi/spod_cms_services/packages/captcha \
/var/www/html/radapi/spod_cms_services/packages/reject_ocr \
/var/www/html/radapi/spod_cms_services/packages/assign_discount \
/var/www/html/radapi/spod_cms_services/packages/discount_package \
/var/www/html/radapi/spod_cms_services/packages/pay_back \
/var/www/html/radapi/spod_cms_services/packages/check_operate_sharing \
/var/www/html/radapi/spod_cms_services/packages/check_operate_classification \
/var/www/html/radapi/spod_cms_services/packages/report \
/var/www/html/radapi/spod_cms_services/packages/freeway \
/var/www/html/radapi/spod_cms_services/packages/toll_exemption \
/var/www/html/radapi/spod_cms_services/packages/config \
--output /var/www/html \

mv /var/www/html/swagger.json /var/www/html/swagger_sepandar.json
	;;
	    "a" | "A")
    /var/www/html/radapi/vendor/zircote/swagger-php/bin/swagger \
/var/www/html/radapi/spod_cms_services/packages/traverser_state \
--output /var/www/html \

mv /var/www/html/swagger.json /var/www/html/swagger_avand.json
	;;
esac

#    "swagger": "2.0",
#    "info": {
#        "title": "RAD API",
#        "description": "",
#        "termsOfService": "",
#        "version": ""
#    },
#    "host": "api.radapi.test",
#    "basePath": "/api/cms",
#    "schemes": [
#        "http"
#    ],
#    "consumes": [
#        "application/json"
#    ],
#    "produces": [
#        "application/json"
#    ],
#    "paths": {
