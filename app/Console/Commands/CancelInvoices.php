<?php

namespace App\Console\Commands;


use Core\Packages\invoice\CancelInvoiceLog;
use Core\Packages\invoice\Invoices;
use Core\Packages\sub_business\PivotBusinesses;
use Core\Packages\tickets\CancelTicketLog;
use Core\System\Helper\ApiRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelInvoices extends Command
{
    protected $signature = 'cancelInvoices:start';

    public function handle()
    {
        $records = $this->getRecords();

        $apiTokens = PivotBusinesses::get(['client_id', 'api_token']);

        foreach ($records as $record) {

            if (!empty($record->cancel_ticket_log_id)) {
                $ticketCancelRecord = CancelTicketLog::find($record->cancel_ticket_log_id);
                if (!$ticketCancelRecord->done) continue;
            }

            $record->update(['retry_count' => $record->retry_count+1]);

            try {
                $this->setApiToken($apiTokens, $record);

                $cancelRequest = null;
                if (!empty($record->cancel_request_unique_id)) {
                    $cancelRequest = $this->getCancelRequest($record);

                    if ($cancelRequest == false) {
                        continue;
                    }
               }

                $invoice = Invoices::_()->trackingInvoiceById($record->invoice_id);

                if ($invoice->hasError == true) {
                    $record->update(['last_retry_error' => $invoice->message]);
                    continue;
                }

                $invoice = $invoice->result[0];

                $result = false;

                $cancelResponse = Invoices::_()->cancelInvoice(['invoice_id' => $invoice->id]);

                if (!empty($cancelResponse->result)) {
                    $result = true;
                }

                if ($cancelResponse->hasError == true) {
                    if (!empty($cancelResponse->errorCode) && $cancelResponse->errorCode == 32) {
                        $result = true;
                    } else {
                        $record->update(['last_retry_error' => $cancelResponse->message]);
                        continue;
                    }
                }

                if (!is_null($cancelRequest)) {

                    if ($cancelRequest->metadata->state !== 'done') {
                        $postUpdateResponse = $this->updateCancelRequestPost($cancelRequest, ['state' => 'done']);
                        if ($postUpdateResponse->hasError == true) {
                            $record->update(['last_retry_error' => $postUpdateResponse->message]);
                            continue;
                        }
                    }

                }

                if ($result == true) {
                    $record->update(['done' => true]);
                }

            } catch (\Exception $exception) {
                $record->update(['last_retry_error' => $exception->getMessage()]);
                Log::error($exception);

            }
        }

    }

    private function getRecords()
    {
        return CancelInvoiceLog::where('done', false)->whereColumn('retry_count', '<', 'max_retry_count')->get();
    }

    private function updateCancelRequestPost($cancelRequest, $updateData)
    {
        $metadata = $cancelRequest->metadata;

        $data['name'] = $data['content'] = $cancelRequest->name ?? "";
        $data['uniqueId'] = $cancelRequest->uniqueId ?? "";
        $data['tags'] = ['invoiceCancelRequest'];
        $data['active'] = $data['canLike'] = $data['canComment'] = $data['canRate'] = false;
        $metadata->state = $updateData['state'];
        $metadata->adminNote = $payload['adminNote'] ?? $metadata->adminNote ?? "";
        $metadata->description = $payload['description'] ?? $metadata->description ?? "";
        $editorLogInfo = [
            'at' => time(),
            'user_name' => '',
            'ssoId' => null,
            'changes' => $updateData
        ];
        $metadata->changes[] = $editorLogInfo;

        $data['metadata'] = json_encode($metadata);

        return ApiRepository::_()->post(ApiRepository::_()->_postsApi . '/' . $cancelRequest->entityId, $data);

    }

    private function setApiToken($apiTokens, $record)
    {
        $apiToken = $apiTokens
            ->where('client_id', $record->client_id)
            ->first()->api_token;

        if (config('oauth.api_token') !== $apiToken) {
            config(['oauth.api_token' => $apiToken]);
            request()->headers->set('access-token', $apiToken);
        }

        if (config('oauth.client_id') !== $record->client_id) {
            config(['oauth.client_id' => $record->client_id]);
            request()->headers->set('client-id', $record->client_id);

        }
    }

    private function getCancelRequest($record)
    {
        $cancelRequest = ApiRepository::_()->get(ApiRepository::_()->_postsApi . '/' . $record->cancel_request_unique_id, ['identity' => 'uniqueId']);

        if ($cancelRequest->hasError == true) {
            $record->update(['last_retry_error' => $cancelRequest->message]);
            return false;
        }

        if (empty($cancelRequest->result)) {
            $record->update(['last_retry_error' => 'پست درخواست کنسلی یافت نشد.']);;
            return false;
        }

        $cancelRequest = $cancelRequest->result[0];

        if ($cancelRequest->metadata->state !== 'inProgress') {

            $postUpdateResponse = $this->updateCancelRequestPost($cancelRequest, ['state' => 'inProgress']);

            if ($postUpdateResponse->hasError == true) {
                $record->update(['last_retry_error' => $postUpdateResponse->message]);
                return false;
            }
        }

        return $cancelRequest;
    }

}
