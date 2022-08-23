<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;

class ServiceRepairPackage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serviceRepairPackage:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        $businesses = [
            // ['name' => 'سالن طره', 'bizId' => '1224509', 'serviceSetContentId' => '3478243', 'clientId' => '22270168f158c4f3e95610816a49b7e02', 'apiToken' => '4f450d6224f4420daedd8d2887415568'],
            // ['name' => 'سالن سویل', 'bizId' => '1237627', 'serviceSetContentId' => '3637086', 'clientId' => '22314164redf3417c88352ca87cd0645a', 'apiToken' => 'f3ef8be280bd443391bff4c38e8ad59d'],
            // ['name' => 'سالن زیبارویان', 'bizId' => '1252620', 'serviceSetContentId' => '3657345', 'clientId' => '22356235ef84c41c5bacd65bb84518bbb', 'apiToken' => '790a246231174f659450ae016bd51384'],
            // ['name' => 'سالن نور', 'bizId' => '1252602', 'serviceSetContentId' => '3663591', 'clientId' => '22354679pe9ac4240b60673d985d988bb', 'apiToken' => 'b112e4e50480494e97097a842c18f2f8'],
            // ['name' => 'سالن نیلیا', 'bizId' => '1257838', 'serviceSetContentId' => '3663735', 'clientId' => '22380886m7d3e4e50a5815bcb2ec31ecd', 'apiToken' => '4e78d15585bd4716ba9cd5121efd966d'],
            // ['name' => 'سالن نیلی', 'bizId' => '1244911', 'serviceSetContentId' => '3544654', 'clientId' => '22334748s70134a0999bef3d95ed9e7a3', 'apiToken' => 'f62195698fc84349bc77e5f0ec3bf482'],
            // ['name' => 'سالن سایدا', 'bizId' => '1206989', 'serviceSetContentId' => '3544620', 'clientId' => '22206087h8a3e451a9f89bfa8d553822f', 'apiToken' => ' fc3c2dedadb14cce839a4451df1792e1'],
            // ['name' => 'سالن فاطیمان', 'bizId' => '1219445', 'serviceSetContentId' => '3667149', 'clientId' => '22249376u3c63477582f07c11fd02b9af', 'apiToken' => '2a6bacb48caf40fc960fc8d8c2d406fc'],
            // ['name' => 'سالن طراوت', 'bizId' => '1244929', 'serviceSetContentId' => '3703551', 'clientId' => '22336785d050c4df7a65e7b9071a9f894', 'apiToken' => 'c19a941aba944ff48b9227bd0940780b'],
            // ['name' => 'سالن آدینا', 'bizId' => '1255244', 'serviceSetContentId' => '3704086', 'clientId' => '22364704rb8b74751869006dded989da2', 'apiToken' => '054ea16de91e4700a5fd87d42ee08c3d'],
            // ['name' => 'سالن مهبد', 'bizId' => '1219430', 'serviceSetContentId' => '3431402', 'clientId' => '22248234e8ef24a76b2f46b8786326535', 'apiToken' => 'db73bc7482214bd29b372ba101f3b90b'],
            // ['name' => 'سالن خاص الهیه', 'bizId' => '1206968', 'serviceSetContentId' => '3544601', 'clientId' => '22204887ba4d04d038faa53135edcab8c', 'apiToken' => 'ef9f1259883740f3906c4637ab2a343d'],
            // ['name' => 'سالن وی ای پی ارت', 'bizId' => '1244924', 'serviceSetContentId' => '4484952', 'clientId' => '22335693z00a2410fbcb1f07eab2be9e0', 'apiToken' => '019caa5ec746416782c20e686d9af097'],
            // ['name' => 'هایپرمو', 'bizId' => '1244908', 'serviceSetContentId' => '4485289', 'clientId' => '22334068g10ed4baeb26277b4f456d3c6', 'apiToken' => '3cc850bc005849d0a6284a88965fa3ac'],
            // ['name' => 'سالن تافته', 'bizId' => '1274088', 'serviceSetContentId' => '3657219', 'clientId' => '22458536kcde843e2a861f146a36784b0', 'apiToken' => '7b30acacabf040a39ab9028f8916d080'],
            // ['name' => 'سالن مهزاد', 'bizId' => '1283602', 'serviceSetContentId' => '3704312', 'clientId' => '22488147l4daf490eb9c26e8d824dbbed', 'apiToken' => '7a1ba13c9ac94293977293f53f5c5466'],
            // ['name' => 'سالن 777', 'bizId' => '1283592', 'serviceSetContentId' => '3704439', 'clientId' => '22487029j84a14765ab6e76c6e873247c', 'apiToken' => '0900dfcd598f4d60a13294784f4d024e'],
            // ['name' => 'سالن ساعی', 'bizId' => '1287959', 'serviceSetContentId' => '3704535', 'clientId' => '22508882s10d44bd6b1be59b8df7a6833', 'apiToken' => '287a697c482e478a800fe38af43af896'],
            // ['name' => 'سالن هلیا', 'bizId' => '1274075', 'serviceSetContentId' => '3867263', 'clientId' => '22457421yc6b34b7c8f15a3bbaf77ca83', 'apiToken' => 'a6592f878ab246ff9eca4dd7a0a35995'],
            // ['name' => 'سالن نیا', 'bizId' => '1287970', 'serviceSetContentId' => '3759604', 'clientId' => '22509761g916d43f99d9844dc9e8544ce', 'apiToken' => '308fc48c682044278bb3e4288827ad16'],
            // ['name' => 'سالن نیلی صیفی', 'bizId' => '1287971', 'serviceSetContentId' => '3867408', 'clientId' => '22510291he9a44fc3b60e4247c333a8d2', 'apiToken' => '24eccbcd28d04cc48f800590467ed952'],
            // ['name' => 'کلاب مو وی ای پی', 'bizId' => '1289010', 'serviceSetContentId' => '4485102', 'clientId' => '22518408w8821472c8a9978b3976816a4', 'apiToken' => '470aaa90378e4d598a406af8f8d8e0fc'],
            // ['name' => 'سالن عروس نیاوران', 'bizId' => '1289013', 'serviceSetContentId' => '3796699', 'clientId' => '22518561w3b224011bb7a5e076aee58a6', 'apiToken' => '2a01fe975342485da67837731db7e8c5'],
            // ['name' => 'سالن رویا ', 'bizId' => '1267826', 'serviceSetContentId' => '3799600', 'clientId' => '22434733i4d3342d4af5041c1ccaa04c6', 'apiToken' => '7694dd08395749688eaaa7f2b4348051'],
            // ['name' => 'مرکز مو جهان', 'bizId' => '1292054', 'serviceSetContentId' => '3983565', 'clientId' => '22534564z96da4e3b98c458f21720014f', 'apiToken' => '2449048766624e8a8ca31e2cffd9cb91'],
            // ['name' => 'سالن آنیتا', 'bizId' => '1291090', 'serviceSetContentId' => '3673125', 'clientId' => '22528689zb3264f4d8cbb76b37cc895be', 'apiToken' => '1742a30e06bd4767a9249fc7f3a81857'],
            // ['name' => 'سالن بیوتی تایم', 'bizId' => '1290902', 'serviceSetContentId' => '3800371', 'clientId' => '22526987h6ba942b0929a70e3e26b7c36', 'apiToken' => '42038b09f0f74a97a3ba856128791b8a'],
            // ['name' => 'آرایشگاه قائم', 'bizId' => '1296803', 'serviceSetContentId' => '4485403', 'clientId' => '22541123b48f84c229c4f0a66e2d782ae', 'apiToken' => '4425c8a488c24d1d8abb15eb01aca510'],
            // ['name' => 'آرایشگاه حسین جلیلی', 'bizId' => '1290756', 'serviceSetContentId' => '4485167', 'clientId' => '22526539t9bf44bec9979c0ba0d17b5b4', 'apiToken' => 'd436714657ef473ab0876dbcb578c49e'],
            // ['name' => 'آریشگاه آرپی', 'bizId' => '1298761', 'serviceSetContentId' => '4485058', 'clientId' => '22548574ue2c64d7cb88ae8f99289952b', 'apiToken' => 'b34e77f5bef4478ebeb85070b3196c85'],
            // ['name' => 'سالن آزیتا فرد', 'bizId' => '1306309', 'serviceSetContentId' => '3802831', 'clientId' => '22589641p5cd948fd8398edc07a99158c', 'apiToken' => 'aa6c96e4597149a29e2bc99b3f24c8ab'],
            // ['name' => 'سالن هانس ', 'bizId' => '1298793', 'serviceSetContentId' => '3866062', 'clientId' => '22552159ycbca4976953dc4ae8d3e5ce5', 'apiToken' => 'ec2045bbfd0f446ea3bad34556427ed2'],
            // ['name' => 'سالن نوشا', 'bizId' => '1298786', 'serviceSetContentId' => '3867496', 'clientId' => '22548978x129b4d2fa1d1b43db2b497fe', 'apiToken' => '7182f79de12f442e9deec8d62de1a446'],
            // ['name' => 'سالن رز طلایی', 'bizId' => '1305644', 'serviceSetContentId' => '3867082', 'clientId' => '22576378i3e9948a3bb0111533c8e7d57', 'apiToken' => '05fdc21a52ee4c44a050a126f7abbeee'],
            // ['name' => 'آرایشگاه آس', 'bizId' => '1310116', 'serviceSetContentId' => '4485183', 'clientId' => '22599462geb9e474bacadbb032b0339ce', 'apiToken' => 'c858016847d64decb9638a9e5a236db6'],
            // ['name' => 'آرایشگاه مقداد وی آی پی', 'bizId' => '1310149', 'serviceSetContentId' => '4484982', 'clientId' => '22600979z45504c13abf69aa9f3d50b12', 'apiToken' => '4198ee7403fb4d7eac535a7e554906da'],
            // ['name' => 'آرایشگاه مسترکات', 'bizId' => '1305910', 'serviceSetContentId' => '4485031', 'clientId' => '22587539vbbae4c31a361b9654fb71b0c', 'apiToken' => '5726b753ac334fbcbf296b16c8882eab'],
            // ['name' => 'آرایشگاه بهروز', 'bizId' => '1305868', 'serviceSetContentId' => '4488696', 'clientId' => '22586332j8b43426cac43d60d05476001', 'apiToken' => '668b1a5b990b4bc89306f3f534846bcc'],
            // ['name' => 'سالن مرجان', 'bizId' => '1310148', 'serviceSetContentId' => '3867584', 'clientId' => '22600969u0f174a41bb25638f9b7914fe', 'apiToken' => '0f7c3374177e4d22938f55a1f43bc68e'],
            // ['name' => 'ارایشگاه عرفان', 'bizId' => '1310795', 'serviceSetContentId' => '4673493', 'clientId' => '22608728ub7694d8aa2134e9eee13b0ba', 'apiToken' => '4cfa79043c014b5fa300fc2d0a1135e9'],
            // ['name' => 'سالن پرنسس', 'bizId' => '1336880', 'serviceSetContentId' => '4080042', 'clientId' => '22773585b400d44d585532a2883234104', 'apiToken' => 'fe4d5439a0ad474992367e1ef8f52174'],
            // ['name' => 'سالن بیتا', 'bizId' => '1333697', 'serviceSetContentId' => '4080147', 'clientId' => '22763077qaeac478a8e9e386be28761e9', 'apiToken' => '6fa10abfc0f7456682c2184b616c537e'],
            // ['name' => 'سالن  شاین', 'bizId' => '1336876', 'serviceSetContentId' => '4356669', 'clientId' => '22773174g674d4ec89ebf3c402828dced', 'apiToken' => '268f5b58c9594dd5b3c77f24c80823f6'],
            // ['name' => 'سالن بی بی ناز', 'bizId' => '1336909', 'serviceSetContentId' => '4080262', 'clientId' => '22779545j424d4300a19890d443664e21', 'apiToken' => '9ef72508ffa24e059748a4729cb484c5'],
            // ['name' => 'سالن  پردیسان', 'bizId' => '1336912', 'serviceSetContentId' => '4080534', 'clientId' => '22780151ge0f544719f562707cc80aad7', 'apiToken' => '57b9f5bd7eed4f8d8dc31f004d1a07af'],
            // ['name' => 'سالن ماه گل ', 'bizId' => '1336904', 'serviceSetContentId' => '4080866', 'clientId' => '22778986a3aca4b289e95f6fd5e24a7cb', 'apiToken' => '62c045762aaf44e2abe84b4d176dc51c'],
            // ['name' => 'سالن مهشید', 'bizId' => '1343778', 'serviceSetContentId' => '4081656', 'clientId' => '22805990e25d1456b881fd5e904a1cc31', 'apiToken' => 'c26958d5deeb48359811cfe45c41ff5e'],
            // ['name' => 'سالن سیب سرخ ۲ ', 'bizId' => '1343790', 'serviceSetContentId' => '4081166', 'clientId' => '22806903z2333463dbd88d19e71cd8e16', 'apiToken' => 'f491c11ba1bb422eaacf0b18f19b4701'],
            // ['name' => 'سالن ره آفرین', 'bizId' => '1344910', 'serviceSetContentId' => '4081266', 'clientId' => '22811870x535540e080e5a1d080456216', 'apiToken' => '09f900f38ee04af7a99e9c2e743000fd'],
            // ['name' => 'سالن گلچهره ', 'bizId' => '1346057', 'serviceSetContentId' => '4079945', 'clientId' => '22814519w810240c6835eec12efc83998', 'apiToken' => '75189df4a0e9486685205162d2159c9f'],
            // ['name' => 'سالن ب.ب ', 'bizId' => '1346062', 'serviceSetContentId' => '4162721', 'clientId' => '22814704m56ad436abd2eb7adaa5785cc', 'apiToken' => 'a95dee2155dc4671936877f0a2920e41'],
            // ['name' => 'سالن گوهرآرا ', 'bizId' => '1357870', 'serviceSetContentId' => '4142643', 'clientId' => '22851374d00d14864866a2493e9296d0f', 'apiToken' => 'ef8149fbbf0f44a99cfe75560fc036b6'],
            // ['name' => 'سالن فریبا اشرفی', 'bizId' => '1357874', 'serviceSetContentId' => '4147114', 'clientId' => '22852511hae4d447c88019fab0d18814f', 'apiToken' => '3d09b4053dc940b3a5b8712a4572d6fb'],
            // ['name' => 'سالن گندم', 'bizId' => '1365180', 'serviceSetContentId' => '4162402', 'clientId' => '22883783sc7ca4ade958c865258fde7d0', 'apiToken' => '4b81a30268a6444f9469216409f6956d'],
            // ['name' => 'سالن سن سون', 'bizId' => '1365206', 'serviceSetContentId' => '4162484', 'clientId' => '22884654ydd7a49768d3ffd43582a7e1a', 'apiToken' => '9ca5c183118b42fba0a948d052a9a198'],
            // ['name' => 'سالن مهدیس', 'bizId' => '1365208', 'serviceSetContentId' => '4210054', 'clientId' => '22884837g32a94fd6889a8f7a1c3fbd82', 'apiToken' => 'dcb6abb76b134b228df860c4c9120c77'],
            // ['name' => 'سالن سمن رخ  ', 'bizId' => '1365647', 'serviceSetContentId' => '3961776', 'clientId' => '22891573bd23c4ebfa8e046e1e89164b0', 'apiToken' => '05e08408958b4ca09bf1b0f3f258c137'],
            // ['name' => 'سالن مریم گلشنی', 'bizId' => '1365650', 'serviceSetContentId' => '4301487', 'clientId' => '22892525zc3fb408d8082a976fc94f27a', 'apiToken' => '791e48ac6e19494396aebe4d45c1db9e'],
            // ['name' => 'سالن مونا یزدانی وی ای پی', 'bizId' => '1360885', 'serviceSetContentId' => '4058937', 'clientId' => '22868462s188240eda5f020fd4f38968c', 'apiToken' => '7240742fd3174146a6d28f140f8ab1d1'],
            // ['name' => 'سالن مونا یزدانی', 'bizId' => '1360838', 'serviceSetContentId' => '4302021', 'clientId' => '22866701nd02a4f58a60d622b566a9ad1', 'apiToken' => 'e6baec7aa15442b8888589d73f841b64'],
            // ['name' => 'سالن ایده', 'bizId' => '1333685', 'serviceSetContentId' => '4302256', 'clientId' => '22760636b53454a8fbe095498c0e6f695', 'apiToken' => '17f62343b963446d81a53b005f898f4d'],
            // ['name' => 'سالن لوشه', 'bizId' => '1333688', 'serviceSetContentId' => '4303575', 'clientId' => '22761229d3e5f49b19874ab9a0215b872', 'apiToken' => '86a4f3a929d648e397ef3e457654d61a'],
            // ['name' => 'سالن پگاه  پاسداران', 'bizId' => '1365697', 'serviceSetContentId' => '4307814', 'clientId' => '22901942u07e24fc9b3af5b4795171244', 'apiToken' => '9fc46b1e61734ea78cc124c2df1aa97a'],
            // ['name' => 'سالن شبنم جودکی', 'bizId' => '1365696', 'serviceSetContentId' => '3963806', 'clientId' => '22901303l88ec4249847c1d4059e6825f', 'apiToken' => '4c4c7149abcf425c911c7aa7476380cb'],
            // ['name' => 'سالن سایان ', 'bizId' => '1355198', 'serviceSetContentId' => '4307907', 'clientId' => '22844122t864e4670b673a9cd1a1c1bd0', 'apiToken' => 'd2002f5671a74e0da0b957065326ca64'],
            // ['name' => 'سالن مریم سپهوند', 'bizId' => '1355187', 'serviceSetContentId' => '4301821', 'clientId' => ' 22843198k7c234382b7eab1d0fddf2c81', 'apiToken' => 'f6d4961d1152411088c9a0a1dc1a8ad6'],
            // ['name' => 'سالن ماتیک سارینا ', 'bizId' => '1354672', 'serviceSetContentId' => '4078031', 'clientId' => '22841942x665948ca8a8dc9018c9f723f', 'apiToken' => 'f2fa908d54c9409d9cc072c6dd7e67f5'],
            // ['name' => 'سالن افسون ', 'bizId' => '1357527', 'serviceSetContentId' => '4307992', 'clientId' => '22850986o64de4f998169dabd6f839cb0', 'apiToken' => '504f1a10e3264210bc93c35edfb2438a'],
            // ['name' => 'سالن نارگل ', 'bizId' => '1355261', 'serviceSetContentId' => '4355085', 'clientId' => '22848223ve94c46e9becee5ece1c114fa', 'apiToken' => 'c73db6e52d014660bf976ebd3cecf8cb'],
            // ['name' => 'سالن باقری', 'bizId' => '1360857', 'serviceSetContentId' => '4309710', 'clientId' => '22867549a076c4a5caafe7cab8552e8dc', 'apiToken' => '475470acf9034161951ebc4007f99596'],
            // ['name' => 'سالن پگاه ', 'bizId' => '1360846', 'serviceSetContentId' => '3970741', 'clientId' => '22866873j6bdb4c3fb459ef1c1e90d14c', 'apiToken' => '72efaa6663ae403c8ba784c690c942a9'],
            // ['name' => 'سالن نداآرا   ', 'bizId' => '1362916', 'serviceSetContentId' => '4342792', 'clientId' => '22875770s2930438294324a94eb4ecbd3', 'apiToken' => '00b667b40206402c95272486aa8caa07'],
            // ['name' => 'سالن منیرا بیوتی', 'bizId' => '1362905', 'serviceSetContentId' => '4301902', 'clientId' => '22875121b0836496a894aa155d725a26c', 'apiToken' => '3c94e7faded8400ba2676720a4dae093'],
            // ['name' => 'سالن مریم ', 'bizId' => '1365185', 'serviceSetContentId' => '4344134', 'clientId' => '22883933w07e440f6a6899ad547842fa5', 'apiToken' => '1152a9e95d6d4897831a7523c0abced1'],
            // ['name' => 'سالن گلاریس ', 'bizId' => '1365179', 'serviceSetContentId' => '4301634', 'clientId' => '22883744i794b4ecb8c011bb97978e6d1', 'apiToken' => '4f99d471b611421e9ae08f3d4568271b'],
            // ['name' => 'سالن لوندر ', 'bizId' => '1365651', 'serviceSetContentId' => '4002568', 'clientId' => '22892675i8f614481beec80d1833f9eee', 'apiToken' => '0b039a15bca2482eb2d2a9e7dd17588f'],
            // ['name' => 'سالن بانوی طوس', 'bizId' => '1365644', 'serviceSetContentId' => '3967773', 'clientId' => '22891150ld8fc4d7d85cca25ce5918377', 'apiToken' => '7051f262b3a74f1ea7d138770bbc2ecf'],
            // ['name' => 'سالن آوینا  ', 'bizId' => '1352439', 'serviceSetContentId' => '4078200', 'clientId' => '22834876q307549cd9557441aeccfb3e2', 'apiToken' => 'b477eba606fa4a16aaf762365efb6fd5'],
            // ['name' => 'سالن  فشیال آزاده2', 'bizId' => '1352427', 'serviceSetContentId' => '4066547', 'clientId' => '22833892e51cd44a08cce9631e2756ea5', 'apiToken' => '66d7e2f6d4cd44739bffc3aa7d484b1c'],
            // ['name' => 'سالن مانو لی لی', 'bizId' => '1352423', 'serviceSetContentId' => '4007060', 'clientId' => '22833353q3527407caa2d5f7a87e244e2', 'apiToken' => 'cade808dc8c34f1ca5561b3b56fca1e9'],
            // ['name' => 'سالن سیب ', 'bizId' => '1349686', 'serviceSetContentId' => '3976748', 'clientId' => ' 22825129u3ce34cacaef99a0135b60aa0', 'apiToken' => '01ae00aad25f4e84a65ad8915f9709ed'],
            // ['name' => 'سالن سیما ', 'bizId' => '1352425', 'serviceSetContentId' => '4062822', 'clientId' => '22833679t974f45d5a9aef16c6ec9613c', 'apiToken' => '1f36b2c14c8e412688d2b79e296e6f9b'],
            // ['name' => 'سالن سعاده ', 'bizId' => '1346068', 'serviceSetContentId' => '4078282', 'clientId' => '22814953g39f4446fba598ac9170383f6', 'apiToken' => 'f9ef4f09d06c4c389a9869ad0ff1047d'],
            // ['name' => 'سالن تشرفی', 'bizId' => '1349684', 'serviceSetContentId' => '3991187', 'clientId' => '22824945mbc6d43f8b2eb3ab2c5dda1f7', 'apiToken' => 'b4c998cc62c24f62a5c9f35111e9d0a2'],
            // ['name' => 'سالن روناک ', 'bizId' => '1343774', 'serviceSetContentId' => '4345209', 'clientId' => '22805770if82a4ee69233962c462b351e', 'apiToken' => '8ae1461b17784f509ab7fdc394d8888c'],
            // ['name' => 'سالن ماهک ', 'bizId' => '1346052', 'serviceSetContentId' => '4078105', 'clientId' => '22813420r6a034b8f87ceded3c96b12f0', 'apiToken' => '0fab6a131d3e4c7a821d70eaf624cc04'],
            // ['name' => 'سالن شادی ', 'bizId' => '1343769', 'serviceSetContentId' => '4348873', 'clientId' => '22805280efe2449a8808df29bfab51e9f', 'apiToken' => '4fdb9a38eef944959183a6fe3a7fbc50'],
            // ['name' => 'سالن افراه ', 'bizId' => '1346069', 'serviceSetContentId' => '4353814', 'clientId' => '22815074t88ad4c1284b262ad5a31db9f', 'apiToken' => '07f26e68b6be49f280092218cbb1d4ad'],
            // ['name' => 'سالن شادی نجفی', 'bizId' => '1365174', 'serviceSetContentId' => '4301563', 'clientId' => ' 22883597le61144f298a05f108a0d95d5', 'apiToken' => '9a2df239134a45fbb263f931ff357602'],
            // ['name' => 'سالن مائده عرب', 'bizId' => '1440063', 'serviceSetContentId' => '5075661', 'clientId' => '23220690b9ce64d09b6f63fabed9b38fa', 'apiToken' => '0ec7744e061f48d380d95e0cedfad615'],
            // ['name' => 'سالن جلیبا', 'bizId' => '1423005', 'serviceSetContentId' => '5080554', 'clientId' => '23167915r867747018edeca88f29e3dee', 'apiToken' => '95ad9bd9499c4d25895dbf9af2fe5a04'],
            // ['name' => 'سالن مریم طهرانی', 'bizId' => '1428908', 'serviceSetContentId' => '5363149', 'clientId' => '23180631n621747448467f38e6898e328', 'apiToken' => 'e425ec08c93d419b87853f74f8d01a23'],
            // ['name' => 'سالن موکات', 'bizId' => '1443727', 'serviceSetContentId' => '5742284', 'clientId' => '23260112l43b94f87830e5647f3aca5ca', 'apiToken' => '21cbf566a4de4b4283f0df389af73f4a'],
            // ['name' => 'سالن لیان', 'bizId' => '1443629', 'serviceSetContentId' => '5080823', 'clientId' => '23253418n1137457dbde45169f5ad032e', 'apiToken' => '428a24107b744b1d921dbf4257ffa261'],
            // ['name' => 'سالن ربانی', 'bizId' => '1443427', 'serviceSetContentId' => '5075928', 'clientId' => '23243735a6cae4fb09aa884fb0a3b8360', 'apiToken' => 'd6823da4fec243ad81cecfdf7883abe1'],
            // ['name' => 'سالن هنگامه', 'bizId' => '1365987', 'serviceSetContentId' => '4791685', 'clientId' => '22932819s75cd4653bce00f8d664ba138', 'apiToken' => '70a2e3b507ed4514a81e799fabcc7b5a'],
            // ['name' => 'سالن آلاله', 'bizId' => '1443740', 'serviceSetContentId' => '5381245', 'clientId' => ' 23262052z4bfe4d3bbfe24f4fe343dffb', 'apiToken' => '57e35429d8234b3b8b7145e5889fa1e7'],
            // ['name' => 'سالن نیکادل', 'bizId' => '1451808', 'serviceSetContentId' => '5567253', 'clientId' => '23326316af85c41bd8543f16a5d60361c', 'apiToken' => '3737ec1360c841028a18c4398440a6e1'],
            // ['name' => 'سالن مینیاتور', 'bizId' => '1464167', 'serviceSetContentId' => '5569850', 'clientId' => '23360928x018746839411f7b84c92b837', 'apiToken' => '2506eed118f04fd69a296e6a1f7afde3'],
            // ['name' => 'سالن ماهک', 'bizId' => '1467647', 'serviceSetContentId' => '5570619', 'clientId' => '23370803z5a694235952193ceb596a25c', 'apiToken' => '9c38be7003424c95b193c24492682ce1'],
            // ['name' => 'سالن گیتی احمدی', 'bizId' => '1467659', 'serviceSetContentId' => '5598560', 'clientId' => '23372184f66db4385980769f8d6a0a9fc', 'apiToken' => 'a7098fc7064e42949e7ec5a47ca5733b'],
            // ['name' => 'سالن فیروزه صابونی', 'bizId' => '1423001', 'serviceSetContentId' => '5261516', 'clientId' => '23167286s4ad348739b91c68a1510bc94', 'apiToken' => '56bf9925700f426a8ad947fbf9a6f56f'],
            // ['name' => 'سالن کراتین ستوده', 'bizId' => '1470781', 'serviceSetContentId' => '5147126', 'clientId' => '23382252mc9cd47cea4cdbb31be4d0091', 'apiToken' => '37095eeb24444b46bd472cb87dbc2eb2'],
            // ['name' => 'سالن نانا', 'bizId' => '1451293', 'serviceSetContentId' => '5604750', 'clientId' => '23296329q25c740b6a707623daf451601', 'apiToken' => '357c07a1383340fb861e908f7f72b286'],
            // ['name' => 'سالن فرشته شایسته', 'bizId' => '1477811', 'serviceSetContentId' => '5146957', 'clientId' => '23413910pccbe484c9b209f6896ebb134', 'apiToken' => 'a6558acfa93045d2a74e52978329bc47'],
            // ['name' => 'سالن نسیم', 'bizId' => '1480466', 'serviceSetContentId' => '5146667', 'clientId' => '23423997r6480470099ca47bc000ff2e2', 'apiToken' => '40f0a4ad0cde4735ab2c7399656c6332'],
            // ['name' => 'سالن مهناز بهمنی', 'bizId' => '1493990', 'serviceSetContentId' => '5608969', 'clientId' => '23463130s19764b77905c270f6c6675c1', 'apiToken' => '7b7dbc734d30457d955d93cf6845bc09'],
            // ['name' => 'سالن نایس', 'bizId' => '1520857', 'serviceSetContentId' => '5600193', 'clientId' => '23544501l4503497da28436cb52aa754e', 'apiToken' => 'b8ff604e4ec54f6cad04856541c5914d'],
            // ['name' => 'سالن رزا بیگی', 'bizId' => '1440075', 'serviceSetContentId' => '5741003', 'clientId' => '23221896t63a94b21b1a8133681687bbc', 'apiToken' => '86341fc2d9e84d7ab442dacd75a66f76'],
            // ['name' => 'سالن سمیرا مرتضوی', 'bizId' => '1509142', 'serviceSetContentId' => '5741317', 'clientId' => '23513969yf6604239b3da31e8ca9bc73f', 'apiToken' => '0662634708ce4b5d903f61dc0be74dd6'],
            // ['name' => 'سالن ثنا', 'bizId' => '1520842', 'serviceSetContentId' => '5667163', 'clientId' => '23543299d172f4b5dbcf407c299b6ffaf', 'apiToken' => '7586ee6d9b5146bcb052c9c2dd40f61f'],
            // ['name' => 'سالن فرح', 'bizId' => '1524600', 'serviceSetContentId' => '5793009', 'clientId' => '23580871p58d74794ae5e721ddeb39ac5', 'apiToken' => '74a88e002f664e24a1e2f28a58f66906'],
            ['name' => 'سالن مون لایت 2', 'bizId' => '1530489', 'serviceSetContentId' => '5793423', 'clientId' => '23598398v4cf44eaebc8f9cb77a7a69e7', 'apiToken' => '4d3133f211f24f5993ccf65a7c0f1415'],
            // ['name' => 'سالن غزل', 'bizId' => '1541037', 'serviceSetContentId' => '5792337', 'clientId' => '23649690ea8534fe29443764c65e19049', 'apiToken' => '05e0b8365f3e4d5f9015a88382025fa9'],
            // ['name' => 'سالن نخل کویر', 'bizId' => '1556514', 'serviceSetContentId' => '5798347', 'clientId' => '23730583d360c4fa7a38314dd9bd21264', 'apiToken' => '6c22ad1b7e6643409e62594e07293c4c'],
            // ['name' => 'سالن آرس اکستنشن', 'bizId' => '1563629', 'serviceSetContentId' => '5798599', 'clientId' => '23765602n14fb43e6843c52d456c1b816', 'apiToken' => 'ef7b804e7e99406e8f83aed689cfafeb'],
            // ['name' => 'سالن آلما', 'bizId' => '1569615', 'serviceSetContentId' => '5799808', 'clientId' => '23801109kfe5d4b368b4b7f57a62b29f3', 'apiToken' => '4468e845cde344e0b6fb24a8c26a1177'],
            // ['name' => 'سالن الناز احمدی', 'bizId' => '1567646', 'serviceSetContentId' => '5800113', 'clientId' => '23798082pf88d46ef886121676a88ef61', 'apiToken' => 'ecb23de8bc9241d799336917ca861700'],
            // ['name' => 'سالن سودابه احدی', 'bizId' => '1541035', 'serviceSetContentId' => '5817227', 'clientId' => '23648275y1f654a218efb9c551746af00', 'apiToken' => 'b5358800ae754a909c7cd89e61dabc69'],
            ['name' => 'سالن پریسا', 'bizId' => '1600063', 'serviceSetContentId' => '5817535', 'clientId' => '23945673y75c84d7b8f347ffaae392f32', 'apiToken' => 'd1a7562cd4444008b3443eb75188071a'],
            // ['name' => 'کلینیک ارکیده', 'bizId' => '1516265', 'serviceSetContentId' => '5818234', 'clientId' => '23529385mb5b640e397191e54397d3e78', 'apiToken' => 'b11e2a705f5b485f9cf7c087414c6291'],
            // ['name' => 'کلینیک النا', 'bizId' => '1556512', 'serviceSetContentId' => '5825624', 'clientId' => '23730092eb3fb499e9accff3f5eafff0d', 'apiToken' => 'e5f2f38fb3574e9ba579d19042facb19']
        ];


        foreach ($businesses as $business) {
            $this->manageServices($business);
        }
    }



    public function manageServices($business)
    {

        $business = (object) $business;

        
        echo "Generating Service Business : " . $business->bizId . "\n";

        $packages = [
            5,
            10,
            50,
            100,
            200,
            500
        ];

        foreach($packages as $package){

            $curl = curl_init();

            curl_setopt_array($curl, array(
                // CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/manage?offset=0&size=20&getProvider=true&orderTagTree=child&name=پکیج '.$package.'&operationName=is',
                CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/manage?offset=0&size=20&getProvider=true&orderTagTree=child&name=%D9%BE%DA%A9%DB%8C%D8%AC%20' . $package . '&operationName=is',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'access-token: ' . $business->apiToken,
                    'client-id: ' . $business->clientId . '',
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            $rows = json_decode($response);


            if (!empty($rows->result)) {

                foreach ($rows->result as $row) {

                    try {

                        $this->updateServiceContent($business, $row);
                    } catch (Exception $e) {

                        dd($e->getMessage());
                    }
                }
            }

        }
        
    }




    public function updateServiceContent($business, $service)
    {
        $curl = curl_init();

        $arrayOfTagTrees = [];
        if (!empty($service->tagTrees)) {
            foreach ($service->tagTrees as $tagTree) {
                $arrayOfTagTrees[] = $tagTree->name;
            }
        }

        $serviceData = [
            "name" => $service->name,
            "agentId" => $service->metadata->agentId ?? "",
            "location" => $service->metadata->location,
            "description" => $service->data,
            "condition" => $service->metadata->condition,
            "tagTrees" => $arrayOfTagTrees,
            "preview" => $service->metadata->preview ?? "",
            "contentId" => "",
            "businessId" => $service->metadata->businessId,
            "businessType" => $service->metadata->businessType,
            "useBeforeStartTime" => "",
            "useBeforeEndTime" => ""
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/' . $service->entityId . '?serviceSetContentId=' . $business->serviceSetContentId . '',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS =>  http_build_query($serviceData),
            CURLOPT_HTTPHEADER => array(
                'access-token: ' . $business->apiToken . '',
                'client-id: ' . $business->clientId . '',
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $updatedService = json_decode($response);


        if (!empty($updatedService->result)) {

            $getSections = $updatedService->result;

            echo "updatedService : " . $getSections->entityId . " \n";

            if (!empty($getSections->metadata->sections)) {

                if (count($getSections->metadata->sections) > 1) {
                    \Log::info("__MultiSections__Service" . $getSections->entityId);
                }

                foreach ($getSections->metadata->sections as $section) {

                    $this->handleSections($business, $service, $section);
                }
            }
        }
    }


    public function handleSections($business, $service, $section)
    {

        $curl = curl_init();

        $sectionData = [
            "name" => $section->name,
            "sectionUniqueId" => $section->uniqueId
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rad-services.pod.ir/api/core/services/' . $service->entityId . '/section?maxCapacity=1000&minCapacity=1',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => http_build_query($sectionData),
            CURLOPT_HTTPHEADER => array(
                'access-token: ' . $business->apiToken . '',
                'client-id: ' . $business->clientId . '',
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $sectionUpdated = json_decode($response);

        if (!$sectionUpdated->hasError) {

            echo "\t Section Updated " . $section->name . "\n";
        }
    }
}
