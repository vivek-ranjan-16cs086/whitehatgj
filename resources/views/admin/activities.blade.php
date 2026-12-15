@include('admin.list-table', [
    'caption' => 'Recent activities',
    'headers' => ['Sl No.', 'Activity', 'IP Address', 'City', 'User Agent', 'Date-Time'],
    'url' => route('admin.dashboard.ajax-list'),
])
