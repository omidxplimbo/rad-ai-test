<?php

namespace Cms\Packages\movie;

use Fanap\Platform\Fanapium;
use Fanap\Platform\shared\Input;

class Movies extends Fanapium
{
    private static $_instance = null;

    public static function _()
    {
        if (self::$_instance == null) {
            self::$_instance = new Movies;
        }
        return self::$_instance;
    }
//debug file permission 2
    public function lists()
    {
        $attributes['offset'] = !empty(Input::get('offset')) ? Input::get('offset') : 0 ;
        $attributes['size'] = !empty(Input::get('size')) ? Input::get('size') : $this->_pg_size ;
        $attributes['q'] = !empty(Input::get('keyword')) ? Input::get('keyword') : '' ;
        $attributes['tag'] = 'movie';
        if (!empty($attributes['q'])) {
            $rows = $this->searchPost($attributes);
        } else {
            $rows = $this->listTimelineWithResult($attributes);
        }
        if( $rows->hasError == false){
            foreach ($rows->result as $r => $row){
                if(!empty($row->metadata)){
                    $row->metadata = json_decode($row->metadata);
                    if(!empty($row->metadata->preview)){
                         $row->metadata->preview = config('services.displayImage') . $row->metadata->preview;
                    }
                    if(!empty($row->metadata->images) && count($row->metadata->images) > 0 ){
                        foreach ($row->metadata->images as $i => $image){
                            $row->metadata->images[$i] =  config('services.displayImage') . '?imageId=' . $image->id . '&hashCode=' .$image->hashCode;
                        }
                    }
                    if(!empty($row->metadata->teaser)){
                        $row->metadata->teaser = config('services.displayFile') . '?fileId=' . $row->metadata->teaser->id . '&hashCode=' .$row->metadata->teaser->hashCode;
                    }
                }
                $rows->result[$r] =  $row;
            }
        }
        return $rows;
    }



    public function edit($id)
    {
        $row = $this->listTimelineWithResult([
            'entityId' => $id
        ]);
        if(!empty($row->result)){
            if(!empty($row->result[0]->metadata)){
                $row->result[0]->metadata = json_decode($row->result[0]->metadata);
                if(!empty($row->result[0]->metadata->preview)){
                    $row->result[0]->metadata->preview = config('services.displayImage') . $row->result[0]->metadata->preview;
                }
                if(!empty($row->result[0]->metadata->images) && count($row->result[0]->metadata->images) > 0 ){
                    foreach ($row->result[0]->metadata->images as $i => $image){
                        $row->result[0]->metadata->images[$i] =  config('services.displayImage') . '?imageId=' . $image->id . '&hashCode=' .$image->hashCode;
                    }
                }
                if(!empty($row->result[0]->metadata->teaser)){
                    $row->result[0]->metadata->teaser = config('services.displayFile') . '?fileId=' . $row->result[0]->metadata->teaser->id . '&hashCode=' .$row->result[0]->metadata->teaser->hashCode;
                }

            }
        }
        if(!empty(Input::get('schemaQL'))){
            return $row;
        }else{
            return (object) [
                'result' => $row->result[0]
            ];
        }
    }



    public function create($payload)
    {
        return $this->createPost($payload);
    }


    public function update($payload, $id)
    {
        return $this->createPost($payload, $id);
    }

}
