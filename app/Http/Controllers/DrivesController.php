<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestStaticLinkRequest;
use Core\System\Helper\ApiRepository;
use Illuminate\Support\Facades\DB;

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
        ApiRepository::_()->post('file-manager/offline-stream/static-links', $staticLinkData);
        return response()->json(['result' => 'done']);
    }

}
