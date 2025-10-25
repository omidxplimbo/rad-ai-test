<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateCurlFromLog extends Command
{

    protected $signature = 'log:tocurl {lineNumber}';
//    protected $signature = 'log:tocurl {file} {lineNumber}';

    public function handle()
    {
        $file = base_path('../radpod-services/storage/logs/requestLogger.log');
//        $file = $this->argument('file');
        $lineNumber = (int)$this->argument('lineNumber');


        if (!file_exists($file)) {
            $this->error("File not found: $file");
            return 1;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $matches = [];

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if ($data && isset($data['parentId']) && isset($data['type']) && $data['type']=='podRequest' && $data['parentId'] == $searchId) {
                $matches[] = $data;
            }
        }

        if (empty($matches)) {
            $this->error("No log entries found for id: $searchId");
            return 1;
        }

// لیست متدها برای انتخاب
        $methods = array_column($matches, 'requestUrl');
        $methods = array_values(array_unique($methods));

        $choice = $this->choice(
            'Multiple REQUEST found for this refId, choose one:',
            $methods
        );

// داده انتخابی
        $entry = collect($matches)->firstWhere('requestUrl', $choice);
        if (!$entry) {
            $this->error("Could not find entry for method: $choice");
            return 1;
        }

        $url = $entry['requestUrl'] ?? $entry['typeUrl'] ?? '';
        $headers = json_decode($entry['headers'] ?? '{}', true);
        $body = json_decode($entry['data'] ?? '{}', true);

        $method =strtoupper($entry['method']);
        $curl = "curl --location --request $method '$url'";

        if (!empty($headers)) {
            =======
            $totalLines = count($lines);

            if ($lineNumber < 1 || $lineNumber > $totalLines) {
                $this->error("Invalid line number. File has only $totalLines lines.");
                return 1;
            }

            // گرفتن خط مورد نظر
            $line = $lines[$lineNumber - 1];
            $entry = json_decode($line, true);

            if (!$entry) {
                $this->error("Line $lineNumber is not a valid JSON log entry.");
                return 1;
            }

            // ساخت CURL از داده‌ی همان خط
            $url = $entry['requestUrl'] ?? $entry['typeUrl'] ?? '';
            $headers = json_decode($entry['headers'] ?? '{}', true);
            $body = json_decode($entry['data'] ?? '{}', true);
            $method = strtoupper($entry['method'] ?? 'GET');

            if (!$url) {
                $this->error("No URL found in line $lineNumber.");
                return 1;
            }

            $curl = "curl --location --request $method '$url'";

            if (!empty($headers) && is_array($headers)) {
                >>>>>>> dev-v22.4.0
            foreach ($headers as $key => $value) {
                $curl .= " \\\n  --header '" . $key . ": " . $value . "'";
            }
        }

            if (!empty($body)) {
                if (isset($headers['Content-Type']) &&
                    str_contains($headers['Content-Type'], 'application/x-www-form-urlencoded')) {
                    $formParams = http_build_query($body);
                    $curl .= " \\\n  --data '" . $formParams . "'";
                } else {
                    $curl .= " \\\n  --data '" . json_encode($body, JSON_UNESCAPED_UNICODE) . "'";
                }
            }

            <<<<<<< HEAD
        $this->info("\nGenerated CURL command:\n");
        $this->line($curl);

// کپی در کلیپ‌بورد
=======
        $this->info("\nGenerated CURL command (from line $lineNumber):\n");
        $this->line($curl);

>>>>>>> dev-v22.4.0
        $this->copyToClipboard($curl);

        return 0;
    }

    private function copyToClipboard($text)
    {
        if (PHP_OS_FAMILY === 'Darwin') {
            exec("echo " . escapeshellarg($text) . " | pbcopy");
        } elseif (PHP_OS_FAMILY === 'Windows') {
            $process = proc_open("clip", [
                ["pipe", "r"], ["pipe", "w"], ["pipe", "w"],
            ], $pipes);
            if (is_resource($process)) {
                fwrite($pipes[0], $text);
                fclose($pipes[0]);
                proc_close($process);
            }
        } else {
            exec("echo " . escapeshellarg($text) . " | xclip -selection clipboard");
        }

        $this->info("✅ Curl copied to clipboard!");
    }
}
