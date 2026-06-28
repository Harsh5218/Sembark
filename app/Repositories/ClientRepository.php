<?php
namespace App\Repositories;

use App\Models\ShortUrl;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class ClientRepository extends BaseRepository
{
    /**
     * @return void
     */
    public function __construct()
    {
        $this->serviceName = "User";
    }

    /**
     *
     * @return Client instance
     */
    public function client()
    {
        return new User;
    }

    /**
     *
     * @return ShortUrl instance
     */
    public function Short_url()
    {
        return new ShortUrl;
    }

    public function paginateClient($perPage)
    {
        return $this->client()->select('id', 'fname', 'lname', 'email', 'role_id')->withCount('shortUrls')->where('created_by', getUserId())->paginate($perPage)->toArray();
    }

    public function paginateShortUrl($perPage)
    {
        return $this->Short_url()->with(['user' => function ($query) {
            $query->select('id', 'fname', 'lname');
        }])->select('id', 'user_id', 'short_code', 'clicks', 'created_at'
        )->where('company_id', getCompanyId())->paginate($perPage)->toArray();
    }

    /**
     * Create User using given request.
     * @param object $request
     */
    public function clientCreate(Request $request)
    {
        $fieldDataArray['fname']      = $request->name;
        $fieldDataArray['email']      = $request->email;
        $fieldDataArray['role_id']    = $request->role;
        $fieldDataArray['password']   = Hash::make('P@ssword');
        $fieldDataArray['created_by'] = getUserId();
        $fieldDataArray['created_at'] = now();
        $fieldDataArray['updated_at'] = now();
        $userDetails = $this->client()->create($fieldDataArray);
        $this->client()->where('id', $userDetails->id)->update(['company_id' => getCompanyId()]);
        // /* Email verification Mail  */
        $emailDetails = [
            'name'       => $userDetails->fname . ' ' . $userDetails->lname,
            'login_link' => config('custom.app_url'),
            'email'      => $userDetails->email,
            'password'   => 'P@ssword',
        ];
        $this->sendMail($emailDetails, 'login-link', "Login Details");
        return $userDetails->id;
    }

    /**
     * Create short url using given request.
     * @param object $request
     */
    public function saveShortUrl(Request $request)
    {
        $fieldDataArray['short_code'] = $request->url;
        $fieldDataArray['user_id']    = getUserId();
        $fieldDataArray['company_id'] = getCompanyId();
        return $this->Short_url()->insertGetId($fieldDataArray);
    }

}
