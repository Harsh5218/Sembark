<?php
namespace App\Repositories;

use App\Models\ShortUrl;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class SuperAdminRepository extends BaseRepository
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
     * @return User instance
     */
    public function user()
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

    public function paginateUser($perPage)
    {
        return $this->user()->select('id', 'fname', 'lname')->where('created_by', 1)->withSum('superAdminShortUrls', 'clicks')
        ->withCount(['users', 'superAdminShortUrls'])->where('role_id', '!=', 1)->paginate($perPage)->toArray();
    }

    public function paginateShortUrl($perPage)
    {
        return $this->Short_url()->with(['user' => function ($query) {
            $query->select('id', 'fname', 'lname');
        }])->select('id', 'user_id', 'short_code', 'clicks', 'created_at'
        )->paginate($perPage)->toArray();
    }

    /**
     * Create User using given request.
     * @param object $request
     * @return User details
     */
    public function userCreate(Request $request)
    {
        $fieldDataArray['fname']      = $request->name;
        $fieldDataArray['email']      = $request->email;
        $fieldDataArray['role_id']    = 2;
        $fieldDataArray['password']   = Hash::make('P@ssword');
        $fieldDataArray['created_by'] = getUserId();
        $fieldDataArray['created_at'] = now();
        $fieldDataArray['updated_at'] = now();
        $userDetails = $this->user()->create($fieldDataArray);
        $this->user()->where('id', $userDetails->id)->update(['company_id' => $userDetails->id]);
        /* Email verification Mail  */
        $emailDetails = [
            'name' => $userDetails->fname . ' ' . $userDetails->lname,
            'login_link' => config('custom.app_url'),
            'email' => $userDetails->email,
            'password' => 'P@ssword',
        ];
        $this->sendMail($emailDetails, 'login-link', "Login Details");
        return $userDetails->id;
    }

}
