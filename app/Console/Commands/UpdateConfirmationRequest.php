<?php

namespace App\Console\Commands;

use Core\Packages\notification\Notifications;
use Core\Packages\temporary_business\TemporaryBusinesses;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class UpdateConfirmationRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tempBusinessUpdate:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update confirmation request in temporary business';

    protected const multiRequestHandleCount = 20;
    protected const pgSize = 50;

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
        // init
        $status = [
            'BUSINESS_REQUEST_CONFIRMATION_NEW' => 'pending',
            'BUSINESS_REQUEST_CONFIRMATION_CONFIRMED' => 'confirmed',
            'BUSINESS_REQUEST_CONFIRMATION_CANCELED' => 'canceled',
            'BUSINESS_REQUEST_CONFIRMATION_REJECTED' => 'rejected'
        ];
        $promisesBusinessData = [];
        $notificationArray = [];
        $podResponse = [];
        $process = [];

        try {
            DB::beginTransaction();

            $tempBusinesses = $this->getTemporaryTable();

            if (!empty($tempBusinesses)) {

                $url = Fanapium::_()->getFanapiumServices()['businessRequestConfirmationList'];

                // create request
                foreach ($tempBusinesses as $tempBusiness) {
                    $process[$tempBusiness['id']] = [
                        'url' => $url,
                        'data' => [
                            'size' => 1,
                            'offset' => 0,
                            '_token_' => $tempBusiness['api_token']
                        ]
                    ];
                }


                if (count($process) > self::multiRequestHandleCount) {

                    $response = $this->handleRequests($process, true);

                } else {
                    $response = Fanapium::_()->guzzleRequestsAsync($process, true);
                }


                // create response
                foreach ($response as $key => $value) {
                    if (!$value->hasError && !empty($value->result)) {
                        $podResponse[$key] = [
                            'confirmation_request_id' => $value->result[0]->id,
                            'confirmation_request' => $status[$value->result[0]->status],
                        ];
                        if (!empty($value->result[0]->confirmerDescription)) {
                            $podResponse[$key]['confirmerDescription'] = $value->result[0]->confirmerDescription;
                        }
                    }
                }


                // update database
                foreach ($podResponse as $key => $value) {
                    $updateFlag = false;
                    $notifFlag = false;
                    $data = TemporaryBusinesses::find($key);

                    if ($data->confirmation_request_id != $value['confirmation_request_id']) {
                        $data->confirmation_request_id = $value['confirmation_request_id'];
                        $updateFlag = true;
                    }
                    if ($data->confirmation_request != $value['confirmation_request']) {
                        $data->confirmation_request = $value['confirmation_request'];
                        $updateFlag = true;
                        if ($value['confirmation_request'] == 'confirmed' || $value['confirmation_request'] == 'rejected') {
                            $notifFlag = true;
                        }

                    }

                    if (!empty($data)) {
                        if ($notifFlag) {
                            $promisesBusinessData[$data->id] = Fanapium::_()->getBusinessData($data->creator_business_id, true);
                            $notificationArray[$data->id] = [
                                'tempId' => $data->id,
                                'type' => $value['confirmation_request'],
                                'parentApiToken' => $data->api_token,
                                'tempBusinessId' => $data->business_id,
                                'creator_business_sso_id' => $data->creator_business_sso_id,
                                'creator_user_sso_id' => $data->creator_user_sso_id,
                                'businessName' => $data->name,
                                'confirmerDescription' => $value['confirmerDescription'] ?? "",
                            ];
                        }
                        if ($updateFlag) {
                            $data->save();
                        }


                    }
                }
                DB::commit();


                // async process for get businesses
                if (!empty($promisesBusinessData)) {
                    if (count($promisesBusinessData) > self::multiRequestHandleCount) {
                        $getBusinessesData = $this->handleRequests($promisesBusinessData);
                    } else {
                        $getBusinessesData = Fanapium::_()->guzzleRequestsAsync($promisesBusinessData);
                    }

                    foreach ($getBusinessesData as $key => $value) {
                        if (!$value->hasError && !empty($value->result)) {
                            if (!empty($notificationArray[$key])) {
                                if (!empty($value->result->owner->ssoId)) {
                                    $notificationArray[$key]['businessOwner'] = $value->result->owner->ssoId;
                                }
                                if (!empty($value->result->agent->cellphoneNumber)) {
                                    $notificationArray[$key]['businessAgent'] = $value->result->agent->cellphoneNumber;
                                }
                            }
                        }
                    }
                }

                // send notification async
                if (!empty($notificationArray)) {
                    $this->prepareSendNotification($notificationArray);
                }

            }

            $this->info('Process successful');

        } catch (\Exception $exception) {
            DB::rollBack();
            $this->error('Process unsuccessful');
        }

    }

    private function prepareSendNotification($businesses)
    {

        $getTemplates = $this->getTemplates();
        $getConfig = $this->getConfig();
        $configMaps = [
            'confirmed' => [
                'businessConfirmationResponseForBusiness' => 'business',
                'businessConfirmationResponseForUser' => 'user'
            ],
            'rejected' => [
                'businessRejectResponseForBusiness' => 'business',
                'businessRejectResponseForUser' => 'user'
            ]
        ];
        $finalPayload = [];

        foreach ($businesses as $business) {
            if (!empty($configMaps[$business['type']])) {

                // check has template or not
                foreach ($configMaps[$business['type']] as $key => $config) {

                    if (!empty($getTemplates[$key])) {
                        if ($config == 'business') {
                            $finalPayload['business'][$business['tempId']][$key] = $getTemplates[$key];
                            $finalPayload['business'][$business['tempId']][$key]['template'] = true;
                            $finalPayload['business'][$business['tempId']][$key] = array_merge($finalPayload['business'][$business['tempId']][$key], $business);
                        } else {
                            $finalPayload['user'][$business['tempId']][$key] = $getTemplates[$key];
                            $finalPayload['user'][$business['tempId']][$key]['template'] = true;
                            $finalPayload['user'][$business['tempId']][$key] = array_merge($finalPayload['user'][$business['tempId']][$key], $business);
                        }


                    } else {
                        if (!empty($getConfig[$key])) {
                            if ($config == 'business') {
                                $finalPayload['business'][$business['tempId']][$key] = array_merge($getConfig[$key], $business);
                                $finalPayload['business'][$business['tempId']][$key]['template'] = false;
                            } else {
                                $finalPayload['user'][$business['tempId']][$key] = array_merge($getConfig[$key], $business);
                                $finalPayload['user'][$business['tempId']][$key]['template'] = false;
                            }

                        }
                    }
                }
            }
        }

        if (!empty($finalPayload['business'])) {
            $this->sendNotificationToBusiness($finalPayload['business']);
        }

        if (!empty($finalPayload['user'])) {
            $this->sendNotificationToUser($finalPayload['user']);
        }


    }

    private function getTemporaryTable()
    {
        return TemporaryBusinesses::where('registered', 0)
            ->get(['id', 'api_token', 'confirmation_request', 'confirmation_request_id'])->toarray();
    }

    private function getConfig()
    {
        return config('notification_templates');
    }

    private function getTemplates()
    {
        // init
        $configTemplate = $this->getConfig();
        $templatesData = [];
        $ids = [];

        // get templates
        if (!empty($configTemplate)) {
            foreach ($configTemplate as $key => $value) {
                $uniqueId = 'notificationTemplate_' . $key;
                $ids[] = "uniqueId=$uniqueId";
            }


            if (count($ids) > self::pgSize) {
                $multiTimeLine = [];
                for ($i = 0; $i < count($ids); $i += self::pgSize) {
                    $multiTimeLine[] = Fanapium::_()->listTimelineWithResult(['multiIds' => array_slice($ids, $i, self::pgSize)], 4096, true);
                }
                $templates = $this->handleRequests($multiTimeLine);
                foreach ($templates as $template) {
                    if (!$template->hasError && !empty($template->result)) {
                        foreach ($template->result as $temp) {
                            if (isset($temp->metadata)) {
                                $templatesData[$temp['type']] = json_decode($temp->metadata, true);
                            }

                        }
                    }
                }

            } else {
                $template = Fanapium::_()->listTimelineWithResult(['multiIds' => $ids]);
                if (!$template->hasError && !empty($template->result)) {
                    foreach ($template->result as $temp) {
                        if (isset($temp->metadata)) {
                            $templatesData[$temp['type']] = json_decode($temp->metadata, true);
                        }
                    }
                }
            }
        }


        return $templatesData;
    }

    private function sendNotificationToUser($data)
    {
        // init multi payload
        $processes = [];

        foreach ($data as $value) {
            foreach ($value as $item) {
                $variables = [
                    '#businessName' => $item['businessName'] ?? '',
                    '#businessId' => $item['tempBusinessId'] ?? '',
                    '#date' => Jalalian::forge(now('Asia/Tehran'))->format('Y/m/d'),
                    '#time' => Jalalian::forge(now('Asia/Tehran'))->format('H:i:s'),
                    '#confirmerDescription' => $item['confirmerDescription'] ?? ''
                ];

                // check has template or not
                if ($item['template'] == false) {
                    if (!empty($item['defaultSmsMessage'])) {
                        $process = [
                            'type' => 'sms',
                            'content' => strtr($item['defaultSmsMessage'], $variables),
                            'ssoId' => $item['creator_user_sso_id']
                        ];

                        $processes[] = Notifications::_()->send($process, true);
                    }
                    if (!empty($item['defaultEmailMessage']) && !empty($item['defaultEmailTitle'])) {
                        $process = [
                            'type' => 'email',
                            'content' => strtr($item['defaultEmailMessage'], $variables),
                            'title' => $item['defaultEmailTitle'],
                            'ssoId' => $item['creator_user_sso_id']
                        ];
                        $processes[] = Notifications::_()->send($process, true);
                    }
                } else {
                    if (!empty($item['smsMessage'])) {
                        $process = [
                            'type' => 'sms',
                            'content' => strtr($item['smsMessage'], $variables),
                            'ssoId' => $item['creator_user_sso_id']
                        ];

                        $processes[] = Notifications::_()->send($process, true);
                    }
                    if (!empty($item['emailMessage'] && !empty($item['emailTitle']))) {
                        $process = [
                            'type' => 'email',
                            'content' => strtr($item['emailMessage'], $variables),
                            'title' => $item['emailTitle'],
                            'ssoId' => $item['creator_user_sso_id']
                        ];
                        $processes[] = Notifications::_()->send($process, true);
                    }
                }
            }

        }

        if (!empty($processes)) {
            foreach ($processes as $process) {
                $finalProcess[] =
                    Fanapium::_()->sendNotificationMessage($process['data'], $process['type'] == 'sms' ? 'sendSmsNotification' : 'sendEmailNotification', true);
            }
            if (!empty($finalProcess)) {
                if (count($finalProcess) > self::multiRequestHandleCount) {
                    $this->handleRequests($finalProcess, true, true);
                } else {
                    Fanapium::_()->guzzleRequestsAsync($finalProcess, true);
                }

            }
        }
    }

    private function sendNotificationToBusiness($data)
    {

        // init multi payload
        $processes = [];

        // create payload
        foreach ($data as $value) {
            foreach ($value as $item) {

                $variables = [
                    '#businessName' => $item['businessName'] ?? '',
                    '#businessId' => $item['tempBusinessId'] ?? '',
                    '#date' => Jalalian::forge(now('Asia/Tehran'))->format('Y/m/d'),
                    '#time' => Jalalian::forge(now('Asia/Tehran'))->format('H:i:s'),
                    '#confirmerDescription' => $item['confirmerDescription'] ?? ''
                ];

                // check has template or not
                if ($item['template'] == false) {
                    if (!empty($item['defaultSmsMessage'])) {
                        $process = [
                            'type' => 'sms',
                            'content' => strtr($item['defaultSmsMessage'], $variables),
                        ];

                        if (!empty($item['businessOwner'])) {
                            $process['ssoId'] = $item['businessOwner'];
                            $processes[] = Notifications::_()->send($process, true);
                        } elseif (!empty($item['businessAgent'])) {
                            $process['mobile'] = $item['businessAgent'];
                            $processes[] = Notifications::_()->send($process, true);
                        }

                    }
                    if (!empty($item['defaultEmailMessage']) && !empty($item['defaultEmailTitle'])) {
                        $process = [
                            'type' => 'email',
                            'content' => strtr($item['defaultEmailMessage'], $variables),
                            'title' => $item['defaultEmailTitle'],
                        ];
                        if (!empty($item['businessOwner'])) {
                            $process['ssoId'] = $item['businessOwner'];
                            $processes[] = Notifications::_()->send($process, true);
                        }
                    }
                } else {

                    // check has receivers
                    if (!empty($item['receivers'])) {
                        $ssoIds = array_column($item['receivers'], 'ssoId');
                    }
                    if (!empty($item['smsMessage'])) {
                        $process = [
                            'type' => 'sms',
                            'content' => strtr($item['smsMessage'], $variables),
                        ];
                        if (!empty($ssoIds)) {
                            $process['ssoId'] = $ssoIds;
                            $processes[] = Notifications::_()->send($process, true);
                        } else {
                            if (!empty($item['businessOwner'])) {
                                $process['ssoId'] = $item['businessOwner'];
                                $processes[] = Notifications::_()->send($process, true);
                            } elseif (!empty($item['businessAgent'])) {
                                $process['mobile'] = $item['businessAgent'];
                                $processes[] = Notifications::_()->send($process, true);
                            }
                        }

                    }
                    if (!empty($item['emailMessage'] && !empty($item['emailTitle']))) {
                        $process = [
                            'type' => 'email',
                            'content' => strtr($item['emailMessage'], $variables),
                            'title' => $item['emailTitle'],
                        ];
                        if (!empty($ssoIds)) {
                            $process['ssoId'] = $ssoIds;
                            $processes[] = Notifications::_()->send($process, true);
                        } elseif (!empty($item['businessOwner'])) {
                            $process['ssoId'] = $item['businessOwner'];
                            $processes[] = Notifications::_()->send($process, true);
                        }

                    }
                }
            }

        }

        // send notification
        if (!empty($processes)) {
            foreach ($processes as $process) {
                $finalProcess[] =
                    Fanapium::_()->sendNotificationMessage($process['data'], $process['type'] == 'sms' ? 'sendSmsNotification' : 'sendEmailNotification', true);
            }

            if (!empty($finalProcess)) {
                if (count($finalProcess) > self::multiRequestHandleCount) {
                    $this->handleRequests($finalProcess, true, true);
                } else {
                    Fanapium::_()->guzzleRequestsAsync($finalProcess, true);
                }
            }
        }

    }

    private function handleRequests($process, $url = false, $void = false)
    {
        $groupedData = [];
        $response = [];
        foreach ($process as $key => $value) {
            $tempPair[$key] = $value;

            if (count($tempPair) === self::multiRequestHandleCount) {
                $groupedData[] = $tempPair;
                $tempPair = [];
            }
        }

        if (!empty($tempPair)) {
            $groupedData[] = $tempPair;
        }
        foreach ($groupedData as $key => $datum) {
            $result = Fanapium::_()->guzzleRequestsAsync($datum, $url);
            foreach ($result as $id => $data) {
                $response[$id] = $data;
            }
        }
        if (!$void) {
            return $response;
        }
    }

}
