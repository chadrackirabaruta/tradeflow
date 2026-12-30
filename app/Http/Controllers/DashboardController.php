<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Start Private functions
        private function check_is_admin()
        {
            return auth()->user()->role == 'admin'?'true':'false';
        }

        private function calculate_castomers($all_sales_done)
        {
            $total_customer = $all_sales_done->count();
            return $total_customer;
        }

        private function calculate_sales($all_sales_done)
        {
            $sales_done = 0;
            foreach($all_sales_done as $sale_entity)
            {
                foreach($sale_entity->sale_products as $sale_product)
                {
                    // for sales done
                    $sales_done += 1;
                }
            }
            return $sales_done;
        }

        private function calculate_revenue($all_sales_done)
        {
            $revenue = 0;
            foreach($all_sales_done as $sale_entity)
            {
                foreach($sale_entity->sale_products as $sale_product)
                {
                    // for revenue
                    $revenue +=  ($sale_product->quantity * $sale_product->unit_price); 
                }
            }
            return $revenue;
        }

        private function calculate_top_selling($sales)
        {
            $top_salling = collect();
            foreach($sales as $saleData)
            {
                foreach($saleData->sale_products as $product)
                {
                    $product_id = $product->product_id;

                    // Check if the product already exists in the top_salling collection
                    $existingProduct = $top_salling->firstWhere('product_id', $product_id);

                    if ($existingProduct) {
                        // Update the quantity for the existing product
                        $existingProduct->quantity += $product->quantity;
                        $existingProduct->amount +=  $product->quantity * $product->unit_price;
                        $existingProduct->frequency += 1;
                    } else {
                        // Add the new product to the collection
                        $product->amount = $product->quantity * $product->unit_price;
                        $product->frequency = 1;
                        $top_salling->push($product);
                    } 

                    

                }
            }
            $top_salling = $top_salling->sortByDesc('frequency')->values();

            return $top_salling;
        }

        private function calculate_graph()
        {
            $currentYear = date('Y');
            $all_sales_done = Sale::where('status','done')
                                ->whereYear('date', $currentYear)
                                ->orderByDesc('date')->get();

            $monthly_revenue = array_fill(1, 12, 0);
            $monthly_sales = array_fill(1, 12, 0);
            $monthly_customers = array_fill(1, 12, 0);

            foreach($all_sales_done as $sale_entity)
            {
                // Get the month of the sale
                $sale_month = Carbon::parse($sale_entity->date)->month;
                // Add the sale's revenue to the respective month's total
                $monthly_revenue[$sale_month] += $sale_entity->sale_products->sum(function($sale_product) {
                    return $sale_product->quantity * $sale_product->unit_price;
                });

                $monthly_sales[$sale_month] += $sale_entity->sale_products->sum(function($sale_product) {
                    return 1;
                });

                $monthly_customers[$sale_month] += 1;
            }
        
            // Prepare the revenue data for output
            $revenuData = [
                'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'data' => array_values($monthly_revenue)
            ];

            $salesData = [
                'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'data' => array_values($monthly_sales)
            ];

            $customersData = [
                'labels' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                'data' => array_values($monthly_customers)
            ];

            $graph = [
                        'salesData'    => $salesData,    
                        'revenuData'    => $revenuData,
                        'customersData'    => $customersData
                    ];

            return $graph;
        }

        private function calculate_graph_for_month()
        {
            $currentYear = date('Y');
            $currentMonth = date('m');
            $all_sales_done = Sale::where('status','done')
                                ->whereYear('date', $currentYear)
                                ->whereMonth('date', $currentMonth)
                                ->orderByDesc('date')->get();

            if ($all_sales_done->isEmpty()) {
                return [
                    'salesData' => ['labels' => [], 'data' => []],
                    'revenuData' => ['labels' => [], 'data' => []],
                    'customersData' => ['labels' => [], 'data' => []],
                ];
            }
        
            // Determine the month and year from the first sale
            $first_sale_date = Carbon::parse($all_sales_done->first()->date);
            $month = $first_sale_date->month;
            $year = $first_sale_date->year;
            
            // Initialize arrays to hold data for each day of the month
            $days_in_month = Carbon::createFromDate($year, $month, 1)->daysInMonth;
            $daily_revenue = array_fill(1, $days_in_month, 0);
            $daily_sales = array_fill(1, $days_in_month, 0);
            $daily_customers = array_fill(1, $days_in_month, 0);
            foreach ($all_sales_done as $sale_entity) {
                // Get the day of the sale
                
                $sale_day = $sale_entity->date->day;
                $daily_revenue[$sale_day] += $sale_entity->sale_products->sum(function ($sale_product) {
                    return $sale_product->quantity * $sale_product->unit_price;
                });
        
                // Count the sale
                $daily_sales[$sale_day] += $sale_entity->sale_products->count();
        
                // Increment the customer count for the day
                $daily_customers[$sale_day] += 1;
            }
            // Prepare the revenue data for output
            $revenuData = [
                'labels' => range(1, $days_in_month),
                'data' => array_values($daily_revenue)
            ];
        
            $salesData = [
                'labels' => range(1, $days_in_month),
                'data' => array_values($daily_sales)
            ];
        
            $customersData = [
                'labels' => range(1, $days_in_month),
                'data' => array_values($daily_customers)
            ];
        
            $graph = [
                'salesData' => $salesData,
                'revenuData' => $revenuData,
                'customersData' => $customersData
            ];
        
            return $graph;
        }


        private function calculate_graph_for_day()
        {
            $currentDate = date('Y-m-d');
            $all_sales_done = Sale::where('status','done')
                                ->whereDate('date', $currentDate)
                                ->orderByDesc('date')->get();
                                
            if ($all_sales_done->isEmpty()) {
                return [
                    'salesData' => ['labels' => [], 'data' => []],
                    'revenuData' => ['labels' => [], 'data' => []],
                    'customersData' => ['labels' => [], 'data' => []],
                ];
            }

            // Determine the day, month, and year from the first sale
            $first_sale_date = Carbon::parse($all_sales_done->first()->date);
            $day = $first_sale_date->day;
            $month = $first_sale_date->month;
            $year = $first_sale_date->year;

            // Initialize arrays to hold data for each hour of the day (0 to 23)
            $hours_in_day = 24;
            $hourly_revenue = array_fill(0, $hours_in_day, 0);
            $hourly_sales = array_fill(0, $hours_in_day, 0);
            $hourly_customers = array_fill(0, $hours_in_day, 0);

            foreach ($all_sales_done as $sale_entity) {
                // Get the hour of the sale
                $sale_hour = Carbon::parse($sale_entity->date)->hour;

                // Add the sale's revenue to the respective hour's total
                $hourly_revenue[$sale_hour] += $sale_entity->sale_products->sum(function ($sale_product) {
                    return $sale_product->quantity * $sale_product->unit_price;
                });

                // Count the sale
                $hourly_sales[$sale_hour] += $sale_entity->sale_products->count();

                // Increment the customer count for the hour
                $hourly_customers[$sale_hour] += 1;
            }

            // Prepare the revenue data for output
            $revenuData = [
                'labels' => range(0, $hours_in_day - 1),
                'data' => array_values($hourly_revenue)
            ];

            $salesData = [
                'labels' => range(0, $hours_in_day - 1),
                'data' => array_values($hourly_sales)
            ];

            $customersData = [
                'labels' => range(0, $hours_in_day - 1),
                'data' => array_values($hourly_customers)
            ];

            $graph = [
                'salesData' => $salesData,
                'revenuData' => $revenuData,
                'customersData' => $customersData
            ];

            return $graph;
        }


         
        

    // End Private functions

    public function index()
    { 
        return $this->monthReport();
    }
    
    public function dayReport()
    { 
        $report_title = 'Today';
        $currentDate = date('Y-m-d');
        $recent_sales   = Sale::whereDate('date', $currentDate)
                                ->orderByDesc('date')->get();
        $all_sales_done = Sale::where('status','done')
                                ->whereDate('date', $currentDate)
                                ->orderByDesc('date')->get();
        
        $sales_done     = $this->calculate_sales($all_sales_done);
        $revenue        = $this->calculate_revenue($all_sales_done);
        $total_customer = $this->calculate_castomers($all_sales_done);
        $top_salling    = $this->calculate_top_selling($all_sales_done);
        $graph          = $this->calculate_graph_for_day();

        return view('dashboard',[
                                    'recent_sales'   => $recent_sales,
                                    'sales_done'     => $sales_done,
                                    'revenue'        => $revenue,
                                    'total_customer' => $total_customer,
                                    'top_salling'    => $top_salling,
                                    'graph'    => $graph,
                                    'report_title' => $report_title
                                ]);
    }

    public function monthReport()
    { 
        $report_title = 'This Month';
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        $recent_sales   = Sale::whereYear('date', $currentYear)
                                ->whereMonth('date', $currentMonth)
                                ->orderByDesc('date')->get();
        $all_sales_done = Sale::where('status','done')
                                ->whereYear('date', $currentYear)
                                ->whereMonth('date', $currentMonth)
                                ->orderByDesc('date')->get();
        
        $sales_done     = $this->calculate_sales($all_sales_done);
        $revenue        = $this->calculate_revenue($all_sales_done);
        $total_customer = $this->calculate_castomers($all_sales_done);
        $top_salling    = $this->calculate_top_selling($all_sales_done);
        $graph          = $this->calculate_graph_for_month();

        return view('dashboard',[
                                    'recent_sales'   => $recent_sales,
                                    'sales_done'     => $sales_done,
                                    'revenue'        => $revenue,
                                    'total_customer' => $total_customer,
                                    'top_salling'    => $top_salling,
                                    'graph'    => $graph,
                                    'report_title' => $report_title
                                ]);
    }

    public function yearReport()
    { 
        $report_title = 'This Year';
        $currentYear  = date('Y');
        
        $recent_sales   = Sale::whereYear('date', $currentYear)
                                ->orderByDesc('date')->get();
        $all_sales_done = Sale::where('status','done')
                                ->whereYear('date', $currentYear)
                                ->orderByDesc('date')->get();
        
        $sales_done     = $this->calculate_sales($all_sales_done);
        $revenue        = $this->calculate_revenue($all_sales_done);
        $total_customer = $this->calculate_castomers($all_sales_done);
        $top_salling    = $this->calculate_top_selling($all_sales_done);
        $graph          = $this->calculate_graph();

        return view('dashboard',[
                                    'recent_sales'   => $recent_sales,
                                    'sales_done'     => $sales_done,
                                    'revenue'        => $revenue,
                                    'total_customer' => $total_customer,
                                    'top_salling'    => $top_salling,
                                    'graph'    => $graph,
                                    'report_title' => $report_title
                                ]);
    }




















    public function setting()
    {
        if($this->check_is_admin() == 'false')
        {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('pages.app_settings.setting');
    }

}
