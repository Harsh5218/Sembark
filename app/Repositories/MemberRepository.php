<?php
namespace App\Repositories;

use App\Models\ShortUrl;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class MemberRepository
{
    /**
     * @return void
     */
    public function __construct()
    {
        $this->serviceName = "Short Url";
    }


    /**
     *
     * @return ShortUrl instance
     */
    public function Short_url()
    {
        return new ShortUrl;
    }

    public function paginateShortUrl($perPage)
    {
        return $this->Short_url()->select('id', 'user_id', 'short_code', 'clicks', 'created_at')->where('user_id', getUserId())->paginate($perPage)->toArray();
    }

    /**
     * Create short url using given request.
     * @param object $request
     */
    public function saveShortUrl(Request $request)
    {
        $fieldDataArray['short_code'] = $request->url;
        $fieldDataArray['user_id']    = getUserId();
        $fieldDataArray['company_id']    = getCompanyId();
        return $this->Short_url()->insertGetId($fieldDataArray);
    }

}
