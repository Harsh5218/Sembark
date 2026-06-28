<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\SuperAdminRepository;
use DB;
use Illuminate\Http\Request;
use Validator;

class SuperAdminController extends Controller
{
    protected $superadmin;

    /**
     * Create a SuperAdminRepository instance.
     *
     * @return void
     */
    public function __construct(SuperAdminRepository $superadmin)
    {
        $this->superadmin = $superadmin;
    }

    public function clientCommonListing($perPage)
    {
        try {
            $userListing = $this->superadmin->paginateUser($perPage);
            if (! empty($userListing) && $userListing) {
                return $userListing;
            } else {
                return [];
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    public function superAdminShortUrlListing($perPage)
    {
        try {
            $short_url_listing = $this->superadmin->paginateShortUrl($perPage);
            if (! empty($short_url_listing) && $short_url_listing) {
                return $short_url_listing;
            } else {
                return [];
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    public function dashboard()
    {
        $data['listing']   = $this->clientCommonListing(10);
        $data['short_url'] = $this->superAdminShortUrlListing(2);
        return view('super-admin.dashboard', $data);
    }

    public function createClient()
    {
        return view('super-admin.create-client');
    }

    public function shortUrlListing()
    {
        $data['short_url'] = $this->superAdminShortUrlListing(5);
        return view('super-admin.short-url-listing', $data);

    }

    public function clientListing(Request $request)
    {
        $data['listing'] = $this->clientCommonListing(5);
        return view('super-admin.client-listing', $data);

    }

    public function saveClient(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string',
            'email' => 'required|email|unique:users,email,NULL,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            DB::beginTransaction();
            $user = $this->superadmin->userCreate($request);
            if (! $user && empty($user)) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
            }
            DB::commit();
            return redirect()->route('super.admin.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
