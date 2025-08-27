<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserReport;
use App\Models\Blog;
use App\Models\ProjectContent;
use Illuminate\Support\Str;
use session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Jenssegers\Agent\Agent;

class WebController extends Controller
{

    private function getDeviceType(Request $request)
    {
        $agent = $request->header('User-Agent');
        if (preg_match('/mobile/i', $agent)) return 'Mobile';
        if (preg_match('/tablet/i', $agent)) return 'Tablet';
        return 'Desktop';
    }
    
    public function index(Request $request) {
        session(['kwd_token' => $request->fullUrl()]);
        return view('index');
    }

    public function step1(Request $request) {

        if ($request->start != 'new') {
            return redirect('/');
        }

        $user = UserReport::where('unique_token', session('user_token'))->first();
        if($user){
            return view('step-1', compact('user'));
        }else{
            return view('step-1');
        }
    }

    public function step1Submit(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
        ]);

        $ip = $request->ip() === '127.0.0.1' ? '8.8.8.8' : $request->ip(); // fallback IP
        $location = Http::get("http://ipinfo.io/{$ip}/json")->json();

        $uniqueToken = Str::uuid();
        $agent = new Agent;

        $user = UserReport::create([
            'full_name' => $request->full_name,
            'phone_no' => null,
            'gender' => $request->gender,
            'unique_token' => $uniqueToken,
            'browser' => $agent->browser().' '.$agent->version($agent->browser()) ?? $request->header('User-Agent'),
            'device_type' => $this->getDeviceType($request) ?? $agent->device(),
            'os_type' => $agent->platform() ?? PHP_OS,
            'country' => $location['country'] ?? null,
            'state'   => $location['region'] ?? null,
            'city'    => $location['city'] ?? null,
            'kwd_token'    => session('kwd_token') ?? null,
        ]);

        session(['user_token' => $uniqueToken]);

        if ($user->gender === 'female') {
            return redirect()->route('wstep2');
        } else {
            return redirect()->route('step2');
        }
    }

    public function step2() {

        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('step-2', compact('user'));
        }else{
            return view('step-2');
        }
    }

    public function step2Submit(Request $request)
    {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        $dob = $request->date.'-'.$request->month.'-'.$request->year;
        $user->update([
            'dob' => $dob,
        ]);

        if ($user->gender === 'female') {
            return redirect()->route('wstep3');
        } else {
            return redirect()->route('step3');
        }
    }

    public function step3() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('step-3', compact('user'));
        }else{
            return view('step-3');
        }
    }

    public function step3Submit(Request $request)
    {
        // $request->validate([
        //     'height' => 'required',
        //     'lenthtype' => 'required',
        // ]);

        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($request->height_inch){
            $height = $request->height_ft .'.'. $request->height_inch .' '.$request->lenthtype;
        }else{
            $height = $request->height.' '.$request->lenthtype;
        }
        
        $user->update([
            'height' => null,
        ]);
        $user->update([
            'height' => $height,
        ]);

        if ($user->gender === 'female') {
            return redirect()->route('wstep4');
        } else {
            return redirect()->route('step4');
        }
    }


    public function step4() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('step-4', compact('user'));
        }else{
            return view('step-4');
        }
    }
    public function step4Submit(Request $request)
    {
        $request->validate([
            'weight' => 'required|max:255',
            'lenthtype' => 'required|in:kg,lbs',
        ]);

        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        $user->weight = null;
        $user->save();

        $weight = $request->weight.' '.$request->lenthtype;
        
        $user->update(['weight' => $weight]);

        if ($user->gender === 'female') {
            return redirect()->route('wstep5');
        } else {
            return redirect()->route('step5');
        }
    }


    public function step5() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('step-5', compact('user'));
        }else{
            return view('step-5');
        }
    }

    public function step5Submit(Request $request)
    {
        $request->validate([
            'body_type' => 'required|string|max:255',
        ]);

        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        $user->update([
            'body_type' => $request->body_type,
        ]);

        if ($user->gender === 'female') {
            return redirect()->route('wstep6');
        } else {
            return redirect()->route('step6');
        }
        // return redirect()->route('step6');
    }

    public function step6() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('step-6', compact('user'));
        }else{
            return view('step-6');
        }
    }
    public function step6Submit(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        $user->update([
            'email' => $request->email,
        ]);

        if ($user->gender === 'female') {
            return redirect()->route('wreport');
        } else {
            return redirect()->route('report');
        }
        // return redirect()->route('report');
        
    }


    public function wstep2() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('w-step-2', compact('user'));
        }else{
            return view('w-step-2');
        }
    }
    public function wstep3() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('w-step-3', compact('user'));
        }else{
            return view('w-step-3');
        }
    }
    public function wstep4() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('w-step-4', compact('user'));
        }else{
            return view('w-step-4');
        }
    }
    public function wstep5() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('w-step-5', compact('user'));
        }else{
            return view('w-step-5');
        }
    }
    public function wstep6() {
        $user = UserReport::where('unique_token', session('user_token'))->firstOrFail();
        if($user){
            return view('w-step-6', compact('user'));
        }else{
            return view('w-step-6');
        }
    }

    public function report() {
        return view('report');
    }

    public function wreport() {
        return view('w-report');
    }
    
    
    public function finalreport($unique_token = null)
    {
        $product = Blog::with('category')->where('status', 'published')->first();
        $userReport = UserReport::where('unique_token', $unique_token ?? session('user_token'))->firstOrFail();
    
        // Extract weight and unit
        $rawWeight = trim($userReport->weight); // e.g., "80 kg"
        preg_match('/^([\d.]+)\s*(kg|lbs)$/i', $rawWeight, $matches);
        $weightValue = isset($matches[1]) ? (float) $matches[1] : 0;
        $weightUnit = isset($matches[2]) ? strtolower($matches[2]) : 'kg';
        $useMetric = $weightUnit === 'kg';
    
        // Convert height to meters
        $heightRaw = strtolower(trim($userReport->height)); // e.g., "179 cm"
        if (str_contains($heightRaw, 'ft')) {
            $heightValue = (float) str_replace('ft', '', $heightRaw);
            $heightInMeters = $heightValue * 0.3048;
        } elseif (str_contains($heightRaw, 'cm')) {
            $heightValue = (float) str_replace('cm', '', $heightRaw);
            $heightInMeters = $heightValue / 100;
        } else {
            $heightInMeters = (float) $heightRaw;
        }
    
        // Convert weights
        $weightInKg = $useMetric ? $weightValue : round($weightValue / 2.20462, 2);
        $currentWeightLbs = $useMetric ? round($weightInKg * 2.20462) : $weightValue;
    
        // Calculate BMI
        $bmi = round($weightInKg / ($heightInMeters ** 2), 1);
    
        // Healthy max weight at BMI 18
        $healthyWeightKg = round(18 * ($heightInMeters ** 2), 1);
    
        // Weight loss calculation
        $weightLossKg = $weightInKg - $healthyWeightKg;
        if ($weightLossKg < 0.5) {
            $weightLossKg = 0;
            $healthyWeightKg = $weightInKg;
        }
    
        $targetWeightLbs = round($healthyWeightKg * 2.20462);
        $weightLossLbs = max(0, $currentWeightLbs - $targetWeightLbs);
    
        $currentWeightDisplay = $useMetric ? $weightInKg : $currentWeightLbs;
        $targetWeightDisplay = $useMetric ? $healthyWeightKg : $targetWeightLbs;
        $weightLossDisplay = $useMetric ? round($weightLossKg, 1) : $weightLossLbs;
    
        // Estimate goal date
        // $weeksToGoal = ($weightLossLbs > 0) ? ceil($weightLossLbs / 1.8) : 0;
        // $goalDate = Carbon::today()->addWeeks($weeksToGoal)->format('d-m-Y');
        // $goalDategrahp = Carbon::today()->addWeeks($weeksToGoal);
    
        // Age & metabolic age
        $age = Carbon::parse($userReport->dob)->age;
        $metabolicAge = round($age + ($bmi - 22));
        $metabolicAge = max(10, min($metabolicAge, 100));
        $percentHigher = round((($metabolicAge - $age) / $age) * 100);
    
        // BMI Prime & Ponderal Index
        $bmiPrime = round($bmi / 25, 2);
        $ponderalIndex = round($weightInKg / ($heightInMeters ** 3), 1);
    
        // Healthy BMI range
        $healthyMin = round(18.5 * ($heightInMeters ** 2), 1);
        $healthyMax = round(25 * ($heightInMeters ** 2), 1);
    
        // BMI Category
        $bmiCategory = match (true) {
            $bmi < 18 => 'Underweight',
            $bmi < 25   => 'Normal',
            $bmi < 30   => 'Overweight',
            default     => 'Obese',
        };
    
        // Update user report
        $userReport->update([
            'product_id' => $product?->id,
            'bmi' => $bmi,
        ]);
    
        // Weight loss graph
        $graphPoints = [];
        $startWeight = $currentWeightLbs;
        $lbsPerWeek = 1.8;
        $maxWeeks = 12;
    
        for ($i = 0; $i <= $maxWeeks; $i++) {
            $weekDate = Carbon::today()->addWeeks($i)->format('d M');
            $weight = max($targetWeightLbs, $startWeight - round($i * $lbsPerWeek));
            $graphPoints[] = [
                'date' => $weekDate,
                'weight' => $useMetric ? round($weight / 2.20462) : $weight
            ];
        }
        
        $goalDate = Carbon::today()->addWeeks($maxWeeks)->format('d-m-Y');
        $goalDategrahp = Carbon::today()->addWeeks($maxWeeks);
    
        $yAxisWeights = collect($graphPoints)->pluck('weight')->unique()->sortDesc()->values()->all();
    
        // Load additional content
        $repot_content = ProjectContent::find('1');
        $user = $userReport;
        $shareUrl = route('home');
    
        // Select result page
        $showpage = match ($bmiCategory) {
            'Underweight' => 'under-w',
            'Normal' => 'normal-w',
            default => 'lastpage',
        };
    
        return view($showpage, compact(
            'user',
            'userReport',
            'repot_content',
            'weightUnit',
            'yAxisWeights',
            'currentWeightDisplay',
            'targetWeightDisplay',
            'weightLossDisplay',
            'product',
            'bmi',
            'bmiPrime',
            'ponderalIndex',
            'healthyMin',
            'healthyMax',
            'bmiCategory',
            'metabolicAge',
            'age',
            'percentHigher',
            'currentWeightLbs',
            'targetWeightLbs',
            'weightLossLbs',
            'goalDate',
            'goalDategrahp',
            'weightLossKg',
            'graphPoints',
            'shareUrl'
        ));
    }
    
    // public function finalreport($unique_token = null)
    // {
    //     // Get the latest published product and user report
    //     $product = Blog::with('category')->where('status', 'published')->first();
    //     $userReport = UserReport::where('unique_token', $unique_token ?? session('user_token'))->firstOrFail();
    
    //     // Extract weight and unit
    //     $rawWeight = trim($userReport->weight); // e.g., "75 kg" or "160 lbs"
    //     preg_match('/^([\d.]+)\s*(kg|lbs)$/i', $rawWeight, $matches);
    //     $weightValue = isset($matches[1]) ? (float) $matches[1] : 0;
    //     $weightUnit = isset($matches[2]) ? strtolower($matches[2]) : 'kg';
    //     $useMetric = $weightUnit === 'kg';
    
    //     // Convert height to meters
    //     $heightRaw = strtolower(trim($userReport->height)); // e.g., "5.3 ft", "160 cm"
    //     if (str_contains($heightRaw, 'ft')) {
    //         $heightValue = (float) str_replace('ft', '', $heightRaw);
    //         $heightInMeters = $heightValue * 0.3048;
    //     } elseif (str_contains($heightRaw, 'cm')) {
    //         $heightValue = (float) str_replace('cm', '', $heightRaw);
    //         $heightInMeters = $heightValue / 100;
    //     } else {
    //         $heightInMeters = (float) $heightRaw; // Assume it's in meters
    //     }
    
    //     // Convert weights
    //     $weightInKg = $useMetric ? $weightValue : round($weightValue / 2.20462, 2);
    //     $currentWeightLbs = $useMetric ? round($weightInKg * 2.20462) : $weightValue;
    
    //     // Calculate BMI and target weight
    //     $bmi = round($weightInKg / ($heightInMeters ** 2), 1);
        
    //         $healthyWeightKg = round(25 * ($heightInMeters ** 2), 1); // Target BMI = 25
    //         $targetWeightLbs = round($healthyWeightKg * 2.20462);
    //         $weightLossLbs = max(0, $currentWeightLbs - $targetWeightLbs);
        
    //         // Prepare display weights in the user’s unit
    //         $currentWeightDisplay = $useMetric ? $weightInKg : $currentWeightLbs;
    //         $targetWeightDisplay = $useMetric ? $healthyWeightKg : $targetWeightLbs;
    //         $weightLossDisplay = $useMetric
    //             ? round($weightInKg - $healthyWeightKg, 1)
    //             : $weightLossLbs;
        

    //     // ✅ Estimate time to reach goal
    //     $weeksToGoal = ($weightLossLbs > 0) ? ceil($weightLossLbs / 1.8) : 0;
    //     $goalDate = Carbon::today()->addWeeks($weeksToGoal)->format('d-m-Y');
    //     $goalDategrahp = Carbon::today()->addWeeks($weeksToGoal); // For chart x-axis
    
    //     // Age & metabolic age
    //     $age = Carbon::parse($userReport->dob)->age;
    //     $metabolicAge = round($age + ($bmi - 22)); // Ideal BMI = 22
    //     $metabolicAge = max(10, min($metabolicAge, 100)); // Clamp between 10-100
    //     $percentHigher = round((($metabolicAge - $age) / $age) * 100);
    
    //     // BMI Prime & Ponderal Index
    //     $bmiPrime = round($bmi / 25, 2);
    //     $ponderalIndex = round($weightInKg / ($heightInMeters ** 3), 1);
    
    //     // Healthy weight range (kg)
    //     $healthyMin = round(18.5 * ($heightInMeters ** 2), 1);
    //     $healthyMax = round(25 * ($heightInMeters ** 2), 1);
    
    //     // BMI category
    //     $bmiCategory = match (true) {
    //         $bmi < 18.5 => 'Underweight',
    //         $bmi < 25   => 'Normal',
    //         $bmi < 30   => 'Overweight',
    //         default     => 'Obese',
    //     };
    
    //     // Update user report
    //     $userReport->update([
    //         'product_id' => $product?->id,
    //         'bmi' => $bmi,
    //     ]);
    
    //     // Weight loss details in kg
    //     $weightLossKg = round($weightInKg - $healthyWeightKg, 1);
    //     $isLoss = $weightLossKg > 0;
    //     $absWeightLossKg = abs($weightLossKg);
    
    //     // Weight loss graph: 12 weeks
    //     $graphPoints = [];
    //     $startWeight = $currentWeightLbs;
    //     $lbsPerWeek = 1.8;
    //     $maxWeeks = 12;
    
    //     for ($i = 0; $i <= $maxWeeks; $i++) {
    //         $weekDate = Carbon::today()->addWeeks($i)->format('d M');
    //         $weight = max($targetWeightLbs, $startWeight - round($i * $lbsPerWeek));
    //         $graphPoints[] = [
    //             'date' => $weekDate,
    //             'weight' => $useMetric ? round($weight / 2.20462) : $weight
    //         ];
    //     }
    
    //     $goalDate = Carbon::today()->addWeeks($maxWeeks)->format('d-m-Y');
    //     $goalDategrahp = Carbon::today()->addWeeks($maxWeeks);
    //     $yAxisWeights = collect($graphPoints)->pluck('weight')->unique()->sortDesc()->values()->all();
    
    //     // Load other data
    //     $repot_content = ProjectContent::find('1');
    //     $user = $userReport; // Already fetched
    //     $shareUrl = route('home');
    
    //     // Determine which result page to show
    //     $showpage = match ($bmiCategory) {
    //         'Underweight' => 'under-w',
    //         'Normal' => 'normal-w',
    //         default => 'lastpage',
    //     };
    
    //     // Return view
    //     return view($showpage, compact(
    //         'user',
    //         'userReport',
    //         'repot_content',
    //         'weightUnit',
    //         'yAxisWeights',
    //         'currentWeightDisplay',
    //         'targetWeightDisplay',
    //         'weightLossDisplay',
    //         'product',
    //         'bmi',
    //         'bmiPrime',
    //         'ponderalIndex',
    //         'healthyMin',
    //         'healthyMax',
    //         'bmiCategory',
    //         'metabolicAge',
    //         'age',
    //         'percentHigher',
    //         'currentWeightLbs',
    //         'targetWeightLbs',
    //         'weightLossLbs',
    //         'goalDate',
    //         'goalDategrahp',
    //         'isLoss',
    //         'absWeightLossKg',
    //         'graphPoints',
    //         'shareUrl'
    //     ));
    // }


    // public function finalreport($unique_token = null)
    // {
    //     // Fetch blog & user report
    //     $product = Blog::with('category')->where('status', 'published')->first();
        
    //     $userReport = UserReport::where('unique_token', $unique_token ?? session('user_token'))->firstOrFail();

    //     // ✅ Extract weight and unit
    //     $rawWeight = trim($userReport->weight); // e.g., "75 kg" or "160 lbs"
    //     if (preg_match('/^([\d.]+)\s*(kg|lbs)$/i', $rawWeight, $matches)) {
    //         $weightValue = (float) $matches[1]; // e.g., 75 or 160
    //         $weightUnit = strtolower($matches[2]); // 'kg' or 'lbs'
    //     } else {
    //         $weightValue = 0;
    //         $weightUnit = 'kg';
    //     }

    //     $useMetric = $weightUnit === 'kg';

    //     // Convert height and weight
    //     $heightRaw = trim(strtolower($userReport->height)); // e.g., "5.3 ft" or "160 cm"

    //     if (str_contains($heightRaw, 'ft')) {
    //         // Convert ft to meters (1 ft = 0.3048 meters)
    //         $heightValue = (float) str_replace('ft', '', $heightRaw);
    //         $heightInMeters = $heightValue * 0.3048;
    //     } elseif (str_contains($heightRaw, 'cm')) {
    //         // Convert cm to meters
    //         $heightValue = (float) str_replace('cm', '', $heightRaw);
    //         $heightInMeters = $heightValue / 100;
    //     } else {
    //         // Fallback: assume it's already in meters
    //         $heightInMeters = (float) $heightRaw;
    //     }
        
    //     if ($useMetric) {
    //         $weightInKg = $weightValue;
    //         $currentWeightLbs = round($weightInKg * 2.20462);
    //     } else {
    //         $currentWeightLbs = $weightValue;
    //         $weightInKg = round($weightValue / 2.20462, 2);
    //     }
        
    //     // ✅ Calculate BMI
    //     $bmi = round($weightInKg / ($heightInMeters ** 2), 1);

    //     // $heightInCm = (float) str_replace(' cm', '', $userReport->height);
    //     // $heightInMeters = $heightInCm / 100;

    //     // if ($useMetric) {
    //     //     $weightInKg = $weightValue;
    //     //     $currentWeightLbs = round($weightInKg * 2.20462);
    //     // } else {
    //     //     $currentWeightLbs = $weightValue;
    //     //     $weightInKg = round($weightValue / 2.20462, 2);
    //     // }

    //     // ✅ Calculate BMI
    //     // $bmi = round($weightInKg / ($heightInMeters ** 2), 1);

    //     // ✅ Target weight
    //     $healthyWeightKg = round(25 * ($heightInMeters ** 2), 1);  // Target BMI = 25
    //     $targetWeightLbs = round($healthyWeightKg * 2.20462);
    //     $weightLossLbs = max(0, $currentWeightLbs - $targetWeightLbs); // Avoid negative

    //     // ✅ Estimate time to reach goal
    //     $weeksToGoal = ($weightLossLbs > 0) ? ceil($weightLossLbs / 1.8) : 0;
    //     $goalDate = Carbon::today()->addWeeks($weeksToGoal)->format('d-m-Y');
    //     $goalDategrahp = Carbon::today()->addWeeks($weeksToGoal); // For chart x-axis

    //     // ✅ Age & Metabolic Age
    //     $age = Carbon::parse($userReport->dob)->age;
    //     $metabolicAge = round($age + ($bmi - 22)); // Ideal BMI = 22
    //     $metabolicAge = max(10, min($metabolicAge, 100)); // clamp
    //     $percentHigher = round((($metabolicAge - $age) / $age) * 100);

    //     // ✅ BMI Prime & Ponderal Index
    //     $bmiPrime = round($bmi / 25, 2);
    //     $ponderalIndex = round($weightInKg / ($heightInMeters ** 3), 1);

    //     // ✅ Healthy weight range (kg)
    //     $healthyMin = round(18.5 * ($heightInMeters ** 2), 1);
    //     $healthyMax = round(25 * ($heightInMeters ** 2), 1);

    //     // ✅ BMI Category
    //     $bmiCategory = match (true) {
    //         $bmi < 18.5 => 'Underweight',
    //         $bmi < 25   => 'Normal',
    //         $bmi < 30   => 'Overweight',
    //         default     => 'Obese',
    //     };

    //     // ✅ Update report
    //     $userReport->update([
    //         'product_id' => $product?->id,
    //         'bmi' => $bmi,
    //     ]);

    //     $weightLossKg = round($weightInKg - $healthyWeightKg, 1);
    //     $isLoss = $weightLossKg > 0;
    //     $absWeightLossKg = abs($weightLossKg);

    //     // ✅ For the graph: Generate weight over time
    //     $graphPoints = [];
    //     $startWeight = $currentWeightLbs;
    //     $lbsPerWeek = 1.8;

    //     // ✅ Show exactly 12 weeks (3 months)
    //     $maxWeeks = 12;

    //     for ($i = 0; $i <= $maxWeeks; $i++) {
    //         $weekDate = Carbon::today()->addWeeks($i)->format('d M');
    //         $weight = max($targetWeightLbs, $startWeight - round($i * $lbsPerWeek));
    //         $graphPoints[] = [
    //             'date' => $weekDate,
    //             'weight' => $useMetric ? round($weight / 2.20462) : $weight
    //         ];
    //     }

    //     $yAxisWeights = collect($graphPoints)->pluck('weight')->unique()->sortDesc()->values()->all();

    //     $repot_content = ProjectContent::find('1');
    //     $user = UserReport::where('unique_token', $userReport->unique_token)->first();
    //     $shareUrl = route('home');

    //     if($bmiCategory == 'Underweight'){
    //         $showpage = 'under-w';
    //     } elseif($bmiCategory == 'Normal'){
    //         $showpage = 'normal-w';
    //     } else {
    //         $showpage = 'lastpage';
    //     }


    //     return view($showpage, compact(
    //         'user',
    //         'userReport',
    //         'repot_content',
    //         'weightUnit',
    //         'yAxisWeights',
    //         'product',
    //         'bmi',
    //         'bmiPrime',
    //         'ponderalIndex',
    //         'healthyMin',
    //         'healthyMax',
    //         'bmiCategory',
    //         'metabolicAge',
    //         'age',
    //         'percentHigher',
    //         'currentWeightLbs',
    //         'targetWeightLbs',
    //         'weightLossLbs',
    //         'goalDate',
    //         'goalDategrahp',
    //         'isLoss',
    //         'absWeightLossKg',
    //         'graphPoints',
    //         'shareUrl'
    //     ));
    // }

}
