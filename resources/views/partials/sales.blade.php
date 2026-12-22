<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.concert') }}</th>
                <th scope="col">{{ __('messages.ticket') }}</th>
                <th scope="col">{{ __('messages.sold') }}</th>
                <th scope="col">{{ __('messages.quota') }}</th>
                <th scope="col">{{ __('messages.income') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tickets as $t)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $t->concert->title }}</td>
                <td>{{ $t->name }}</td>
                <td>{{ $t->paidOrders->sum('quantity') }}</td>
                <td>{{ $t->quota }}</td>
                <td>Rp{{ number_format($t->paidOrders->sum('total'), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>