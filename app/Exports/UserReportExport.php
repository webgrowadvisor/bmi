<?php
namespace App\Exports;

use App\Models\UserReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserReportExport implements FromCollection, WithHeadings
{
    protected $start;
    protected $end;

    public function __construct($start = null, $end = null)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function collection()
    {
        $query = UserReport::with('product');

        if ($this->start && $this->end) {
            $query->whereBetween('created_at', [$this->start, $this->end]);
        }
        
        return $query->get([
            'full_name', 'gender', 'dob', 'height', 'weight', 'body_type',
            'email', 'phone_no', 'bmi', 'kwd_token', 'product_id', 'unique_token',
            'country', 'state', 'city', 'device_type', 'os_type', 'browser'
        ]);
        // return \App\Models\UserReport::with('product')
        // ->when($this->start && $this->end, function ($query) {
        //     $query->whereBetween('created_at', [$this->start, $this->end]);
        // })
        // ->get();

    }

    public function map($report): array
    {
        return [
            $report->full_name,
            $report->gender,
            $report->dob,
            $report->height,
            $report->weight,
            $report->body_type,
            $report->email,
            $report->phone_no,
            $report->bmi,
            $report->kwd_token,
            $report->product->title, 
            $report->unique_token,
            $report->country,
            $report->state,
            $report->city,
            $report->device_type,
            $report->os_type,
            $report->browser,
        ];
    }


    public function headings(): array
    {
        return [
            'Full Name', 'Gender', 'DOB', 'Height', 'Weight', 'Body Type',
            'Email', 'Phone No', 'BMI', 'KWD Token', 'Product', 'Unique Token',
            'Country', 'State', 'City', 'Device Type', 'OS Type', 'Browser'
        ];
    }
}

?>