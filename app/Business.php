<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        "name",
        "environment",
        "api_token",
        "website",
        "panel",
        "collection_id",
        "footer",
        "slug",
        "full_name",
        "client_secret",
        "client_id",
    ];
}
