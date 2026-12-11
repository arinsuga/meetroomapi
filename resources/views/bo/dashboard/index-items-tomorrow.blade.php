<table id="filter" style="width: 100%;" class="table table-hover-pointer table-head-fixed">
    <thead>
        <tr>
            <th style="width: 3%;"></th>
            <th style="width: 3%;">Status</th>
            <th style="width: 5%;">R.Meeting</th>
            <th style="width: 3%;">Tanggal</th>
            <th style="width: 3%;">Mulai</th>
            <th style="width: 3%;">Selesai</th>
            <th style="width: 15%;">Nama Pemesan</th>
            <th style="width: 60%;">Subject</th>
        </tr>
    </thead>
    <tbody>

        @if (count($dataTomorrow) == 0)
            <tr>
                <td colspan="9" class="text-center">Data Tidak</td>
            </tr>
        @endif

        @foreach ($dataTomorrow as $item)
            <tr>
                <td></td>
                <td>
                    @if ($item->orderstatus_id == "4")

                        <div class="badge bg-orange">{{ $item->orderStatus->name }}</div>

                    @elseif ($item->orderstatus_id == "5")

                        <div class="badge bg-success">Done</div>

                    @else
                        {{ $item->orderStatus->name }}
                    @endif
                </td>
                <td>
                    <div class="truncate-multiline">{{ $item->room->code  }}</div>
                </td>

                <td>
                    <div class="text-center">{{ \Arins\Facades\Formater::date($item->meetingdt) }}</div>
                    <div class="text-center bg-danger" style="margin-top: 5px; border-radius: 5px;">{{ $item->day_name }}</div>
                </td>
                <td>
                    <div class="text-center">{{ \Arins\Facades\Formater::time($item->startdt) }}</div>
                </td>
                <td>
                    <div class="text-center">{{ \Arins\Facades\Formater::time($item->enddt) }}</div>
                </td>
                <td>
                    <div>{{ $item->name }}</div>
                </td>
                <td>
                    <div class="truncate-multiline">{!! nl2br(e($item->subject)) !!}</div>
                </td>
            </tr>
        @endforeach

    </tbody>
</table>
