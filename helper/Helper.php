<?php

/**
 * @return view
 */

use App\Models\Notification\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

if ( !function_exists('viewPath') ) {
    function viewPath($fileName, $data=null)
    {
        return view($fileName, $data ? ($data) : []);
    }
}



if ( !function_exists('converToString') )
{
    function converToString($array)
    {
        $flattenArray = Arr::flatten($array);
        return implode(',', $flattenArray);
    }
}

/**
 * date range
 */
if ( !function_exists("date_range") )
{
	function date_range($data)
	{
		$result = null;
        if($data){
            try {
				//remove spaces
				$data = str_replace(' ', '', $data);

				$data = explode('-',$data);
				$from = explode('/',$data[0]);
				$to = explode('/',($data[1]?? '00/00/00'));
				$result = [
					'from' => $from[2].'-'.$from[1].'-'.$from[0],
					'to' => $to[2].'-'.$to[1].'-'.$to[0],
				];
			} catch (\Throwable $th) {
				//throw $th;
				return null;
			}
        }

        return $result;
	}
}

/**
 * to response json format
 *
 * @param string $status success || error
 * @param string $msg
 * @param string $redirectUrl
 * @param integer $code
 * @return response with json
*/
if ( !function_exists('jsonResponse') ) {
    function jsonResponse($status, $msg, $redirectUrl=null, $code=200)
    {
        return response()->json([
            'status' => $status,
            'msg' => $msg,
            'redirectUrl' => $redirectUrl
        ], $code);
    }

    /**
     * get auth user_id
     *
     * @return integer
     */
    if (!function_exists('get_user_id')) {

        function get_user_id()
        {
            return auth()->user()->id ?? 0;
        }
    }

    /**
     * date format Y-m-d
     *
     * @param string $date
     * @return void date with Y-m-d format
     */
    if ( !function_exists('ymd') ) {
        function ymd($date)
        {
            if($date) {
                return date('Y-m-d', strtotime($date));
            }

            return NULL;
        }
    }

    /**
     * date format d-m-Y
     *
     * @param string $date
     * @return void date with d-m-Y format
     */
    if ( !function_exists('dmy') ) {
        function dmy($date)
        {
            if($date) {
                return date('d-m-Y', strtotime($date));
            }

            return NULL;
        }
    }

    /**
     * date range
     */
    if ( !function_exists("dateRange") )
    {
        function dateRange($data)
        {
            $result = null;
            if($data){
                try {
                    //remove spaces
                    $data = str_replace(' ', '', $data);

                    $data = explode('-',$data);
                    $from = explode('/',$data[0]);
                    $to = explode('/',($data[1]?? '00/00/00'));
                    $result = [
                        'from' => $from[2].'-'.$from[1].'-'.$from[0],
                        'to' => $to[2].'-'.$to[1].'-'.$to[0],
                    ];
                } catch (\Throwable $th) {
                    //throw $th;
                    return null;
                }
            }

            return $result;
        }
    }

    /**
     * is auth user is super admin
     */
    if( !function_exists('isSuperAdmin')) {
        function isSuperAdmin()
        {
            $is_superadmin = get_user_id() == 1;

            return $is_superadmin;
        }
    }

    if( !function_exists('isStaff')) {
        function isStaff()
        {
            return auth()->user()->user_type === 'staff';
        }
    
    }

    if( !function_exists('isStudent')) {
        function isStudent()
        {
            return auth()->user()->user_type === 'student';
        }
    
    }

    if( !function_exists('isTeacher')) {
        function isTeacher()
        {
            return auth()->user()->user_type === 'teacher';
        }
    
    }

    /**
     * get last number of last page
     */
    if (! function_exists('getLastSerialNo')) {
        function getLastSerialNo($value)
        {
            $data = 0;
            if(method_exists($value, 'perPage')) {
                $data = $value->perPage() * $value->currentPage() - $value->perPage();
            }

            return $data;
        }
    }

    /**
     * for permission user
     */
    if( !function_exists('hasPermission')) {
        function hasPermission($main_module, $sub_module, $permission)
        {
            $user = Auth::user();
            $is_permission = false;
            if(!$user->isSuperAdmin()) {
                $is_permission = $user->hasPermission($main_module, $sub_module, $permission);
            }

            return $is_permission;
        }
    }


    /**
     * common Notification with user_id, module
     *
     * @return Notification collection $notifications
    */
    if ( !function_exists('getAllNoti') ) {
        function getAllNoti()
        {
            $notifications = Notification::where('user_id', get_user_id())
                                                                ->whereNull('read_at')->get();

            return $notifications;
        }
    }

/**
 * read Notifi
 */
if ( !function_exists('readNoti') ) {
    function readNoti($module, $module_id)
    {
        $notification = Notification::where('module', $module)
                                    ->where('module_id', $module_id)
                                    ->whereNull('read_at')
                                    ->first();
        if($notification) {
            $notification->update([
                'read_at' => ymd(now())
            ]);
        }
    }
}

    /**
     * count noti
     * @return string
    */
    if ( !function_exists('countNoti') ) {
        function countNoti($count)
        {
            return '<span class="badge badge-pill badge-danger">'.$count.'</span>';
        }
    }
}

/**
 * noti count
 */
if ( !function_exists('caseCounter') )
{
	function caseCounter($count=null)
	{
		return $count? '<small class="badge badge-danger">'.$count.'</small>': null;
	}
}




/**
 * english number to myanmar number
 *
 * @param integer $number
 * @return string with myanmar number
 */
if (! function_exists('toMmNum')) {
    function toMmNum($number)
    {
        if($number) {
            $array = [
                '0' => '၀',
                '1' => '၁',
                '2' => '၂',
                '3' => '၃',
                '4' => '၄',
                '5' => '၅',
                '6' => '၆',
                '7' => '၇',
                '8' => '၈',
                '9' => '၉',
            ];

            return strtr($number, $array);
        }

        return NULL;
    }
}

/**
 * str lower & remove space & _ & special ...
 * for image name
 */
if ( !function_exists('str_replace_special') ) {
    function str_replace_special($value)
    {
        return strtolower(preg_replace('~[ \\\\/:*?"<>+!@#.,$%^&*()=|_-]~', '', $value));
    }
}

/**
 * @param array
 * @return bool
 * Check params include in array or not
 */
if ( !function_exists('isSearchKeywordExists') ) {
    function isSearchKeywordExists(array $keywords)
    {
        $count = 0;

        // $key_words = [
        //     'product_name_eng',
        //     'brand_name_eng',
        //     'product_code',
        //     'company_name_eng',
        //     'company_name_mm'
        // ];
        
        foreach($keywords as $key_word) {
            if(request($key_word) != null) {
                $count += 1;
            }
        }

        $data = $count > 0;

        return $data;
    }
}
