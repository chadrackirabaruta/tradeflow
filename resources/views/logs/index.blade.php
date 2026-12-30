<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    @include('theme.head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('theme.header')
    @include('theme.sidebar')

    <main id="main" class="main">

        <div class="pagetitle">
            <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">System Logs</h1>
        </div>
        <!-- End Page Title -->
        @include('theme.success')
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Activity Logs</title>
    </head>
    <body>
        <h1>Activity Logs</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Action</th>
                    <th>IP Address</th>
                    <th>Details</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>{{ $log->user->name ?? 'N/A' }}</td> <!-- Display user name -->
                        <td>{{ $log->action }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>{{ $log->details }}</td>
                        <td>{{ $log->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination Links -->
        <div class="pagination">
            {{ $logs->links() }}
        </div>

    </body>
    </html>
    @include('theme.footer')
