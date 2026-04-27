<?php

namespace App\Console\Commands;

use Core\Packages\sub_business\PivotBusinesses;
use Core\System\Exceptions\CoreException;
use Core\System\Helper\ApiRepository;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use DB;
use const Siler\Monolog\emergency;

class AssignMultiInvoiceSharesToPost extends Command
{
    protected $signature = 'assignMultiInvoiceSharesToPost:start';

    public function handle()
    {
        $apiTokens = PivotBusinesses::get(['client_id', 'api_token','business']);

        $metaQuery = [
            'field' => 'product_type_id',
            'exist' => 'true',
            'and' => [
                [
                    'field' => '_tag',
                    'is' => 'product',
                    'and' => [[
                        'field' => 'multiInvoicePercent.main',
                        'exist' => 'true'
                    ]]
                ]
            ]
        ];

        foreach ($apiTokens as $apiToken) {
            $rows = Fanapium::_()->searchTimelineByMetadata(1, $metaQuery, ['offset' => 0, 'size' => 50, '_token_' => $apiToken->api_token]);

            $promises = [];
            $offset = 0;
            $size = 50;
            $rowsCount = $rows->count;
            echo 'token: ' .  $apiToken?->business . ' count: ' . $rowsCount . "\n";
            while ($rowsCount > 0) {
                $rowsCount -= $size;

                $data['offset'] = $offset;
                $data['size'] = $size;
                $data['metaQuery'] = json_encode($metaQuery);
                $data['_token_'] = $apiToken->api_token;

                $promises[] = [
                    'data' => $data,
                    'url' => 'searchTimelineByMetadata',
                ];

                $offset += $size;
            }

            $posts = [];
            $counter = 0;
            $responsePromise = ApiRepository::_()->get(ApiRepository::_()->_threadApi . '/multi-url', ['threads' => $promises]);

            if(!empty($responsePromise)){
                foreach ($responsePromise as $promise) {
                    if (isset($promise->hasError) && !$promise->hasError) {
                        if (!empty($promise->result)) {
                            foreach ($promise->result as  $row) {
                                $counter++;
                                $row = $row->item ?? $row;
                                $metadata = json_decode($row->metadata);
                                if (!empty($metadata->multiInvoicePercent)) {
                                    echo 'Check=> ' . $counter  . ' ' . $row->entityId . "\n";
                                    $checkHasProductRelated = $this->checkHasProductRelated($metadata->multiInvoicePercent, $row->entityId, $row->id, $apiToken->api_token);
                                    if (isset($checkHasProductRelated['name'])) {
                                        $posts[] = $checkHasProductRelated;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            if ($posts) {
                $promise = [];
                foreach ($posts as $index => $post) {
                    $promise[$index + 1] = Fanapium::_()->createPost($post, null, true);
                }
                $responses = Fanapium::_()->guzzleRequestsAsync($promise);
                foreach ($responses as $response) {
                    if (!$response->hasError) {
                        if (isset($response->result->entityId)) {
                            echo 'token: ' . $apiToken?->business. ' entityId: ' . $response->result->entityId . " ✔️\n";
                        }
                    } else {
                        // dump($response,$posts);//for debugging
                    }
                }
            }

        }
    }

    private function checkHasProductRelated($multiInvoices, $entityId, $postId, $apiToken)
    {
        $indexU = 'product_related_info';
        $indexC = 'productRelatedInfo';
        $entityIdentity = $indexU . '_entity_id_' . $entityId;

        $metaQuery = [
            'field' => '_tag',
            'is' => $entityIdentity
        ];

        $rows = Fanapium::_()->searchTimelineByMetadata(4096, $metaQuery, ['offset' => 0, 'size' => 50, '_token_' => $apiToken]);

        $tags = [$indexU, $entityIdentity, $indexU . '_post_id_' . $postId];
        $metadata = [$indexC . 'EntityId' => $entityId, $indexC . 'PostId' => $postId, 'multiInvoicePercent' => $multiInvoices,];

        if (!$rows->hasError) {
            if (empty($rows->result)) {
                $data = [
                    'tags' => $tags,
                    'metadata' => json_encode($metadata),
                    'content' => $entityIdentity,
                    'name' => $entityIdentity,
                    'uniqueId' => $entityIdentity,
                    'enable' => 'false',
                    'canComment' => 'false',
                    'canLike' => 'false',
                    'canRate' => 'false'
                ];
                $data['_token_'] = $apiToken;
                return $data;
            }
        }
    }
}
