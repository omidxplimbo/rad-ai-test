<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class SyncZooKeeperConfig extends Command
{
    protected $signature = 'config:sync-zk';
    protected $description = 'PRODUCTION BRIDGE: Sync flat Key-Value pairs from ZooKeeper into .env and rebuild cache.';

    public function handle()
    {
        $this->warn('--- START ZOOKEEPER FLAT ENV SYNC ---');

        $clusterHosts = '127.0.0.1:2181';
        $username = 'mo.bagheri';
        $password = 'MMn4Aesae7fe';

        $pyScript = "
import sys
import json
from kazoo.client import KazooClient

try:
    zk = KazooClient(hosts='{$clusterHosts}')
    zk.start(timeout=10)
    
    target_paths = [
        '/'
    ]
    
    output_data = {}
    for path in target_paths:
        if zk.exists(path):
            data, stat = zk.get(path)
            output_data[path] = data.decode('utf-8') if data else ''
        else:
            output_data[path] = ''
            
    zk.stop()
    zk.close()
    print(json.dumps(output_data))
except Exception as e:
    print(json.dumps({'error': str(e)}))
    sys.exit(1)
";

        $tempPath = storage_path('app/zk_flat_bridge.py');
        file_put_contents($tempPath, $pyScript);

        $process = new Process(['python3', $tempPath]);
        $process->run();

        $rawOutput = $process->getOutput();
        if (file_exists($tempPath)) { unlink($tempPath); }

        $result = json_decode($rawOutput, true);
        if (isset($result['error']) || !$result) {
            $this->error("ZooKeeper Sync Failed: " . ($result['error'] ?? 'Unknown error'));
            return Command::FAILURE;
        }

        $zooKeeperEnvData = [];
        foreach ($result as $path => $rawContent) {
            if (empty($rawContent)) { continue; }

            $lines = explode("\n", $rawContent);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line) && strpos($line, '#') !== 0 && strpos($line, '=') !== false) {
                    list($key, $value) = explode('=', $line, 2);
                    $zooKeeperEnvData[trim($key)] = trim($value);
                }
            }
        }

        if (empty($zooKeeperEnvData)) {
            $this->warn("No configurations found in ZooKeeper.");
            return Command::SUCCESS;
        }

        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            $this->error(".env file missing.");
            return Command::FAILURE;
        }

        $currentEnvContent = file_get_contents($envPath);
        $pattern = "/# --- START ZOOKEEPER MANAGED BLOCK ---[\s\S]*?# --- END ZOOKEEPER MANAGED BLOCK ---/";
        $currentEnvContent = preg_replace($pattern, '', $currentEnvContent);
        $currentEnvContent = rtrim($currentEnvContent) . "\n\n";

        $zkBlock = "# --- START ZOOKEEPER MANAGED BLOCK ---\n";
        foreach ($zooKeeperEnvData as $key => $value) {
            $zkBlock .= "{$key}={$value}\n";
            $this->info("[SYNCED] {$key}={$value}");
        }
        $zkBlock .= "# --- END ZOOKEEPER MANAGED BLOCK ---\n";

        file_put_contents($envPath, $currentEnvContent . $zkBlock);
        $this->info("SUCCESS: .env file updated.");

        $this->line("Rebuilding Laravel configuration cache...");
        $this->call('config:cache');

        $this->warn('--- END ZOOKEEPER SYNC & CACHE ---');
        return Command::SUCCESS;
    }
}