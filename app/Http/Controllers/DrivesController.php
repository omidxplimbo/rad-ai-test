<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestStaticLinkRequest;
use Core\System\Exceptions\CoreException;
use Core\System\Helper\ApiRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DrivesController extends Controller
{

    public function staticLink(RequestStaticLinkRequest $request)
    {
        $data = $request->validated();
        $clientId = $data['clientId'] ?? '';
        $business = DB::table('pivot_businesses')->where('client_id', $clientId)->first();

        $staticLinkData = [
            'streamType' => 'HLS',
            'fileHash' => $data['fileHash'] ?? "",
            'qualities' => $data['quality'] ?? "",
            'desiredId' => $data['fileHash'],
            'apiToken' => $business->api_token ?? ""
        ];
        $response = ApiRepository::_()->post('file-manager/offline-stream/static-links', $staticLinkData);
        $this->writeCustomLog("static-link-response | fileHash:" . $data['fileHash'] ?? "No-hash", $response);
        return response()->json(['result' => 'done']);
    }



    public function readAndFilterLogFile(Request $request)
    {
        $filePath = storage_path('logs/offline_stream/custom_log.txt');

        if (!file_exists($filePath)) {
            return response()->json([
                'hasError' => true,
                'message' => 'Log file not found',
            ]);
        }

        $size = $request->input('size', 50);
        $offset = $request->input('offset', 0);
        $fileHash = $request->input('fileHash', "");

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $filtered = [];

        foreach ($lines as $line) {
            // Expected format:
            // [timestamp] type | fileHash:HASH | JSON
            if (!preg_match('/^\[(.*?)\]\s+([^\|]+)\|\s+fileHash:([^\s\|]+)\s+\|\s+(.*)$/', $line, $matches)) {
                continue;
            }

            [$_, $timestamp, $type, $hash, $json] = $matches;

            if ($fileHash && $hash !== $fileHash) {
                continue;
            }

            $filtered[] = [
                'timestamp' => $timestamp,
                'type' => trim($type),
                'fileHash' => $hash,
                'data' => json_decode($json, true) ?: $json
            ];
        }

        // Pagination
        $total = count($filtered);

        $pagedLogs = array_slice($filtered, $offset, $size);
        return response()->json([
            'total' => $total,
            'logs' => $pagedLogs
        ]);
    }
    private function writeCustomLog($message, $data = [])
    {
        $logPath = storage_path('logs/offline_stream/custom_log.txt');

        // Ensure directory exists
        if (!File::exists(dirname($logPath))) {
            File::makeDirectory(dirname($logPath), 0755, true);
        }

        $timestamp = now("Asia/Tehran")->format('Y-m-d H:i:s');
        $context = json_encode($data);

        $logEntry = "[{$timestamp}] {$message} | {$context}" . PHP_EOL;

        File::append($logPath, $logEntry);
    }

}
