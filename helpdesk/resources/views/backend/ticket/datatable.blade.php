$(document).ready(function () {
    $('#datatable').DataTable({
        searchDelay: 2000,
        responsive: true,
        lengthChange: true,
        searching: true,
        processing: true,
        serverSide: true,
        lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
        ajax: "{{ url(config('master.app.url.backend').'/'.$url.'/data') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'ticket_number', 'defaultContent': ''},
            {data: 'title', 'defaultContent': ''},
            {data: 'user_id', 'defaultContent': ''},
            {data: 'assigned_to', 'defaultContent': ''},
            {data: 'priority', 'defaultContent': ''},
            {data: 'status', 'defaultContent': ''},
            {data: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv',
                text: 'CSV',
                className: 'btn btn-success btn-xs ms-10',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'excel',
                text: 'Excel',
                className: 'btn btn-info btn-xs',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdf',
                text: 'PDF',
                className: 'btn btn-warning btn-xs',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                text: 'Print',
                className: 'btn btn-danger btn-xs me-10',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ]
    });
})
