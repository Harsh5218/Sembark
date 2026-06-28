<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\MemberRepository;
use Illuminate\Http\Request;
use Validator;
use DB;

class MemberController extends Controller
{
    protected $memberadmin;

    /**
     * Create a ClientAdminRepository instance.
     *
     * @return void
     */
    public function __construct(MemberRepository $memberadmin)
    {
        $this->memberadmin = $memberadmin;
    }

    public function shortUrlListing($perPage)
    {
        try {
            $short_url_listing = $this->memberadmin->paginateShortUrl($perPage);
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
        $data['short_url'] = $this->shortUrlListing(4);
        return view('member.dashboard', $data);

    }

    public function createMemberUrl()
    {
        return view('member.short-url');
    }

    public function memberSaveShortUrl(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => 'required|url|unique:short_urls,short_code,NULL,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            DB::beginTransaction();
            $client = $this->memberadmin->saveShortUrl($request);
            if (! $client && empty($client)) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
            }
            DB::commit();
            return redirect()->route('member.admin.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage(),
            ]);
        }
    }
}
