
@extends('admin.layout.master2')
@section('container2')
    <!-- ======== main-wrapper start =========== -->
    <main class="main-wrapper">

     <!-- ========== section start ========== -->
      <section class="section mt-5">
        <div class="container-fluid">
          <div class="row">
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">Admins</h6>
                  <h3 class="text-bold mb-10">{{$admin}}</h3>

                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">Users</h6>
                  <h3 class="text-bold mb-10">{{$user}}</h3>
                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">New Contact</h6>
                  @if ($newContact == 0)
                      <h3 class="text-bold mb-10 text-danger">--</h3>
                  @elseif ($newContact >0 )
                  <h3 class="text-bold mb-10 text-danger">{{$newContact}} </h3>
                  @endif
                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">Low Item Product</h6>
                  @if ($lowItem == 0)
                      <h3 class="text-bold mb-10 text-danger">--</h3>
                  @elseif ($lowItem >0 )
                  <h3 class="text-bold mb-10 text-danger">{{$lowItem}} </h3>
                  @endif
                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <div class="row">
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">Categories</h6>
                  <h3 class="text-bold mb-10">{{$category}} </h3>

                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">Total Procuct</h6>
                  <h3 class="text-bold mb-10">{{$product}}</h3>
                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
              <div style="background-color: rgb(98, 157, 241);" class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">New Order</h6>
                  <h3 class="text-bold mb-10 text-danger">{{$newOrder}}</h3>
                </div>
              </div>
              <!-- End Icon Cart -->
            </div>
            <!-- End Col -->
            {{-- <div class="col-xl-3 col-lg-4 col-sm-6">
              <div class="icon-card mb-30">
                <div class="content">
                  <h6 class="mb-10">New User</h6>
                  <h3 class="text-bold mb-10">34567</h3>
                </div>
              </div>
              <!-- End Icon Cart -->
            </div> --}}
            <!-- End Col -->
          </div>

          <!-- End Row -->


          <div class="row">
            <div class="col-lg-5">
              <div class="card-style calendar-card mb-30">
                <div id="calendar-mini"></div>
              </div>
            </div>
            <!-- End Col -->
            <div class="col-lg-7">
              <div class="card-style mb-30">
                <div class="title d-flex flex-wrap align-items-center justify-content-between">
                  <div class="left">
                    <h6 class="text-medium mb-30 fw-bold">Orders History</h6>
                  </div>
                </div>
                <!-- End Title -->
                <div class="table-responsive">
                  <table class="table top-selling-table">
                    <thead>
                      <tr>
                        <th>
                          <h6 class="text-sm text-medium">Order Code</h6>
                        </th>
                        <th class="min-width">
                          <h6 class="text-sm text-medium">
                            Total Amount <i class="lni lni-arrows-vertical"></i>
                          </h6>
                        </th>
                        <th class="min-width">
                          <h6 class="text-sm text-medium">
                            Status <i class="lni lni-arrows-vertical"></i>
                          </h6>
                        </th>
                        <th>
                          <h6 class="text-sm text-medium">Order Date</h6>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($order as $item)
                            <tr>
                                <td>
                                <p class="text-sm">{{$item->order_code}}</p>
                                </td>
                                <td>
                                <p class="text-sm">{{$item->total_amt}} </p>
                                </td>
                                @if ($item->status == 0)
                                    <td>
                                        <p style="background-color: rgb(118, 118, 40);" class="text-sm text-warning text-center rounded-2">Panding</p>
                                    </td>
                                @elseif ($item->status == 1)
                                    <td >
                                        <p style="background-color: rgb(120, 236, 120);" class="text-sm text-success text-center rounded-2">Confirmed</p>
                                    </td>
                                @elseif ($item->status == 2)
                                    <td >
                                        <p style="background-color: rgb(245, 143, 143);" class="text-sm text-danger text-center rounded-2">Rejected</p>
                                    </td>
                                @endif

                                <td>
                                <span class="status-btn close-btn">{{$item->created_at->format('j-F-Y')}} </span>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                  </table>
                  <span class="col-2 offset-8">{{$order->links()}}</span>
                  <!-- End Table -->
                </div>
              </div>
            </div>
            <!-- End Col -->
          </div>
          <!-- End Row -->
        </div>
        <!-- end container -->
      </section>
      <!-- ========== section end ========== -->

      <!-- ========== footer start =========== -->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 order-last order-md-first">
              <div class="copyright text-center text-md-start">
                <p class="text-sm">
                  Designed and Developed by
                  <a href="https://plainadmin.com" rel="nofollow" target="_blank">
                    PlainAdmin
                  </a>
                </p>
              </div>
            </div>
            <!-- end col-->
            <div class="col-md-6">
              <div class="terms d-flex justify-content-center justify-content-md-end">
                <a href="#0" class="text-sm">Term & Conditions</a>
                <a href="#0" class="text-sm ml-15">Privacy & Policy</a>
              </div>
            </div>
          </div>
          <!-- end row -->
        </div>
        <!-- end container -->
      </footer>
      <!-- ========== footer end =========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->
@endsection()

@section('scriptSource')


    <script src="{{ asset('admin2/vendor/chart.js/Chart.min.js') }}"></script>
@endsection

@push('loadImgScript')
    <script src="{{asset('admin/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('admin/js/Chart.min.js')}}"></script>
    <script src="{{asset('admin/js/dynamic-pie-chart.js')}}"></script>
    <script src="{{asset('admin/js/moment.min.js')}}"></script>
    <script src="{{asset('admin/js/fullcalendar.js')}}"></script>
    <script src="{{asset('admin/js/jvectormap.min.js')}}"></script>
    <script src="{{asset('admin/js/world-merc.js')}}"></script>
    <script src="{{asset('admin/js/polyfill.js')}}"></script>

    <script>
      // ====== calendar activation
      document.addEventListener("DOMContentLoaded", function () {
        var calendarMiniEl = document.getElementById("calendar-mini");
        var calendarMini = new FullCalendar.Calendar(calendarMiniEl, {
          initialView: "dayGridMonth",
          headerToolbar: {
            end: "today prev,next",
          },
        });
        calendarMini.render();
      });
    </script>

@endpush
