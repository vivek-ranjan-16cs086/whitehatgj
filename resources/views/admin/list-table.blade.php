<section class="activity {{ !isset($module) ? 'audit-table' : 'record-table' }}" aria-label="{{ $caption }}">
    @unless(isset($module))<h2>{{ $caption }}</h2>@endunless
    <div class="tools">
        <label>Show <select id="limit">@foreach([10,25,50,100,500,1000,1500] as $size)<option value="{{ $size }}">{{ $size }} rows</option>@endforeach</select> entries</label>
        <div class="exports">
            <div id="downloads" inert></div>
            <details>
                <summary>Column visibility ▾</summary>
                <div id="columns"></div>
            </details>
        </div>
        <input type="date" id="day" aria-label="Filter by date" title="{{ ($module ?? '') === 'installments' ? 'Due date' : 'Date created' }}">
        <input type="search" maxlength="200" id="query" aria-label="Search {{ strtolower($caption) }}" placeholder="Search {{ strtolower($caption) }}…">
        @isset($createUrl)
            <form class="add-record" method="get" action="{{ $createUrl }}">
                <button class="button">{{ ($module ?? '') === 'payments' ? '+ Record cash payment' : '+ Add New' }}</button>
            </form>
        @endisset
    </div>
    <div class="table-scroll">
        <table id="table_data" data-url="{{ $url ?? '' }}" data-title="{{ config('app.name') }} – {{ $caption }}">
            <thead><tr>
                @foreach($headers as $column)
                    <th scope="col" @if($column === 'Action') class="actions" @endif>{{ $column }}</th>
                @endforeach
            </tr></thead>
            <tbody></tbody>
        </table>
    </div>
    <div class="pager">
        <span id="result" role="status"></span>
        <button id="retry" hidden>Retry</button>
        <button id="prev">Previous</button><span id="pages"></span><button id="next">Next</button>
    </div>
</section>
@foreach(['jquery.min', 'dataTables.min', 'dataTables.buttons.min', 'jszip.min', 'pdfmake.min', 'vfs_fonts', 'buttons.html5.min'] as $library)
    <script src="{{ asset('assets/vendor/admin-table/'.$library.'.js') }}" defer></script>
@endforeach
<script src="{{ asset('assets/js/admin-activities.js') }}?v=20270101-icons3" defer></script>
