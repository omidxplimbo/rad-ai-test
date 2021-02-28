<?php

namespace App\Console\Commands;

use Core\Packages\tag_category\TagCategories;
use Core\System\Helper\ApiRepository;
use Fanap\Platform\Fanapium;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class handleTagTree extends Command
{

    private $maxLimits = 200 ;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'handleTagTree:start';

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


    public function updateTagMetadata($treeItem){
        $relatedPost = ApiRepository::_()->get('/posts', ['tags' => 'relatedTag_' . $treeItem->id]);
        if (!empty($relatedPost->result[0]->metadata)) {
            $postData['metadata'] = json_encode($relatedPost->result[0]->metadata);
            $postData['id'] = $treeItem->id;
            $response = ApiRepository::_()->post('/tags/update-metadata', $postData);
            if(!empty($response->result)){
                echo $treeItem->id . "\n"; 
            }
        }
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $trees = TagCategories::_()->recursive(1521);
        foreach($trees->result as $treeItem){
            $this->updateTagMetadata($treeItem);
            if(!empty($treeItem->children)){
                foreach($treeItem->children as $children){
                    $this->updateTagMetadata($children);
                }
            }
        }
    }
}
