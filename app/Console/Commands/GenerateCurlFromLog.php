<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateCurlFromLog extends Command
{
    protected $signature = 'log:tocurl {file} {id}';
    protected $description = 'Find logs by ID, list methods, and generate curl for chosen one';

    public function handle()
    {
        $file = $this->argument('file');
        $searchId = $this->argument('id');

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

        $this->info("\nGenerated CURL command:\n");
        $this->line($curl);

// کپی در کلیپ‌بورد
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
