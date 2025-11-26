<?php

namespace Agenciafmd\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request): View
    {
        $monthTime = $this->getMonthTime($request->month);
        $view['monthTime'] = $monthTime;
        $view['month'] = Carbon::createFromTimestamp($monthTime)
            ->locale('pt_BR')
            ->timezone('America/Sao_Paulo')
            ->translatedFormat('F Y');
        $view['startDate'] = strtotime("last Sunday", $monthTime);
        $view['prev'] = $this->prevMonth($monthTime);
        $view['next'] = $this->nextMonth($monthTime);

        return view('frontend::pages.index', $view);
    }

    private function prevMonth($time)
    {
        return date('Y-m-d', strtotime("-1 month", $time));
    }

    private function nextMonth($time)
    {
        return date('Y-m-d', strtotime("+1 month", $time));
    }

    private function getMonthTime($month)
    {


        $monthTime = strtotime(date("Y-m-1"));
        if(isset($month)){
            $data = date_parse_from_format("Y-m-d", $month);
            $monthTime = strtotime("{$data['year']}-{$data['month']}-1");
        }
        return $monthTime;
    }
}
