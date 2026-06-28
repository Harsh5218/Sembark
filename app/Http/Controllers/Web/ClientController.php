<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\ClientRepository;
use DB;
use Illuminate\Http\Request;
use Validator;

class ClientController extends Controller
{
    protected $clientadmin;

    /**
     * Create a ClientAdminRepository instance.
     *
     * @return void
     */
    public function __construct(ClientRepository $clientadmin)
    {
        $this->clientadmin = $clientadmin;
    }

    public function clientCommonListing($perPage)
    {
        try {
            $userListing = $this->clientadmin->paginateClient($perPage);
            if (! empty($userListing) && $userListing) {
                return $userListing;
            } else {
                return [];
            }
        } catch (\Exception $e) {
            return [];
        }
    }

    public function shortUrlListing($perPage)
    {
        try {
            $short_url_listing = $this->clientadmin->paginateShortUrl($perPage);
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
        $data['listing']   = $this->clientCommonListing(2);
        $data['short_url'] = $this->shortUrlListing(2);
        return view('client.dashboard', $data);
    }

    public function createUser()
    {
        return view('client.create-user');
    }

    public function saveClient(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string',
            'email' => 'required|email|unique:users,email,NULL,id',
            'role'  => 'required|in:2,3',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            DB::beginTransaction();
            $client = $this->clientadmin->clientCreate($request);
            if (! $client && empty($client)) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
            }
            DB::commit();
            return redirect()->route('client.admin.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function shortUrl()
    {
        return view('client.create-short-url');
    }

    public function saveShortUrl(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|unique:short_urls,short_code,NULL,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            DB::beginTransaction();
            $client = $this->clientadmin->saveShortUrl($request);
            if (! $client && empty($client)) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
            }
            DB::commit();
            return redirect()->route('client.admin.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage(),
            ]);
        }
    }

    public function shortUrlListingPage()
    {
        $data['short_url'] = $this->shortUrlListing(5);
        return view('client.short-url-listing', $data);

    }

    public function clientListing()
    {
        $data['listing'] = $this->clientCommonListing(5);
        return view('client.client-listing', $data);
    }
}
