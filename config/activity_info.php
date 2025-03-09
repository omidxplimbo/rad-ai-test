<?php
return [
    'enable'=>[
        'content_enable_user_list',
        'content_enable_user_show',
        'content_enable_list',
        'content_edit_enable',
        'content_edit_enable_entityId',
        'content_by_content_unique_id_enable',
        'content_edit_enable',

        'service_market_edit_enable',
        'service_market_enable_list',
        'v2_service_edit_enable',
        'v2_service_enable_lists',

        'product_enable_list',
        'product_enable_user_list',
        'product_enable_user_activity_list',

        'product_enable_edit',
        'product_enable_user_activity_edit',
        'product_enable_by_entity_edit',
        'product_enable_by_unique_id_edit',

        'sub_product_enable_manage_list',
        'sub_product_enable_list',
    ],
    'manage'=>[
        'content_manage_lists',
        'content_manage_lists_my',
        'content_lists',
        'content_edit',
        'content_manage_draft_lists',
        'content_draft_lists',
        'content_draft_edit',
        'by_content_unique_id',
        'by_draft_unique_id',

        'product_manage',// /manage
        'product_manage_all',// /all
        'product_manage_lists',//   /
        'product_lists',//  /uid

        /*
         *  The activityInfo filter does not exist in show product routes. Therefore, this filter is not supported in these routes.
         *  api/core/products/activity-info-test/220381
         *  api/core/products/manage/220381
         */
        'product_manage_edit',//   /manage/eid
        'product_edit',// /uid/eid
    ],
];
