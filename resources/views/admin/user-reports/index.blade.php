@extends('admin.layout.main')

@section('css')

@endsection

@section('content')

        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">User Reports</h5>
                    </div>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        
                        <form method="GET" action="{{ route('ad.user-reports.index') }}" class="mb-3 d-flex gap-2">
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper mt-2">
                            <input type="date" name="start_date" value="{{ $start }}" class="form-control" required>
                            <input type="date" name="end_date" value="{{ $end }}" class="form-control" required>
                            <div class="dropdown">
                                <button type="submit" class="btn btn-primary p-0">
                                <a class="btn btn-icon btn-light-brand" >
                                    <i class="feather-filter"></i>
                                </a> 
                                </button>
                            </div> 
                            @if($start && $end)
                            <a class="btn btn-icon btn-light-brand" href="{{url()->current()}}" >
                                <i class="feather-filter"></i>
                            </a> 
                            <a href="{{ route('ad.user-reports.export', ['start_date' => $start, 'end_date' => $end]) }}" 
                                class="btn btn-success w-100"> 
                                <i class="feather-plus me-2"></i>
                                <span> Export Excel</span>
                            </a>
                            @endif
                        </div>
                        </form>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- [ page-header ] end -->
             
            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="leadList">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Full Name</th>
                                                <th>Gender</th>
                                                <th>DOB</th>
                                                <th>Height</th>
                                                <th>Weight</th>
                                                <th>Body Type</th>
                                                <th>Email</th>
                                                <th>Phone No</th>
                                                <th>BMI</th>
                                                <th>KWD Token</th>
                                                <th>Product</th>
                                                <th>Unique Token</th>
                                                <th>Country</th>
                                                <th>State</th>
                                                <th>City</th>
                                                <th>device_type</th>
                                                <th>os_type</th>
                                                <th>browser</th>
                                                <th>Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                         @foreach($reports as $key => $report)
                                            <tr class="single-item">                                                
                                                <td>
                                                {{ ($reports->currentPage() - 1) * $reports->perPage() + $key + 1 }}
                                                </td>
                                                <td>{{ $report->full_name ?? '--' }}</td>
                                                <td>{{ $report->gender ?? '--' }}</td>
                                                <td>{{ $report->dob ?? '--' }}</td>
                                                <td>{{ $report->height ?? '--' }}</td>
                                                <td>{{ $report->weight ?? '--' }}</td>
                                                <td>{{ $report->body_type ?? '--' }}</td>
                                                <td>{{ $report->email ?? '--' }}</td>
                                                <td>{{ $report->phone_no ?? '--' }}</td>
                                                <td>{{ $report->bmi ?? '--' }}</td>
                                                <td>{{ $report->kwd_token ?? '--' }}</td>
                                                <td>{!! variantImage($report->product->thumbnail ?? '', 60, 60) !!}</td>
                                                <td>{{ $report->unique_token ?? '--' }}</td>
                                                <td>{{ $report->country ?? '--' }}</td>
                                                <td>{{ $report->state ?? '--' }}</td>
                                                <td>{{ $report->city ?? '--' }}</td>
                                                <td>{{ $report->device_type ?? '--' }}</td>
                                                <td>{{ $report->os_type ?? '--' }}</td>
                                                <td>{{ $report->browser ?? '--' }}</td>
                                                <td>{{ $report->created_at->format('d-m-Y') }}</td>
                                         @endforeach
                                        </tbody>
                                    </table>
                                </div> 
                                @if(count($reports) == 0) 
                                    <div class="d-flex justify-content-center mt-4">
                                    <h3>{{ 'Data Not Found' }}</h3>
                                    </div>
                                @endif                               
                            </div>                            
                        </div>
                    </div>
                </div>
                {{ $reports->links('pagination::bootstrap-5') }}
            </div>
            <!-- [ Main Content ] end -->            
        </div>     
        
@endsection



@section('script')

<script>        

    $(document).ready(function() { 
        
        $('[data-bs-id]').on('click',function(){
            let Task = $(this).attr('data-bs-id');
            $('.informationbox').html('<div class="text-center">  <div class="spinner-border" role="status">    <span class="visually-hidden">Loading...</span>  </div></div>');
            $('.informationbox').load("{{url('leads-comment-send')}}/"+Task);
            $('.modal-title').text('Comments');
        });

        $('.update-status').change(function() {
            var leadId = $(this).attr('data-lead-id');
            var status = $(this).val();
            
            $.ajax({
                url: '/admin/category/' + leadId + '/update-status',
                type: 'POST',
                data: {
                    _token: XCSRF_Token,
                    status: status
                },
                success: function(response) {
                    toastr.success(response.success_msg);
                },
                error: function(xhr) {
                    console.log(xhr);
                    alert('Error updating status. Please try again.');
                }
            });
        });
    });
</script>

@endsection