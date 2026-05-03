<?php

namespace App\Console\Commands\deprecated;

use Illuminate\Console\Command;
use function config;

class VoucherNewGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'voucherNewGenerator:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected $voucherSuffix  = 80;


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        $businesses = config("businesses");

        foreach ($businesses as $business) {

            $getBusiness =  $this->getBusinessData($business["apiToken"]);

            if ($getBusiness->hasError) {

                echo " \t " . $business["apiToken"] . " Not Found \n ";

                continue;
            }

            $this->voucherGeneratorPerBusiness($business,  $getBusiness->result->id);
        }
    }


    public function voucherGeneratorPerBusiness($business, $businessId)
    {

        $business = (object) $business;

        $voucherCodes = [
            // 'sandaly-peav-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-71vv-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ddob-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vkeb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-6rld-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-sebe-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-6y4l-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ilxq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-o0uz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-1wy4-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-c7a9-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-agyz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-wxb7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xnqi-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k91r-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-tbrx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9vk7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-wldl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kad9-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vhsk-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nmai-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vulk-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-oia9-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-a8c0-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-sie0-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k5t5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dxgx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-sdwp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vf6s-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-uvzr-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ysed-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-mcsa-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-j3q5-' .    $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-epuy-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-610j-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-tufx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-czjy-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-hifj-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k21e-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-x0hg-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-piog-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xkxs-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bigj-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9hiv-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-mofi-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-cwck-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jwgs-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bt9m-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-n26k-' . $this->voucherSuffix . "-" . $businessId,
         //   'sandaly-4qbt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-h6uz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zjve-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jnao-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fseo-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-wkde-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-urh7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-msy4-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-mxfq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9oin-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ubxy-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ndnh-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jibo-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ply2-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-hhxb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bopx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-tpkb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9naz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xcz4-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ttgz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-v6fu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-0lqv-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-y84x-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jfae-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bab3-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-lkh3-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-mnai-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-z1sq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kgva-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-16jw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qtkb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-8vox-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-sgvl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fqqq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-w9j5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-r3v1-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-6xau-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-uajk-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-u90y-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-6st1-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qtc3-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xewd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-tvnl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-v0a6-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fsbr-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-hkpz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-lilu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-uapl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vog8-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-j4mj-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fktv-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qcyx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-l3qh-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-srn2-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-hj15-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-0tei-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bq7k-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ixma-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bxkm-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nv58-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-azmu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-khy5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xtal-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-g69n-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-szxy-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-txvs-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-4rgs-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kk1z-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-imvc-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-gr8j-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-4q3k-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-iaj8-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-hhfs-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-3fwu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jisd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-sf43-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dvyu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-efsx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-s9tq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xunx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-frxt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-yfoo-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zmea-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-p7ae-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ajrw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k8h5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xhth-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-5uw5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ig6q-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xuyo-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dfs5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fkts-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-3bra-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vatr-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nh48-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vbtt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zdsl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-d5mp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-8qur-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9rm0-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xvv9-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zsil-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-py7m-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nf6p-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-utay-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zjtb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-y9yd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kiie-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ogti-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ad2l-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-1cro-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-6qy8-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-wwge-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-oaym-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-5zth-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-oh3j-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-ihf6-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-ymsr-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-lymf-' . $this->voucherSuffix . "-" . $businessId,
            'sandaly-ptqw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-item-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ws2r-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k9th-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fufr-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dzbi-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-atgx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-vh1e-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-iago-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-k5ak-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-2cuw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kpuo-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dglx-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-pz7u-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-na3g-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zztw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ojnb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nknn-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xzie-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bnq7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qgki-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rpz7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-m98o-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bqxt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-akbf-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-chpq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-4svp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-yuqb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-q938-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-2rhp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-gvii-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-3z90-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zorz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qoly-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xrnf-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ce7y-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-5e4n-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nu81-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kg8i-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-q01z-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-3ynm-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jikc-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ttnd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ar5k-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bxvz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-5u5u-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rqax-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-broz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rjt7-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-b4ol-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ybrf-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-qw68-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-c1no-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-azv1-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-pbs2-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-epov-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-wpls-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-eian-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-0xoq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bwm5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-waaq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-amkz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-osj5-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ygbi-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ndyw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dpt6-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xgig-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rbt0-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-gmgt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-8rn6-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-apn4-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-almt-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rusq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-z6wp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-2act-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-m15e-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-kanl-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9xt4-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-ahaq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-xtx3-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jspa-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jiir-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-9mqf-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-jxew-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-5ml8-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-w5sj-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-eunp-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-bvyj-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-z48k-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-6lgz-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-rbke-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-fx2u-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-zmwq-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-crte-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-walu-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-i7jw-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-nomd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-lrtd-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-dazh-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-3v5z-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-5dtb-' . $this->voucherSuffix . "-" . $businessId,
            // 'sandaly-7nin-' . $this->voucherSuffix . "-" . $businessId,
        ];

        echo "Generating Voucher Business : " . $businessId . "\n";

        foreach ($voucherCodes as $code) {

            $explodeVoucher = explode("-", $code);

            $curl = curl_init();

            $voucherData = [
                "hash" => $code,
                "name" => "سینما کوروش",
                "guildCode" => "TOURISM_GUILD",
                "count" => 1,
                "voucherType" => "percent",
                "discountPercentage" => $this->voucherSuffix,
                "amount" => "10000000",
                "expireDate" => "1401/07/17",
                "description" => "کد تخفیف برای سینما کوروش " . $explodeVoucher[1] . "",
                "productId" => [],
                "limitedConsumerId" => "",
                "effectiveDates" => "1401/07/09",
                "minInvoiceItemCount" => "",
                "minInvoiceAmount" => "",
                "currencyCode" => "",
                "type" => "16"
            ];


            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/vouchers',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>  http_build_query($voucherData),
                CURLOPT_HTTPHEADER => array(
                    'access-token: ' . $business->apiToken,
                    'client-id: ' . $business->clientId,
                ),
            ));

            // curl_setopt_array($curl, array(
            //     CURLOPT_URL => 'https://rad-services.pod.ir/api/cms/vouchers',
            //     CURLOPT_RETURNTRANSFER => true,
            //     CURLOPT_ENCODING => '',
            //     CURLOPT_MAXREDIRS => 10,
            //     CURLOPT_TIMEOUT => 0,
            //     CURLOPT_FOLLOWLOCATION => true,
            //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            //     CURLOPT_CUSTOMREQUEST => 'POST',
            //     CURLOPT_POSTFIELDS =>  http_build_query($voucherData),
            //     CURLOPT_HTTPHEADER => array(
            //         'access-token: ' . $business->apiToken,
            //         'client-id: ' . $business->clientId,
            //     ),
            // ));

            $response = curl_exec($curl);

            curl_close($curl);

            $createdVoucher  = json_decode($response);

            if (!empty($createdVoucher->result)) {

                echo  "\t" . $code . " : " . $createdVoucher->result[0]->id . " Generated \n";
            }
        }
    }

    public function getBusinessData($apiToken)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.pod.ir/srv/core/nzh/biz/getBusiness/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'accept: application/json',
                '_token_: ' . $apiToken,
                '_token_issuer_: 1'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }
}
